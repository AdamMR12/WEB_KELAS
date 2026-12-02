<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Piket extends Model
{
    protected $fillable = ['nama', 'nomor_absen', 'hari', 'tugas', 'waktu_pengambilan', 'waktu_pengembalian', 'user_id', 'item_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function pengambilans(): HasMany
    {
        return $this->hasMany(Pengambilan::class);
    }

    public function latestPengambilan(): HasOne
    {
        return $this->hasOne(Pengambilan::class)->latestOfMany();
    }
}