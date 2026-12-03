<?php

namespace Tests\Feature;

use App\Models\Pesan;
use App\Models\User;
use Tests\TestCase;

class PesanTagTest extends TestCase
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
            'database/migrations/2026_11_18_041652_create_album_table.php',
            'database/migrations/2026_11_18_041704_create_pesan_table.php',
            'database/migrations/2026_11_18_041711_create_media_table.php',
            'database/migrations/2026_11_18_041718_create_laporan_table.php',
            'database/migrations/2026_11_29_100001_add_owner_columns_to_memori_tables.php',
            'database/migrations/2026_12_01_000001_add_id_tertuju_to_pesan_table.php',
        ];

        foreach ($migrations as $migration) {
            $this->artisan('migrate', ['--path' => $migration]);
        }
    }

    public function test_user_can_tag_another_user_and_tagged_user_sees_highlight(): void
    {
        $sender = User::factory()->create(['name' => 'Budi Santoso']);
        $tagged = User::factory()->create(['name' => 'Siti Aminah']);
        $other = User::factory()->create(['name' => 'Andi Wijaya']);

        $this->actingAs($sender)
            ->post(route('pesan.store'), [
                'isi_pesan'  => 'Semangat UTS-nya ya!',
                'id_tertuju' => $tagged->id,
                'anonim'     => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('pesan', [
            'isi_pesan'   => 'Semangat UTS-nya ya!',
            'id_tertuju'  => $tagged->id,
            'anonim'      => true,
            'id_pengguna' => null,
        ]);

        // Tagged user sees highlight + "Untuk Kamu" badge
        $this->actingAs($tagged)
            ->get(route('pesan.index'))
            ->assertOk()
            ->assertSee('Semangat UTS-nya ya!')
            ->assertSee('Untuk Kamu')
            ->assertSee('border-2 border-[#1D4ED8]', false);

        // Other user sees @Siti Aminah badge, without highlight border
        $this->actingAs($other)
            ->get(route('pesan.index'))
            ->assertOk()
            ->assertSee('Semangat UTS-nya ya!')
            ->assertSee('@Siti Aminah')
            ->assertDontSee('border-2 border-[#1D4ED8]', false);
    }

    public function test_filter_untuk_saya_shows_only_messages_tagging_current_user(): void
    {
        $sender = User::factory()->create(['name' => 'Pengirim']);
        $tagged = User::factory()->create(['name' => 'Penerima']);

        Pesan::forceCreate([
            'isi_pesan'   => 'Pesan khusus untuk penerima',
            'anonim'      => false,
            'id_pengguna' => $sender->id,
            'id_tertuju'  => $tagged->id,
            'tgl_buat'    => now(),
        ]);

        Pesan::forceCreate([
            'isi_pesan'   => 'Pesan umum untuk semua',
            'anonim'      => false,
            'id_pengguna' => $sender->id,
            'id_tertuju'  => null,
            'tgl_buat'    => now(),
        ]);

        $this->actingAs($tagged)
            ->get(route('pesan.index', ['filter' => 'untuk_saya']))
            ->assertOk()
            ->assertSee('Pesan khusus untuk penerima')
            ->assertDontSee('Pesan umum untuk semua');
    }
}
