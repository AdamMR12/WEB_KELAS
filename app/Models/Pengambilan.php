<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengambilan extends Model
{
    protected $fillable = ['piket_id', 'user_id', 'waktu_ambil', 'waktu_kembali', 'status_pengambilan', 'foto_pengambilan'];

    protected function casts(): array
    {
        return [
            'waktu_ambil' => 'datetime',
            'waktu_kembali' => 'datetime',
        ];
    }

    public function piket(): BelongsTo
    {
        return $this->belongsTo(Piket::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
