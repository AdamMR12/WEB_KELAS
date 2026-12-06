<?php

namespace App\Models\Jadwal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgendaNonAkademik extends Model
{
    protected $table = 'agenda_non_akademik';

    protected $primaryKey = 'id_non_akademik';

    protected $fillable = [
        'nama_agenda',
        'deskripsi',
        'kategori',
        'status',
        'koordinator',
        'tempat',
    ];

    public function jadwalAgenda(): HasMany
    {
        return $this->hasMany(JadwalAgenda::class, 'id_non_akademik', 'id_non_akademik');
    }
}
