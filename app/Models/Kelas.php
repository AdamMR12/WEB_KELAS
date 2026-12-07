<?php

namespace App\Models;

use App\Models\Jadwal\Dosen;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $primaryKey = 'ID_Kelas';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ID_Kelas',
        'Nama_Kelas',
        'Program_Studi',
        'Jurusan',
        'Institusi',
        'Dosen_Wali',
        'Mata_Kuliah',
        'Deskripsi',
        'Angkatan',
        'id_dosen',
    ];

    public function mahasiswa(): HasMany
    {
        return $this->hasMany(Mahasiswa::class, 'ID_Kelas', 'ID_Kelas');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'id_dosen', 'id_dosen');
    }

    public function dosenPengampu(): BelongsToMany
    {
        return $this->belongsToMany(Dosen::class, 'kelas_dosen', 'ID_Kelas', 'id_dosen')
            ->withPivot(['id', 'peran', 'mata_kuliah'])
            ->withTimestamps();
    }

    public function kelasDosen(): HasMany
    {
        return $this->hasMany(KelasDosen::class, 'ID_Kelas', 'ID_Kelas');
    }
}
