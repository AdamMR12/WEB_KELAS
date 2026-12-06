<?php

namespace App\Models\Jadwal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    protected $table = 'ruangan';

    protected $primaryKey = 'id_ruangan';

    protected $fillable = [
        'nama_ruangan',
    ];

    public function jadwalMk(): HasMany
    {
        return $this->hasMany(JadwalMk::class, 'id_ruangan', 'id_ruangan');
    }

    public function agendaAkademik(): HasMany
    {
        return $this->hasMany(AgendaAkademik::class, 'id_ruangan', 'id_ruangan');
    }
}
