<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(Request $request): View
    {
        $user = $request->user()->load('mahasiswa.kelas');

        return view('dashboard.admin', array_merge(
            compact('user'),
            $this->birthdayNotifications()
        ));
    }

    public function user(Request $request): View
    {
        $user = $request->user()->load('mahasiswa.kelas', 'mahasiswa.pengurus.jabatan');

        return view('dashboard.user', array_merge(
            compact('user'),
            $this->birthdayNotifications()
        ));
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
}
