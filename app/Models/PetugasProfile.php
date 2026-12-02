<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PetugasProfile extends Model
{
    protected $table = 'petugas_pikets';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $fillable = ['user_id', 'semester_aktif'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
