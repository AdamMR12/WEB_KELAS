<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Terminal extends Model
{
    protected $primaryKey = 'item_id';
    public $incrementing = false;
    protected $fillable = ['item_id', 'jumlah_soket'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
