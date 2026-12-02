<?php

namespace App\Models\Jadwal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgendaStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
    ];
}
