<?php

namespace App\Models\Jadwal;

use App\Models\Kelas;
use App\Models\KelasDosen;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'id_dosen';

    protected $fillable = [
        'nip',
        'nama',
    ];

    public function jadwalMk(): HasMany
    {
        return $this->hasMany(JadwalMk::class, 'id_dosen', 'id_dosen');
    }

    public function kelasWali(): HasMany
    {
        return $this->hasMany(Kelas::class, 'id_dosen', 'id_dosen');
    }

    public function kelasDiampu(): BelongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'kelas_dosen', 'id_dosen', 'ID_Kelas')
            ->withPivot(['id', 'peran', 'mata_kuliah'])
            ->withTimestamps();
    }

    public function kelasDosen(): HasMany
    {
        return $this->hasMany(KelasDosen::class, 'id_dosen', 'id_dosen');
    }
}
