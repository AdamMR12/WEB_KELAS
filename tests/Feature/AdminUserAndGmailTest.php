<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminUserAndGmailTest extends TestCase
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

    public function test_admin_can_create_new_account_and_user_can_login(): void
    {
        $admin = User::factory()->create(['level' => User::LEVEL_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Buat Akun Baru');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name'        => 'Mahasiswa Baru',
                'email'       => 'mahasiswabaru@gmail.com',
                'password'    => 'Rahasia123',
                'level'       => User::LEVEL_USER,
                'auto_verify' => '1',
            ])
            ->assertRedirect();

        $created = User::where('email', 'mahasiswabaru@gmail.com')->firstOrFail();
        $this->assertTrue($created->hasVerifiedEmail());
        $this->assertTrue($created->is_active);
        $this->assertSame(User::LEVEL_USER, $created->level);

        auth()->logout();

        $this->post(route('login.attempt'), [
            'email'    => 'mahasiswabaru@gmail.com',
            'password' => 'Rahasia123',
        ])->assertRedirect(route('dashboard.user'));

        $this->assertAuthenticatedAs($created);
    }

    public function test_regular_user_cannot_access_admin_users_page(): void
    {
        $user = User::factory()->create(['level' => User::LEVEL_USER]);

        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.users.store'), [
            'name'     => 'Ilegal',
            'email'    => 'ilegal@gmail.com',
            'password' => 'Password123',
            'level'    => User::LEVEL_USER,
        ])->assertForbidden();
    }

    public function test_admin_can_toggle_active_and_verify_user(): void
    {
        $admin = User::factory()->create(['level' => User::LEVEL_ADMIN]);
        $target = User::factory()->unverified()->create(['level' => User::LEVEL_USER, 'is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.users.verify', $target))
            ->assertRedirect();

        $this->assertTrue($target->fresh()->hasVerifiedEmail());

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-active', $target))
            ->assertRedirect();

        $this->assertFalse($target->fresh()->is_active);

        // Cannot deactivate self
        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-active', $admin))
            ->assertRedirect();

        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_updating_gmail_on_profile_resets_verification_and_sends_email(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'lama@kelas.local',
            'level' => User::LEVEL_USER,
        ]);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name'           => 'Budi Santoso',
                'email'          => 'budisantoso@gmail.com',
                'phone'          => '08123456789',
                'nim'            => '10112099',
                'nama_mahasiswa' => 'Budi Santoso',
                'tanggal_lahir'  => '2006-05-10',
                'id_kelas'       => 'K001',
            ])
            ->assertRedirect(route('verification.notice'));

        $fresh = $user->fresh();
        $this->assertSame('budisantoso@gmail.com', $fresh->email);
        $this->assertNull($fresh->email_verified_at);

        Notification::assertSentTo($fresh, VerifyEmail::class);
    }
}
