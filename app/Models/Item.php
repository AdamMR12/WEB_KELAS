<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Item extends Model
{
    protected $fillable = ['kode_item', 'nama_item', 'jenis_item', 'status_item'];

    public function proyektor(): HasOne
    {
        return $this->hasOne(Proyektor::class);
    }

    public function terminal(): HasOne
    {
        return $this->hasOne(Terminal::class);
    }

    public function kabel(): HasOne
    {
        return $this->hasOne(Kabel::class);
    }

    public function kartuLab(): HasOne
    {
        return $this->hasOne(KartuLab::class);
    }

    public function pikets(): HasMany
    {
        return $this->hasMany(Piket::class);
    }
}
