<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesan extends Model
{
    protected $table = 'pesan';
    protected $primaryKey = 'id_pesan';

    protected $fillable = ['isi_pesan', 'anonim', 'id_pengguna', 'id_tertuju', 'disembunyikan'];

    protected $casts = [
        'anonim'        => 'boolean',
        'disembunyikan' => 'boolean',
        'tgl_buat'      => 'datetime',
    ];

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_pesan', 'id_pesan');
    }

    public function pengirim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function tertuju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_tertuju');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('disembunyikan', false);
    }
}
