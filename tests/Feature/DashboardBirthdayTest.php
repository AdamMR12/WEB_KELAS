<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardBirthdayTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $migrations = [
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_11_17_192001_create_kelas_table.php',
            'database/migrations/2026_11_17_192002_create_jabatan_table.php',
            'database/migrations/2026_11_17_192003_create_mahasiswa_table.php',
            'database/migrations/2026_11_17_192004_create_pengurus_table.php',
            'database/migrations/2026_11_29_000001_add_user_id_to_mahasiswa_table.php',
        ];

        foreach ($migrations as $migration) {
            $this->artisan('migrate', ['--path' => $migration]);
        }

        Kelas::create([
            'ID_Kelas'      => 'K001',
            'Nama_Kelas'    => 'SI 2A',
            'Program_Studi' => 'D-III Sistem Informasi',
            'Angkatan'      => 2026,
        ]);
    }

    public function test_dashboard_shows_today_and_upcoming_h7_birthdays_and_hides_out_of_range(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 28, 9, 0, 0));

        $user = User::factory()->create(['level' => User::LEVEL_USER]);

        // Ulang tahun hari ini (28 Desember)
        Mahasiswa::create([
            'NIM'            => '10112001',
            'Nama_Mahasiswa' => 'Farah Hari Ini',
            'Tanggal_Lahir'  => '2006-12-28',
            'ID_Kelas'       => 'K001',
        ]);

        // Ulang tahun H-5 lintas tahun (2 Januari)
        Mahasiswa::create([
            'NIM'            => '10112002',
            'Nama_Mahasiswa' => 'Dimas Lintas Tahun',
            'Tanggal_Lahir'  => '2006-01-02',
            'ID_Kelas'       => 'K001',
        ]);

        // Ulang tahun besok (29 Desember)
        Mahasiswa::create([
            'NIM'            => '10112003',
            'Nama_Mahasiswa' => 'Rani Besok',
            'Tanggal_Lahir'  => '2006-12-29',
            'ID_Kelas'       => 'K001',
        ]);

        // Ulang tahun H-8 (5 Januari) -> tidak boleh tampil
        Mahasiswa::create([
            'NIM'            => '10112004',
            'Nama_Mahasiswa' => 'Yoga Kejauhan',
            'Tanggal_Lahir'  => '2006-01-05',
            'ID_Kelas'       => 'K001',
        ]);

        // Ulang tahun kemarin (27 Desember) -> tidak boleh tampil
        Mahasiswa::create([
            'NIM'            => '10112005',
            'Nama_Mahasiswa' => 'Sari Kemarin',
            'Tanggal_Lahir'  => '2006-12-27',
            'ID_Kelas'       => 'K001',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard.user'));

        $response->assertOk()
            ->assertSee('Selamat Ulang Tahun!')
            ->assertSee('Farah Hari Ini')
            ->assertSee('id="birthday-ticker"', false)
            ->assertDontSee('id="birthday-popup"', false)
            ->assertSee('Ada yang akan bertambah usia!')
            ->assertSee('Dimas Lintas Tahun')
            ->assertSee('H-5')
            ->assertSee('Rani Besok')
            ->assertSee('Besok')
            ->assertDontSee('Yoga Kejauhan')
            ->assertDontSee('Sari Kemarin');

        Carbon::setTestNow();
    }

    public function test_admin_dashboard_also_shows_birthday_cards(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 29, 9, 0, 0));

        $admin = User::factory()->create(['level' => User::LEVEL_ADMIN]);

        Mahasiswa::create([
            'NIM'            => '10112010',
            'Nama_Mahasiswa' => 'Admin Ultah',
            'Tanggal_Lahir'  => '2005-11-29',
            'ID_Kelas'       => 'K001',
            'user_id'        => $admin->id,
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard.admin'));

        $response->assertOk()
            ->assertSee('Selamat Ulang Tahun!')
            ->assertSee('Admin Ultah')
            ->assertSee('Kamu!')
            ->assertSee('id="birthday-popup"', false)
            ->assertSee('ditunggu traktirannya hari ini!')
            ->assertDontSee('id="birthday-ticker"', false);

        Carbon::setTestNow();
    }
}
