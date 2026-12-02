<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Proyektor extends Model
{
    protected $primaryKey = 'item_id';
    public $incrementing = false;
    protected $fillable = ['item_id', 'merek', 'no_seri'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
