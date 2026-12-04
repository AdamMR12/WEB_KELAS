<?php

namespace App\Models\Jadwal;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalAgenda extends Model
{
    protected $table = 'jadwal_agenda';

    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'id_non_akademik',
        'id_akademik',
        'tanggal',
        'tanggal_selesai',
        'tanggal_display',
        'jam_mulai',
        'jam_selesai',
        'waktu_label',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function agendaNonAkademik(): BelongsTo
    {
        return $this->belongsTo(AgendaNonAkademik::class, 'id_non_akademik', 'id_non_akademik');
    }

    public function agendaAkademik(): BelongsTo
    {
        return $this->belongsTo(AgendaAkademik::class, 'id_akademik', 'id_akademik');
    }

    public function getJudulAttribute(): string
    {
        return $this->agendaAkademik?->nama_agenda ?? $this->agendaNonAkademik?->nama_agenda ?? '-';
    }

    public function getKategoriAttribute(): string
    {
        return $this->id_akademik !== null ? 'AKADEMIK' : ($this->agendaNonAkademik?->kategori ?? 'ORGANISASI');
    }

    public function getJenisAttribute(): string
    {
        return $this->id_akademik !== null ? 'AKADEMIK' : 'NON_AKADEMIK';
    }

    public function getIsAkademikAttribute(): bool
    {
        return $this->jenis === 'AKADEMIK';
    }

    public function getStatusAttribute(): string
    {
        return $this->agendaAkademik?->status ?? $this->agendaNonAkademik?->status ?? 'Mendatang';
    }

    public function getDeskripsiAttribute(): ?string
    {
        return $this->agendaAkademik?->deskripsi ?? $this->agendaNonAkademik?->deskripsi;
    }

    public function getKoordinatorAttribute(): ?string
    {
        return $this->agendaAkademik?->sumber ?? $this->agendaNonAkademik?->koordinator;
    }

    public function getLokasiAttribute(): string
    {
        return $this->agendaAkademik?->ruanganLokasi?->nama_ruangan
            ?? $this->agendaNonAkademik?->tempat
            ?? 'Daring / Online';
    }

    public function getTanggalMulaiAttribute(): ?Carbon
    {
        return $this->tanggal;
    }

    public function getTanggalDisplayAttribute(?string $value): string
    {
        if (! empty($value)) {
            return $value;
        }
        if (! $this->tanggal) {
            return '-';
        }
        $mulai = Carbon::parse($this->tanggal)->locale('id');
        if ($this->tanggal_selesai) {
            $selesai = Carbon::parse($this->tanggal_selesai)->locale('id');

            return $mulai->translatedFormat('d').' - '.$selesai->translatedFormat('d M Y');
        }

        return $mulai->translatedFormat('l, d M Y');
    }

    public function getWaktuAttribute(): string
    {
        if (! empty($this->waktu_label)) {
            return $this->waktu_label;
        }
        $start = $this->jam_mulai ? substr((string) $this->jam_mulai, 0, 5) : '00:00';
        $end = $this->jam_selesai ? ' - '.substr((string) $this->jam_selesai, 0, 5) : '';

        return "{$start}{$end} WIB";
    }
}
