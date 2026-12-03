<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpotifyPlaylist extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'spotify_url',
        'spotify_id',
        'spotify_type',
        'catatan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * URL embed resmi Spotify untuk dirender dalam iframe.
     */
    public function getEmbedUrlAttribute(): string
    {
        return "https://open.spotify.com/embed/{$this->spotify_type}/{$this->spotify_id}?utm_source=generator";
    }

    /**
     * Ekstrak tipe (playlist/album/track) dan ID dari URL Spotify publik.
     *
     * @return array{type: string, id: string}|null
     */
    public static function parseSpotifyUrl(string $url): ?array
    {
        if (! preg_match('~^https?://open\.spotify\.com/(?:intl-[a-z-]+/)?(playlist|album|track)/([A-Za-z0-9]{10,64})(?:[/?#]|$)~i', trim($url), $matches)) {
            return null;
        }

        return [
            'type' => strtolower($matches[1]),
            'id'   => $matches[2],
        ];
    }
}
