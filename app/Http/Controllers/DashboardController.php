<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Jabatan;
use App\Models\Jadwal\JadwalAgenda;
use App\Models\Jadwal\JadwalMk;
use App\Models\Kelas;
use App\Models\Laporan;
use App\Models\Mahasiswa;
use App\Models\Media;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Pengurus;
use App\Models\Pesan;
use App\Models\Piket;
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
        $user = $request->user()->load('mahasiswa.kelas', 'mahasiswa.pengurus.jabatan');

        return view('dashboard.admin', array_merge(
            compact('user'),
            ['isAdmin' => true],
            $this->systemOverview($user),
            $this->birthdayNotifications(),
            $this->spotifyShowcase($user)
        ));
    }

    public function user(Request $request): View
    {
        $user = $request->user()->load('mahasiswa.kelas', 'mahasiswa.pengurus.jabatan');

        return view('dashboard.user', array_merge(
            compact('user'),
            ['isAdmin' => false],
            $this->systemOverview($user),
            $this->birthdayNotifications(),
            $this->spotifyShowcase($user)
        ));
    }

    /**
     * Kumpulkan ringkasan singkat seluruh fitur sistem untuk ditampilkan di Dashboard.
     *
     * @return array<string, mixed>
     */
    private function systemOverview(User $user): array
    {
        $today = Carbon::today();
        $todayDayName = $today->locale('id')->translatedFormat('l');

        $primaryKelas = Schema::hasTable('kelas')
            ? Kelas::orderByDesc('Angkatan')->orderBy('Nama_Kelas')->first()
            : null;
        $totalKelas = Schema::hasTable('kelas') ? Kelas::count() : 0;

        $totalMahasiswa = Schema::hasTable('mahasiswa') ? Mahasiswa::count() : 0;
        $totalPengurus  = Schema::hasTable('pengurus') ? Pengurus::count() : 0;
        $totalJabatan   = Schema::hasTable('jabatan') ? Jabatan::count() : 0;

        $pengurusInti = Schema::hasTable('pengurus')
            ? Pengurus::with(['mahasiswa', 'jabatan'])
                ->orderBy('ID_Jabatan')
                ->take(4)
                ->get()
            : collect();

        $todaySchedules = collect();
        $totalJadwalMk = 0;
        if (Schema::hasTable('jadwal_mk')) {
            $totalJadwalMk = JadwalMk::count();
            $todaySchedules = JadwalMk::with(['mataKuliah', 'dosenPengampu', 'ruanganLokasi'])
                ->where(function ($q) use ($todayDayName, $today) {
                    $q->where(function ($reg) use ($todayDayName) {
                        $reg->where('is_pengganti', false)->where('hari', $todayDayName);
                    })->orWhere(function ($sub) use ($today) {
                        $sub->where('is_pengganti', true)->whereDate('tanggal', $today);
                    });
                })
                ->orderBy('jam_mulai')
                ->get();
        }

        $upcomingAgendas = collect();
        $totalAgendas = 0;
        if (Schema::hasTable('jadwal_agenda')) {
            $totalAgendas = JadwalAgenda::count();
            $upcomingAgendas = JadwalAgenda::with(['agendaNonAkademik', 'ruanganLokasi'])
                ->whereDate('tanggal', '>=', $today)
                ->orderBy('tanggal')
                ->orderBy('jam_mulai')
                ->take(3)
                ->get();
        }

        $totalAlbums = Schema::hasTable('album') ? Album::count() : 0;
        $totalMedia  = Schema::hasTable('media') ? Media::where('disembunyikan', false)->count() : 0;
        $latestAlbums = Schema::hasTable('album')
            ? Album::withCount(['media' => fn ($q) => $q->where('disembunyikan', false)])
                ->orderByDesc('tgl_acara')
                ->orderByDesc('id_album')
                ->take(2)
                ->get()
            : collect();

        $totalPesan = Schema::hasTable('pesan') ? Pesan::where('disembunyikan', false)->count() : 0;
        $latestPesan = Schema::hasTable('pesan')
            ? Pesan::with('pengirim')
                ->where('disembunyikan', false)
                ->orderByDesc('id_pesan')
                ->take(2)
                ->get()
            : collect();

        $pendingLaporan = Schema::hasTable('laporan')
            ? Laporan::where('status', Laporan::STATUS_MENUNGGU)->count()
            : 0;

        $kasMasuk  = Schema::hasTable('pembayaran') ? (int) Pembayaran::sum('nominal') : 0;
        $kasKeluar = Schema::hasTable('pengeluaran') ? (int) Pengeluaran::sum('nominal') : 0;
        $kasSaldo  = $kasMasuk - $kasKeluar;

        $todayPikets = collect();
        $totalPiket  = 0;
        if (Schema::hasTable('pikets')) {
            $totalPiket = Piket::count();
            $todayPikets = Piket::with('item')
                ->where('hari', $todayDayName)
                ->orderBy('nomor_absen')
                ->get();
        }

        $userStats = [
            'total'      => User::count(),
            'active'     => User::active()->count(),
            'unverified' => User::whereNull('email_verified_at')->count(),
        ];

        return compact(
            'today',
            'todayDayName',
            'primaryKelas',
            'totalKelas',
            'totalMahasiswa',
            'totalPengurus',
            'totalJabatan',
            'pengurusInti',
            'todaySchedules',
            'totalJadwalMk',
            'upcomingAgendas',
            'totalAgendas',
            'totalAlbums',
            'totalMedia',
            'latestAlbums',
            'totalPesan',
            'latestPesan',
            'pendingLaporan',
            'kasMasuk',
            'kasKeluar',
            'kasSaldo',
            'todayPikets',
            'totalPiket',
            'userStats'
        );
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
                'featuredPlaylist'  => null,
                'myPlaylist'        => null,
                'otherPlaylists'    => collect(),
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
            'featuredPlaylist'  => $featuredPlaylist,
            'myPlaylist'        => $myPlaylist,
            'otherPlaylists'    => $otherPlaylists,
            'currentWeekNumber' => $now->isoWeek(),
        ];
    }
}
