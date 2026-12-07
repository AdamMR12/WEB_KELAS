<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $primaryKey = 'NIM';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'NIM',
        'Nama_Mahasiswa',
        'Gender',
        'Email',
        'No_HP',
        'Tanggal_Lahir',
        'Foto',
        'CV',
        'Alamat_Domisili',
        'ID_Kelas',
        'user_id',
    ];

    protected $casts = [
        'Tanggal_Lahir' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'ID_Kelas', 'ID_Kelas');
    }

    public function pengurus(): HasOne
    {
        return $this->hasOne(Pengurus::class, 'NIM', 'NIM');
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (empty($this->Foto)) {
            return null;
        }

        if (str_starts_with($this->Foto, 'http://') || str_starts_with($this->Foto, 'https://')) {
            return $this->Foto;
        }

        return Storage::disk('public')->url($this->Foto);
    }

    public function getCvUrlAttribute(): ?string
    {
        if (empty($this->CV)) {
            return null;
        }

        if (str_starts_with($this->CV, 'http://') || str_starts_with($this->CV, 'https://')) {
            return $this->CV;
        }

        return Storage::disk('public')->url($this->CV);
    }
}
