<?php

namespace Tests\Feature;

use App\Models\SpotifyPlaylist;
use App\Models\User;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class SpotifyPlaylistTest extends TestCase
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
            'database/migrations/2026_12_01_000002_create_spotify_playlists_table.php',
        ];

        foreach ($migrations as $migration) {
            $this->artisan('migrate', ['--path' => $migration]);
        }
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_user_can_save_valid_spotify_playlist_and_see_embed_on_dashboard(): void
    {
        $user = User::factory()->create(['name' => 'Rani Putri', 'level' => User::LEVEL_USER]);

        $this->actingAs($user)
            ->post(route('spotify.store'), [
                'judul'       => 'Nugas Tengah Malam',
                'spotify_url' => 'https://open.spotify.com/playlist/37i9dQZF1DXcBWIGoYBM5M?si=abc123',
                'catatan'     => 'Lofi santai',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('spotify_playlists', [
            'user_id'      => $user->id,
            'judul'        => 'Nugas Tengah Malam',
            'spotify_id'   => '37i9dQZF1DXcBWIGoYBM5M',
            'spotify_type' => 'playlist',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard.user'))
            ->assertOk()
            ->assertSee('Nugas Tengah Malam')
            ->assertSee('https://open.spotify.com/embed/playlist/37i9dQZF1DXcBWIGoYBM5M?utm_source=generator', false);
    }

    public function test_non_spotify_url_is_rejected(): void
    {
        $user = User::factory()->create(['level' => User::LEVEL_USER]);

        $this->actingAs($user)
            ->post(route('spotify.store'), [
                'judul'       => 'Bukan Spotify',
                'spotify_url' => 'https://youtube.com/watch?v=dQw4w9WgXcQ',
            ])
            ->assertSessionHasErrors('spotify_url');

        $this->assertDatabaseCount('spotify_playlists', 0);
    }

    public function test_weekly_rotation_switches_playlist_each_week(): void
    {
        $user1 = User::factory()->create(['name' => 'Mahasiswa Satu', 'level' => User::LEVEL_USER]);
        $user2 = User::factory()->create(['name' => 'Mahasiswa Dua', 'level' => User::LEVEL_USER]);

        SpotifyPlaylist::create([
            'user_id'      => $user1->id,
            'judul'        => 'Playlist Minggu Pertama',
            'spotify_url'  => 'https://open.spotify.com/playlist/1111111111111111111111',
            'spotify_id'   => '1111111111111111111111',
            'spotify_type' => 'playlist',
        ]);

        SpotifyPlaylist::create([
            'user_id'      => $user2->id,
            'judul'        => 'Playlist Minggu Kedua',
            'spotify_url'  => 'https://open.spotify.com/playlist/2222222222222222222222',
            'spotify_id'   => '2222222222222222222222',
            'spotify_type' => 'playlist',
        ]);

        Carbon::setTestNow(Carbon::create(2026, 12, 1, 12, 0, 0));
        $week1Response = $this->actingAs($user1)->get(route('dashboard.user'))->assertOk()->getContent();

        Carbon::setTestNow(Carbon::create(2026, 12, 8, 12, 0, 0));
        $week2Response = $this->actingAs($user1)->get(route('dashboard.user'))->assertOk()->getContent();

        $week1Embed1 = str_contains($week1Response, 'embed/playlist/1111111111111111111111');
        $week2Embed1 = str_contains($week2Response, 'embed/playlist/1111111111111111111111');

        $this->assertNotSame($week1Embed1, $week2Embed1, 'Featured playlist embed must rotate between week 1 and week 2.');
    }

    public function test_user_can_delete_own_playlist(): void
    {
        $user = User::factory()->create(['level' => User::LEVEL_USER]);

        SpotifyPlaylist::create([
            'user_id'      => $user->id,
            'judul'        => 'Akan Dihapus',
            'spotify_url'  => 'https://open.spotify.com/playlist/3333333333333333333333',
            'spotify_id'   => '3333333333333333333333',
            'spotify_type' => 'playlist',
        ]);

        $this->actingAs($user)
            ->delete(route('spotify.destroy'))
            ->assertRedirect();

        $this->assertDatabaseCount('spotify_playlists', 0);
    }
}
