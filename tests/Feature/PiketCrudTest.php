<?php

namespace Tests\Feature;

use App\Models\Piket;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PiketCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['level' => 1, 'role' => 'admin', 'email_verified_at' => now()]));
    }

    public function test_schedule_list_page_renders(): void
    {
        Piket::create([
            'nama' => 'Budi Santoso',
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
            'waktu_pengambilan' => '07:00',
            'waktu_pengembalian' => '15:00',
        ]);

        $this->get(route('admin.pikets.index'))
            ->assertOk()
            ->assertSee('Kelola jadwal piket')
            ->assertSee('Waktu pengambilan')
            ->assertSee('Waktu pengembalian')
            ->assertSee('07:00')
            ->assertSee('15:00')
            ->assertSee('Kartu lab diambil oleh dosen.');
    }

    public function test_schedule_list_groups_schedules_by_day_and_supports_day_filter(): void
    {
        Piket::create([
            'nama' => 'Budi Santoso',
            'nomor_absen' => 3,
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
            'waktu_pengambilan' => '07:00',
            'waktu_pengembalian' => '15:00',
        ]);

        Piket::create([
            'nama' => 'Siti Nuraniyyah',
            'nomor_absen' => 1,
            'hari' => 'Rabu',
            'tugas' => 'Mengambil terminal',
            'waktu_pengambilan' => '07:00',
            'waktu_pengembalian' => '15:00',
        ]);

        $this->get(route('admin.pikets.index'))
            ->assertOk()
            ->assertSee('Jadwal piket per hari')
            ->assertSee('Senin')
            ->assertSee('Selasa')
            ->assertSee('Rabu')
            ->assertSee('Kamis')
            ->assertSee('Jumat')
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Nuraniyyah');

        $this->get(route('admin.pikets.index', ['hari' => 'Senin']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Nuraniyyah');
    }

    public function test_seeder_creates_26_schedules_with_the_three_class_tasks(): void
    {
        $this->seed(\Database\Seeders\ItemSeeder::class);
        $this->seed(\Database\Seeders\PiketSeeder::class);

        $this->assertDatabaseCount('items', 4);
        $this->assertDatabaseCount('proyektors', 1);
        $this->assertDatabaseCount('terminals', 1);
        $this->assertDatabaseCount('kabels', 1);
        $this->assertDatabaseCount('kartu_labs', 1);

        $this->assertDatabaseCount('pikets', 26);
        $this->assertDatabaseHas('pikets', ['nama' => 'Aakip Hasan Mutakin', 'nomor_absen' => 1, 'hari' => 'Selasa']);
        $this->assertDatabaseHas('pikets', ['nama' => 'Al Ikhsan', 'nomor_absen' => 4, 'hari' => 'Selasa']);
        $this->assertDatabaseMissing('pikets', ['nama' => 'Al Ikhsan', 'hari' => 'Kamis']);
        $this->assertDatabaseHas('pikets', ['nama' => 'Zidan Maulana Haitami', 'nomor_absen' => 26, 'hari' => 'Kamis']);
        $this->assertDatabaseMissing('pikets', ['nama' => 'Ivan']);
        $this->assertDatabaseMissing('pikets', ['nama' => 'Lutpi']);
        $this->assertDatabaseMissing('pikets', ['nama' => 'Eka Shinta']);
        $this->assertEqualsCanonicalizing([
            'Mengambil proyektor',
            'Mengambil terminal',
            'Mengambil kabel HDMI',
            'Menghapus papan tulis',
        ], Piket::query()->distinct()->pluck('tugas')->all());
        $this->assertSame('07:00', Piket::firstOrFail()->waktu_pengambilan);
    }

    public function test_a_piket_schedule_can_be_created_updated_and_deleted(): void
    {
        $data = [
            'nama' => 'Budi Santoso',
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
            'waktu_pengambilan' => '07:00',
            'waktu_pengembalian' => '15:00',
        ];

        $this->post(route('admin.pikets.store'), $data)->assertRedirect(route('admin.pikets.index'));
        $piket = Piket::firstOrFail();
        $this->assertDatabaseHas('pikets', $data);

        $this->put(route('admin.pikets.update', $piket), [
            'nama' => 'Budi Santoso',
            'hari' => 'Rabu',
            'tugas' => 'Mengambil kabel HDMI',
            'waktu_pengambilan' => '08:00',
            'waktu_pengembalian' => '14:00',
        ])->assertRedirect(route('admin.pikets.index'));
        $this->assertDatabaseHas('pikets', ['id' => $piket->id, 'hari' => 'Rabu']);

        $this->delete(route('admin.pikets.destroy', $piket))->assertRedirect(route('admin.pikets.index'));
        $this->assertDatabaseMissing('pikets', ['id' => $piket->id]);
    }

    public function test_return_time_must_be_after_pickup_time(): void
    {
        $this->from(route('admin.pikets.index'))
            ->post(route('admin.pikets.store'), [
                'nama' => 'Budi Santoso',
                'hari' => 'Senin',
                'tugas' => 'Mengambil proyektor',
                'waktu_pengambilan' => '10:00',
                'waktu_pengembalian' => '09:59',
            ])
            ->assertSessionHasErrors('waktu_pengembalian');

        $this->assertDatabaseCount('pikets', 0);
    }
}