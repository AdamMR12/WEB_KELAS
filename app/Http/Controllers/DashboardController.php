<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Jadwal\JadwalAgenda;
use App\Models\Mahasiswa;
use App\Models\Pengambilan;
use App\Models\Piket;
use App\Models\PiketSwapRequest;
use App\Models\SpotifyPlaylist;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(Request $request): View
    {
        $user = $request->user()->load('mahasiswa.kelas');

        return view('dashboard.admin', array_merge(
            compact('user'),
            $this->birthdayNotifications(),
            $this->academicAgenda(),
            $this->spotifyShowcase($user),
            $this->piketSummary($user)
        ));
    }

    public function user(Request $request): View
    {
        $user = $request->user()->load('mahasiswa.kelas', 'mahasiswa.pengurus.jabatan');

        return view('dashboard.user', array_merge(
            compact('user'),
            $this->birthdayNotifications(),
            $this->academicAgenda(),
            $this->spotifyShowcase($user),
            $this->piketSummary($user)
        ));
    }

    /** @return array{academicAgendas: Collection<int, JadwalAgenda>} */
    private function academicAgenda(): array
    {
        if (! Schema::hasTable('jadwal_agenda') || ! Schema::hasTable('agenda_akademik')) {
            return ['academicAgendas' => collect()];
        }

        $today = Carbon::today()->toDateString();

        return [
            'academicAgendas' => JadwalAgenda::query()
                ->whereHas('agendaAkademik', fn ($query) => $query
                    ->where('nama_agenda', 'not like', '%Penerimaan Mahasiswa Baru%'))
                ->where(fn ($query) => $query
                    ->whereDate('tanggal', '>=', $today)
                    ->orWhereDate('tanggal_selesai', '>=', $today))
                ->with('agendaAkademik')
                ->orderBy('tanggal')
                ->orderBy('jam_mulai')
                ->get(),
        ];
    }

    /**
     * Ambil daftar mahasiswa yang berulang tahun hari ini dan dalam 7 hari ke depan.
     *
     * @return array{todayBirthdays: Collection<int, Mahasiswa>, upcomingBirthdays: Collection<int, Mahasiswa>}
     */
    private function birthdayNotifications(): array
    {
        $today = Carbon::today();
        $todayBirthdays = collect();
        $upcomingBirthdays = collect();

        $mahasiswaList = Mahasiswa::query()
            ->with('kelas')
            ->whereNotNull('Tanggal_Lahir')
            ->get();

        foreach ($mahasiswaList as $mhs) {
            $nextBirthday = $this->resolveNextBirthday($mhs->Tanggal_Lahir, $today);
            $daysLeft = (int) $today->diffInDays($nextBirthday, false);

            if ($daysLeft < 0 || $daysLeft > 7) {
                continue;
            }

            $mhs->setAttribute('days_until_birthday', $daysLeft);
            $mhs->setAttribute('next_birthday_date', $nextBirthday);

            if ($daysLeft === 0) {
                $todayBirthdays->push($mhs);
            } else {
                $upcomingBirthdays->push($mhs);
            }
        }

        return [
            'todayBirthdays' => $todayBirthdays->sortBy('Nama_Mahasiswa')->values(),
            'upcomingBirthdays' => $upcomingBirthdays
                ->sortBy(fn (Mahasiswa $m) => [$m->days_until_birthday, $m->Nama_Mahasiswa])
                ->values(),
        ];
    }

    /**
     * Hitung tanggal ulang tahun terdekat (hari ini atau berikutnya), aman untuk tahun kabisat & lintas tahun.
     */
    private function resolveNextBirthday(Carbon $birthDate, Carbon $today): Carbon
    {
        $candidate = $this->birthdayInYear($birthDate, $today->year);

        if ($candidate->lt($today)) {
            $candidate = $this->birthdayInYear($birthDate, $today->year + 1);
        }

        return $candidate;
    }

    private function birthdayInYear(Carbon $birthDate, int $year): Carbon
    {
        $day = ($birthDate->month === 2 && $birthDate->day === 29 && ! Carbon::create($year, 1, 1)->isLeapYear())
            ? 28
            : $birthDate->day;

        return Carbon::create($year, $birthDate->month, $day)->startOfDay();
    }

    /**
     * Pilih 1 playlist Spotify secara bergiliran setiap minggu dan siapkan daftar playlist kelas.
     *
     * @return array{
     *     featuredPlaylist: SpotifyPlaylist|null,
     *     myPlaylist: SpotifyPlaylist|null,
     *     otherPlaylists: Collection<int, SpotifyPlaylist>,
     *     currentWeekNumber: int
     * }
     */
    private function spotifyShowcase(User $user): array
    {
        $now = Carbon::now();

        if (! Schema::hasTable('spotify_playlists')) {
            return [
                'featuredPlaylist' => null,
                'myPlaylist' => null,
                'otherPlaylists' => collect(),
                'currentWeekNumber' => $now->isoWeek(),
            ];
        }

        $playlists = SpotifyPlaylist::query()
            ->with('user.mahasiswa.kelas')
            ->orderBy('id')
            ->get();

        $myPlaylist = $playlists->firstWhere('user_id', $user->id);
        $featuredPlaylist = null;

        if ($playlists->isNotEmpty()) {
            $weekSeed = ($now->isoWeekYear * 53) + $now->isoWeek();
            $featuredPlaylist = $playlists->values()->get($weekSeed % $playlists->count());
        }

        $otherPlaylists = $playlists
            ->reject(fn (SpotifyPlaylist $p) => $featuredPlaylist && $p->id === $featuredPlaylist->id)
            ->values();

        return [
            'featuredPlaylist' => $featuredPlaylist,
            'myPlaylist' => $myPlaylist,
            'otherPlaylists' => $otherPlaylists,
            'currentWeekNumber' => $now->isoWeek(),
        ];
    }

    private function piketSummary(User $user): array
    {
        if (! Schema::hasTable('pikets')) {
            return [
                'piketSaya' => null,
                'effectivePiket' => null,
                'activeSwap' => null,
                'piketItems' => collect(),
                'piketHariIni' => collect(),
                'piketTotal' => 0,
                'piketPendingSwaps' => 0,
                'pengambilanTerbaru' => collect(),
                'hariIniNama' => null,
            ];
        }

        $hariMap = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat'];
        $hariIni = $hariMap[now()->dayOfWeekIso] ?? null;

        $piketSaya = $user->piket?->load(['item', 'latestPengambilan']);
        $activeSwap = ($piketSaya && Schema::hasTable('piket_swap_requests'))
            ? PiketSwapRequest::query()
                ->activeThisWeek()
                ->where(function ($q) use ($piketSaya): void {
                    $q->where('requester_piket_id', $piketSaya->id)
                        ->orWhere('target_piket_id', $piketSaya->id);
                })
                ->with(['requesterPiket', 'targetPiket'])
                ->latest('id')
                ->first()
            : null;

        $effectivePiket = $piketSaya;
        if ($activeSwap && $piketSaya) {
            $effectivePiket = $activeSwap->requester_piket_id === $piketSaya->id
                ? $activeSwap->targetPiket
                : $activeSwap->requesterPiket;
        }

        return [
            'piketSaya' => $piketSaya,
            'effectivePiket' => $effectivePiket,
            'activeSwap' => $activeSwap,
            'piketItems' => Schema::hasTable('items') ? Item::query()->orderBy('kode_item')->get() : collect(),
            'piketHariIni' => $hariIni ? Piket::query()->where('hari', $hariIni)->orderBy('id')->get() : collect(),
            'piketTotal' => Piket::query()->count(),
            'piketPendingSwaps' => Schema::hasTable('piket_swap_requests') ? PiketSwapRequest::query()->where('status', 'pending')->count() : 0,
            'pengambilanTerbaru' => Schema::hasTable('pengambilans') ? Pengambilan::query()->with(['piket.item', 'user'])->latest('id')->take(5)->get() : collect(),
            'hariIniNama' => $hariIni,
        ];
    }
}
