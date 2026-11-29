<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Media extends Model
{
    protected $table = 'media';
    protected $primaryKey = 'id_media';

    protected $fillable = ['id_album', 'file_path', 'caption', 'id_pengguna', 'disembunyikan'];

    protected $casts = [
        'tgl_upload'    => 'datetime',
        'disembunyikan' => 'boolean',
    ];

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class, 'id_album', 'id_album');
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_media', 'id_media');
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('disembunyikan', false);
    }

    public function isVideo(): bool
    {
        $ext = strtolower(pathinfo((string) $this->file_path, PATHINFO_EXTENSION));

        return in_array($ext, ['mp4', 'webm', 'mov', 'm4v'], true);
    }
}
