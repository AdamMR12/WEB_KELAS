<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PiketSwapRequest extends Model
{
    protected $fillable = [
        'requester_user_id',
        'requester_piket_id',
        'target_piket_id',
        'note',
        'status',
        'reviewed_by_user_id',
        'review_note',
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_user_id');
    }

    public function requesterPiket(): BelongsTo
    {
        return $this->belongsTo(Piket::class, 'requester_piket_id');
    }

    public function targetPiket(): BelongsTo
    {
        return $this->belongsTo(Piket::class, 'target_piket_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_user_id');
    }
}