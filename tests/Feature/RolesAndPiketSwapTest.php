<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Pengambilan;
use App\Models\Piket;
use App\Models\PiketSwapRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RolesAndPiketSwapTest extends TestCase
{
    use RefreshDatabase;

    public function test_unified_dashboards_and_navbar_include_piket_feature(): void
    {
        $admin = User::factory()->create(['level' => 1, 'role' => 'admin', 'email_verified_at' => now()]);
        $petugas = User::factory()->create(['level' => 2, 'role' => 'petugas', 'email_verified_at' => now()]);
        Piket::create([
            'nama' => $petugas->name,
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
            'waktu_pengambilan' => '07:00',
            'waktu_pengembalian' => '15:00',
            'user_id' => $petugas->id,
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('Jadwal Piket')
            ->assertSee('Kelola Jadwal Piket');

        $this->actingAs($petugas)
            ->get(route('dashboard.user'))
            ->assertOk()
            ->assertSee('Jadwal Piket')
            ->assertSee('Giliran Piket Kamu');
    }

    public function test_admin_routes_restrict_non_admin_users(): void
    {
        $petugas = User::factory()->create(['level' => 2, 'role' => 'petugas', 'email_verified_at' => now()]);

        $this->actingAs($petugas)
            ->get(route('admin.pikets.index'))
            ->assertForbidden();
    }

    public function test_admin_approval_creates_temporary_weekly_swap_without_altering_permanent_schedule(): void
    {
        [$admin, $requester, $requesterPiket, $targetPiket, $swap] = $this->makeSwapScenario();

        $this->actingAs($admin)
            ->post(route('admin.swaps.approve', $swap))
            ->assertRedirect(route('admin.swaps.index'));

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

    public function test_petugas_can_submit_and_cancel_swap_request_and_notifies_only_after_approval(): void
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
        $this->assertDatabaseMissing('notifications', ['notifiable_id' => $targetUser->id]);

        $this->actingAs($admin)
            ->post(route('admin.swaps.approve', $swap))
            ->assertRedirect(route('admin.swaps.index'));

        $this->assertDatabaseHas('notifications', ['notifiable_id' => $targetUser->id]);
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
    }

    public function test_petugas_can_record_ambil_with_required_photo_and_kembalikan(): void
    {
        Storage::fake('public');
        $this->seed(\Database\Seeders\ItemSeeder::class);
        $item = Item::where('kode_item', 'PRJ-01')->firstOrFail();
        $petugas = User::factory()->create(['level' => 2, 'role' => 'petugas', 'email_verified_at' => now()]);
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
            ->from(route('petugas.dashboard'))
            ->post(route('petugas.pengambilan.ambil'))
            ->assertSessionHasErrors('foto_pengambilan');

        $this->actingAs($petugas)
            ->post(route('petugas.pengambilan.ambil'), [
                'foto_pengambilan' => UploadedFile::fake()->image('proyektor.jpg'),
            ])
            ->assertRedirect(route('petugas.dashboard'));

        $pengambilan = Pengambilan::where('piket_id', $piket->id)->firstOrFail();
        $this->assertSame('sedang_dipegang', $pengambilan->status_pengambilan);
        Storage::disk('public')->assertExists($pengambilan->foto_pengambilan);
        $this->assertSame('sedang_dipegang', $item->fresh()->status_item);

        $this->actingAs($petugas)
            ->post(route('petugas.pengambilan.kembalikan'))
            ->assertRedirect(route('petugas.dashboard'));

        $this->assertSame('sudah_kembali', $pengambilan->fresh()->status_pengambilan);
        $this->assertSame('tersedia', $item->fresh()->status_item);
    }

    private function makeSwapScenario(): array
    {
        $admin = User::factory()->create(['level' => 1, 'role' => 'admin', 'email_verified_at' => now()]);
        $requester = User::factory()->create(['level' => 2, 'role' => 'petugas', 'email_verified_at' => now()]);
        $target = User::factory()->create(['level' => 2, 'role' => 'petugas', 'email_verified_at' => now()]);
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
