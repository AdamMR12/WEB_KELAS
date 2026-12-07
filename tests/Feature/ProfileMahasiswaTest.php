<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileMahasiswaTest extends TestCase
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
            'database/migrations/2026_12_04_000001_add_cv_and_alamat_domisili_to_mahasiswa_table.php',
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

    public function test_guest_is_redirected_from_profile(): void
    {
        $this->get(route('profile.edit'))
            ->assertRedirect(route('login'));
    }

    public function test_verified_user_can_create_and_link_mahasiswa_profile_with_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'name'  => 'Budi Awal',
            'level' => User::LEVEL_USER,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard.user'))
            ->assertOk()
            ->assertSee('Profil mahasiswa Anda belum dilengkapi.');

        $foto = UploadedFile::fake()->image('avatar.jpg', 300, 300);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name'           => 'Budi Santoso',
                'phone'          => '081234567890',
                'nim'            => '10112001',
                'nama_mahasiswa' => 'Budi Santoso',
                'tanggal_lahir'  => '2006-05-14',
                'id_kelas'       => 'K001',
                'foto'           => $foto,
            ])
            ->assertRedirect(route('profile.edit'));

        $user->refresh();
        $mahasiswa = $user->mahasiswa;

        $this->assertNotNull($mahasiswa);
        $this->assertSame('Budi Santoso', $user->name);
        $this->assertSame('081234567890', $user->phone);
        $this->assertSame('10112001', $mahasiswa->NIM);
        $this->assertSame('K001', $mahasiswa->ID_Kelas);
        $this->assertNotNull($mahasiswa->Foto);
        Storage::disk('public')->assertExists($mahasiswa->Foto);

        $this->actingAs($user)
            ->get(route('dashboard.user'))
            ->assertOk()
            ->assertSee('10112001')
            ->assertSee('SI 2A');
    }

    public function test_user_can_claim_unlinked_mahasiswa_row_and_delete_photo(): void
    {
        Storage::fake('public');

        $existing = Mahasiswa::create([
            'NIM'            => '10112004',
            'Nama_Mahasiswa' => 'Nama Lama',
            'Tanggal_Lahir'  => '2006-01-01',
            'ID_Kelas'       => 'K001',
            'user_id'        => null,
        ]);

        $user = User::factory()->create(['level' => User::LEVEL_USER]);
        $foto = UploadedFile::fake()->image('profil.png', 200, 200);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name'           => 'Adam Rizqy',
                'phone'          => '',
                'nim'            => '10112004',
                'nama_mahasiswa' => 'Adam Muhammad Rizqy',
                'tanggal_lahir'  => '2006-02-10',
                'id_kelas'       => 'K001',
                'foto'           => $foto,
            ])
            ->assertRedirect(route('profile.edit'));

        $existing->refresh();
        $this->assertSame($user->id, $existing->user_id);
        $this->assertSame('Adam Muhammad Rizqy', $existing->Nama_Mahasiswa);
        $storedPath = $existing->Foto;
        Storage::disk('public')->assertExists($storedPath);

        $this->actingAs($user)
            ->delete(route('profile.photo.destroy'))
            ->assertRedirect(route('profile.edit'));

        $existing->refresh();
        $this->assertNull($existing->Foto);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_user_cannot_claim_nim_owned_by_another_user(): void
    {
        $otherUser = User::factory()->create();
        Mahasiswa::create([
            'NIM'            => '10112007',
            'Nama_Mahasiswa' => 'Ahmad Septian',
            'Tanggal_Lahir'  => '2006-03-15',
            'ID_Kelas'       => 'K001',
            'user_id'        => $otherUser->id,
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'name'           => 'User Lain',
                'phone'          => '0811111111',
                'nim'            => '10112007',
                'nama_mahasiswa' => 'User Lain',
                'tanggal_lahir'  => '2006-04-20',
                'id_kelas'       => 'K001',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('nim');

        $this->assertNull($user->fresh()->mahasiswa);
    }

    public function test_user_can_update_existing_profile_and_replace_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['level' => User::LEVEL_USER]);
        $firstPhoto = UploadedFile::fake()->image('first.jpg', 200, 200);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name'           => 'Rina Pertama',
                'phone'          => '0811111111',
                'nim'            => '10112013',
                'nama_mahasiswa' => 'Rina Pertama',
                'tanggal_lahir'  => '2006-07-01',
                'id_kelas'       => 'K001',
                'foto'           => $firstPhoto,
            ])
            ->assertRedirect(route('profile.edit'));

        $oldPath = $user->fresh()->mahasiswa->Foto;
        Storage::disk('public')->assertExists($oldPath);

        $secondPhoto = UploadedFile::fake()->image('second.jpg', 200, 200);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name'           => 'Rina Kedua',
                'phone'          => '0822222222',
                'nim'            => '10112099',
                'nama_mahasiswa' => 'Rina Putri',
                'tanggal_lahir'  => '2006-07-02',
                'id_kelas'       => 'K001',
                'foto'           => $secondPhoto,
            ])
            ->assertRedirect(route('profile.edit'));

        $freshUser = $user->fresh('mahasiswa');
        $this->assertSame('Rina Kedua', $freshUser->name);
        $this->assertSame('0822222222', $freshUser->phone);
        $this->assertSame('10112099', $freshUser->mahasiswa->NIM);
        $this->assertSame('Rina Putri', $freshUser->mahasiswa->Nama_Mahasiswa);

        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($freshUser->mahasiswa->Foto);
    }

    public function test_user_can_save_alamat_domisili_and_upload_then_delete_cv(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['level' => User::LEVEL_USER]);
        $cvFile = UploadedFile::fake()->create('cv-budi.pdf', 200, 'application/pdf');

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name'            => 'Budi CV',
                'phone'           => '081234567899',
                'nim'             => '10112050',
                'nama_mahasiswa'  => 'Budi CV',
                'tanggal_lahir'   => '2006-05-14',
                'alamat_domisili' => 'Jl. Veteran No. 10, Subang',
                'id_kelas'        => 'K001',
                'cv'              => $cvFile,
            ])
            ->assertRedirect(route('profile.edit'));

        $mahasiswa = $user->fresh('mahasiswa')->mahasiswa;
        $this->assertSame('Jl. Veteran No. 10, Subang', $mahasiswa->Alamat_Domisili);
        $this->assertNotNull($mahasiswa->CV);
        Storage::disk('public')->assertExists($mahasiswa->CV);

        $cvPath = $mahasiswa->CV;

        $this->actingAs($user)
            ->delete(route('profile.cv.destroy'))
            ->assertRedirect(route('profile.edit'));

        $this->assertNull($mahasiswa->fresh()->CV);
        Storage::disk('public')->assertMissing($cvPath);
    }
}
