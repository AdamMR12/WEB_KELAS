<?php

namespace App\Http\Controllers;

use App\Models\SpotifyPlaylist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SpotifyPlaylistController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul'       => ['required', 'string', 'max:120'],
            'spotify_url' => ['required', 'url', 'max:255'],
            'catatan'     => ['nullable', 'string', 'max:200'],
        ]);

        $parsed = SpotifyPlaylist::parseSpotifyUrl($data['spotify_url']);

        if ($parsed === null) {
            return back()
                ->withInput()
                ->withErrors([
                    'spotify_url' => 'Gunakan link Spotify playlist/album/lagu yang valid (contoh: https://open.spotify.com/playlist/...).',
                ]);
        }

        SpotifyPlaylist::updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'judul'        => $data['judul'],
                'spotify_url'  => trim($data['spotify_url']),
                'spotify_id'   => $parsed['id'],
                'spotify_type' => $parsed['type'],
                'catatan'      => $data['catatan'] ?? null,
            ]
        );

        return back()->with('success', 'Playlist Spotify kamu berhasil disimpan!');
    }

    public function destroy(Request $request): RedirectResponse
    {
        SpotifyPlaylist::where('user_id', $request->user()->id)->delete();

        return back()->with('success', 'Playlist Spotify kamu berhasil dihapus.');
    }
}
