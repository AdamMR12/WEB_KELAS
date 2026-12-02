<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalHapusPapanTulis extends Model
{
    protected $table = 'jadwal_hapus_papan_tulis';
    protected $fillable = ['user_id', 'tanggal', 'hari', 'status_hapus'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
