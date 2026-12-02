<?php

namespace Tests\Feature;

use App\Models\Piket;
use App\Models\PiketSwapRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RolesAndPiketSwapTest extends TestCase
{
    use RefreshDatabase;

    public function test_both_admin_and_petugas_views_are_accessible_without_login(): void
    {
        User::factory()->create(['role' => 'admin', 'name' => 'Ketua Kelas']);
        $petugas = User::factory()->create(['role' => 'petugas', 'name' => 'Cendra']);
        Piket::create([
            'nama' => 'Cendra',
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
            'waktu_pengambilan' => '07:00',
            'waktu_pengembalian' => '15:00',
            'user_id' => $petugas->id,
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan piket');

        $this->get(route('petugas.dashboard'))
            ->assertOk()
            ->assertSee('Jadwal saya')
            ->assertSee('Cendra');
    }

    public function test_role_middleware_restricts_each_dashboard(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'petugas']))
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('petugas.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_dashboard_lists_petugas_accounts_and_their_schedules(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create([
            'name' => 'Anggota 01',
            'email' => 'anggota.01@piketku.test',
            'role' => 'petugas',
        ]);
        Piket::create([
            'nama' => 'Anggota 01',
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
            'user_id' => $petugas->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Akun petugas')
            ->assertSee('anggota.01@piketku.test')
            ->assertSee('Anggota 01')
            ->assertSee('Senin')
            ->assertDontSee('Anggota 01 · Senin');
    }

    public function test_admin_and_petugas_pages_render_separately(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas']);
        $piket = Piket::create([
            'nama' => $petugas->name,
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
            'waktu_pengambilan' => '07:00',
            'waktu_pengembalian' => '15:00',
            'user_id' => $petugas->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan piket')
            ->assertSee('Buat akun petugas');
        $this->get(route('admin.pikets.index'))->assertOk()->assertSee('Kartu lab diambil oleh dosen.');
        $this->get(route('admin.swaps.index'))->assertOk()->assertSee('Persetujuan tukar jadwal');

        $this->actingAs($petugas)
            ->get(route('petugas.dashboard'))
            ->assertOk()
            ->assertSee('Jadwal saya')
            ->assertSee('Kartu lab diambil oleh dosen.')
            ->assertSee('07:00');
        $this->get(route('petugas.swaps.index'))->assertOk()->assertSee('Ajukan tukar jadwal');
        $this->assertNotNull($piket->fresh()->user_id);
    }

    public function test_admin_can_create_a_petugas_account_linked_to_a_schedule(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $piket = Piket::create([
            'nama' => 'Rani',
            'hari' => 'Kamis',
            'tugas' => 'Mengambil kabel HDMI',
            'waktu_pengambilan' => '07:00',
            'waktu_pengembalian' => '15:00',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.petugas.store'), [
                'name' => 'Rani',
                'email' => 'rani@example.test',
                'password' => 'password123',
                'piket_id' => $piket->id,
            ])
            ->assertRedirect(route('admin.dashboard'));

        $user = User::where('email', 'rani@example.test')->firstOrFail();
        $this->assertSame('petugas', $user->role);
        $this->assertSame($user->id, $piket->fresh()->user_id);
    }

    public function test_admin_approval_creates_temporary_weekly_swap_without_altering_permanent_schedule(): void
    {
        [$admin, $requester, $requesterPiket, $targetPiket, $swap] = $this->makeSwapScenario();

        $this->actingAs($admin)
            ->post(route('admin.swaps.approve', $swap))
            ->assertRedirect(route('admin.swaps.index'));

        // Jadwal permanen tidak berubah (minggu depan kembali ke hari asal)
        $this->assertDatabaseHas('pikets', [
            'id' => $requesterPiket->id,
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
        ]);
        $this->assertDatabaseHas('pikets', [
            'id' => $targetPiket->id,
            'hari' => 'Selasa',
            'tugas' => 'Mengambil terminal',
        ]);
        $this->assertDatabaseHas('piket_swap_requests', [
            'id' => $swap->id,
            'status' => 'approved',
            'reviewed_by_user_id' => $admin->id,
        ]);
        $freshSwap = $swap->fresh();
        $this->assertSame(now()->startOfWeek()->toDateString(), $freshSwap->berlaku_mulai?->toDateString());
        $this->assertSame(now()->endOfWeek()->toDateString(), $freshSwap->berlaku_sampai?->toDateString());
        $this->assertSame($requester->id, $requesterPiket->fresh()->user_id);

        // Minggu ini dashboard petugas menampilkan jadwal pengganti sementara
        $this->actingAs($requester)
            ->get(route('petugas.dashboard'))
            ->assertOk()
            ->assertSee('Tukar Sementara')
            ->assertSee('Minggu depan jadwalmu otomatis kembali ke hari');
    }

    public function test_admin_rejection_keeps_both_schedules_unchanged(): void
    {
        [$admin, , $requesterPiket, $targetPiket, $swap] = $this->makeSwapScenario();

        $this->actingAs($admin)
            ->post(route('admin.swaps.reject', $swap), ['review_note' => 'Jadwal kelas bentrok.'])
            ->assertRedirect(route('admin.swaps.index'));

        $this->assertSame('Senin', $requesterPiket->fresh()->hari);
        $this->assertSame('Selasa', $targetPiket->fresh()->hari);
        $this->assertDatabaseHas('piket_swap_requests', [
            'id' => $swap->id,
            'status' => 'rejected',
            'review_note' => 'Jadwal kelas bentrok.',
        ]);
    }

    public function test_petugas_can_submit_a_swap_request(): void
    {
        [$admin, $requester, , $targetPiket] = $this->makeSwapScenario();
        PiketSwapRequest::query()->delete();
        $targetUser = $targetPiket->user;

        $this->actingAs($requester)
            ->post(route('petugas.swaps.store'), [
                'target_piket_id' => $targetPiket->id,
                'note' => 'Ada kegiatan sekolah.',
            ])
            ->assertRedirect(route('petugas.swaps.index'));

        $swap = PiketSwapRequest::firstOrFail();
        $this->assertDatabaseHas('piket_swap_requests', [
            'id' => $swap->id,
            'requester_user_id' => $requester->id,
            'target_piket_id' => $targetPiket->id,
            'status' => 'pending',
        ]);

        // Belum disepakati ketua kelas -> petugas tujuan belum menerima notifikasi
        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $targetUser->id,
            'notifiable_type' => User::class,
        ]);

        // Setelah disetujui ketua kelas -> petugas tujuan menerima notifikasi
        $this->actingAs($admin)
            ->post(route('admin.swaps.approve', $swap))
            ->assertRedirect(route('admin.swaps.index'));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $targetUser->id,
            'notifiable_type' => User::class,
            'type' => \App\Notifications\SwapRequestReceived::class,
        ]);

        $notification = $targetUser->notifications()->firstOrFail();
        $this->actingAs($targetUser)
            ->getJson(route('notifications.index'))
            ->assertOk()
            ->assertJsonPath('unreadCount', 1)
            ->assertJsonPath('notifications.0.message', $requester->name.' bertukar jadwal denganmu (disetujui ketua kelas).');
        $this->actingAs($targetUser)
            ->get(route('petugas.dashboard'))
            ->assertOk()
            ->assertSee('bell-count')
            ->assertSee('bertukar jadwal denganmu (disetujui ketua kelas).');

        $this->post(route('notifications.read', $notification->id))
            ->assertRedirect(route('petugas.swaps.index'));
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_petugas_swap_request_requires_a_reason(): void
    {
        [, $requester, , $targetPiket] = $this->makeSwapScenario();
        PiketSwapRequest::query()->delete();

        $this->actingAs($requester)
            ->from(route('petugas.swaps.index'))
            ->post(route('petugas.swaps.store'), [
                'target_piket_id' => $targetPiket->id,
                'note' => '',
            ])
            ->assertSessionHasErrors('note');

        $this->assertDatabaseCount('piket_swap_requests', 0);
    }

    public function test_petugas_can_cancel_pending_swap_request(): void
    {
        [, $requester, , , $swap] = $this->makeSwapScenario();

        $this->actingAs($requester)
            ->delete(route('petugas.swaps.cancel', $swap))
            ->assertRedirect(route('petugas.swaps.index'));

        $this->assertDatabaseMissing('piket_swap_requests', ['id' => $swap->id]);
    }

    public function test_petugas_can_record_ambil_and_kembalikan_equipment(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->seed(\Database\Seeders\ItemSeeder::class);
        $item = \App\Models\Item::where('kode_item', 'PRJ-01')->firstOrFail();
        $petugas = User::factory()->create(['role' => 'petugas']);
        $piket = Piket::create([
            'nama' => $petugas->name,
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
            'waktu_pengambilan' => '07:00',
            'waktu_pengembalian' => '15:00',
            'user_id' => $petugas->id,
            'item_id' => $item->id,
        ]);

        $this->actingAs($petugas)
            ->post(route('petugas.pengambilan.ambil'), [
                'foto_pengambilan' => \Illuminate\Http\UploadedFile::fake()->image('proyektor.jpg'),
            ])
            ->assertRedirect(route('petugas.dashboard'));

        $pengambilan = \App\Models\Pengambilan::where('piket_id', $piket->id)->firstOrFail();
        $this->assertSame('sedang_dipegang', $pengambilan->status_pengambilan);
        $this->assertNotNull($pengambilan->foto_pengambilan);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($pengambilan->foto_pengambilan);
        $this->assertSame('sedang_dipegang', $item->fresh()->status_item);

        $this->actingAs($petugas)
            ->post(route('petugas.pengambilan.kembalikan'))
            ->assertRedirect(route('petugas.dashboard'));

        $this->assertDatabaseHas('pengambilans', [
            'piket_id' => $piket->id,
            'status_pengambilan' => 'sudah_kembali',
        ]);
        $this->assertSame('tersedia', $item->fresh()->status_item);
    }

    public function test_petugas_pickup_requires_photo_upload(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        Piket::create([
            'nama' => $petugas->name,
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
            'user_id' => $petugas->id,
        ]);

        $this->actingAs($petugas)
            ->from(route('petugas.dashboard'))
            ->post(route('petugas.pengambilan.ambil'))
            ->assertSessionHasErrors('foto_pengambilan');

        $this->assertDatabaseCount('pengambilans', 0);
    }

    public function test_admin_can_update_and_delete_petugas_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas', 'name' => 'Lama', 'email' => 'lama@piketku.test']);
        $piket = Piket::create([
            'nama' => 'Lama',
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
            'user_id' => $petugas->id,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.petugas.update', $petugas), [
                'nim' => '10112099',
                'name' => 'Baru',
                'email' => 'baru@piketku.test',
            ])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('users', [
            'id' => $petugas->id,
            'nim' => '10112099',
            'name' => 'Baru',
            'email' => 'baru@piketku.test',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.petugas.destroy', $petugas))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseMissing('users', ['id' => $petugas->id]);
        $this->assertNull($piket->fresh()->user_id);
    }

    private function makeSwapScenario(): array
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $requester = User::factory()->create(['role' => 'petugas']);
        $target = User::factory()->create(['role' => 'petugas']);
        $requesterPiket = Piket::create([
            'nama' => $requester->name,
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
            'waktu_pengambilan' => '07:00',
            'waktu_pengembalian' => '15:00',
            'user_id' => $requester->id,
        ]);
        $targetPiket = Piket::create([
            'nama' => $target->name,
            'hari' => 'Selasa',
            'tugas' => 'Mengambil terminal',
            'waktu_pengambilan' => '08:00',
            'waktu_pengembalian' => '14:00',
            'user_id' => $target->id,
        ]);
        $swap = PiketSwapRequest::create([
            'requester_user_id' => $requester->id,
            'requester_piket_id' => $requesterPiket->id,
            'target_piket_id' => $targetPiket->id,
            'note' => 'Ada kegiatan sekolah.',
        ]);

        return [$admin, $requester, $requesterPiket, $targetPiket, $swap];
    }
}
