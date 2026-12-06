<?php

namespace App\Models\Jadwal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgendaAkademik extends Model
{
    protected $table = 'agenda_akademik';

    protected $primaryKey = 'id_akademik';

    protected $fillable = [
        'nama_agenda',
        'deskripsi',
        'status',
        'sumber',
        'id_ruangan',
    ];

    public function jadwalAgenda(): HasMany
    {
        return $this->hasMany(JadwalAgenda::class, 'id_akademik', 'id_akademik');
    }

    public function ruanganLokasi(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class, 'id_ruangan', 'id_ruangan');
    }
}
