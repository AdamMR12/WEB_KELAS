<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Album extends Model
{
    protected $table = 'album';
    protected $primaryKey = 'id_album';

    protected $fillable = ['nama_album', 'tgl_acara'];

    protected $casts = [
        'tgl_acara' => 'date',
    ];

    public function media(): HasMany
    {
        return $this->hasMany(Media::class, 'id_album', 'id_album');
    }

    public function cover(): HasOne
    {
        return $this->hasOne(Media::class, 'id_album', 'id_album')
            ->ofMany(['id_media' => 'max'], fn ($q) => $q->where('disembunyikan', false));
    }
}
