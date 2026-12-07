<?php

namespace App\Models;

use App\Models\Jadwal\Dosen;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KelasDosen extends Model
{
    protected $table = 'kelas_dosen';

    protected $fillable = [
        'ID_Kelas',
        'id_dosen',
        'peran',
        'mata_kuliah',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'ID_Kelas', 'ID_Kelas');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'id_dosen', 'id_dosen');
    }
}
