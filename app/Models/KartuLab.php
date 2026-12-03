<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KartuLab extends Model
{
    protected $primaryKey = 'item_id';
    public $incrementing = false;
    protected $fillable = ['item_id', 'no_kartu', 'laboratorium', 'masa_berlaku'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
