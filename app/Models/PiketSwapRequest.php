<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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
        'berlaku_mulai',
        'berlaku_sampai',
        'reviewed_by_user_id',
        'review_note',
    ];

    protected function casts(): array
    {
        return [
            'berlaku_mulai' => 'date',
            'berlaku_sampai' => 'date',
        ];
    }

    public function scopeActiveThisWeek(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query
            ->where('status', 'approved')
            ->whereDate('berlaku_mulai', '<=', $today)
            ->whereDate('berlaku_sampai', '>=', $today);
    }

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