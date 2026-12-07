@extends('layouts.app')

@section('title', 'Detail Mahasiswa - ' . $mahasiswa->Nama_Mahasiswa)

@section('content')
@php
    $jabatanNama = $mahasiswa->pengurus?->jabatan?->Nama_Jabatan ?? 'Anggota';
    $emailMhs    = $mahasiswa->pengurus?->Email ?? $mahasiswa->Email ?? '-';
    $noHpMhs     = $mahasiswa->pengurus?->No_WhatsApp ?? $mahasiswa->No_HP ?? '-';
    $waNumber    = $noHpMhs !== '-' ? preg_replace('/[^0-9]/', '', $noHpMhs) : null;
    if ($waNumber && str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
@endphp
<div class="max-w-3xl mx-auto py-4 sm:py-6 space-y-5">

    {{-- Tombol Kembali --}}
    <div>
        <a href="{{ route('mahasiswa.index') }}" class="min-h-[40px] inline-flex items-center space-x-2 text-xs font-semibold text-[#0F4C81] hover:underline transition-colors">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Daftar Mahasiswa</span>
        </a>
    </div>

    {{-- Academic ID Dossier --}}
    <div class="bg-white rounded-lg border border-[#DCD7CE] overflow-hidden">

        {{-- Header Banner Card --}}
        <div class="p-5 sm:p-8 bg-[#1E3A5F] text-white flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left gap-4 sm:gap-5 border-b border-[#162D4A]">
            @if($mahasiswa->foto_url)
                <img src="{{ $mahasiswa->foto_url }}" alt="{{ $mahasiswa->Nama_Mahasiswa }}" width="80" height="80"
                     class="w-16 h-16 sm:w-20 sm:h-20 rounded-md object-cover border-2 border-white/40 shrink-0">
            @else
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-md bg-[#162D4A] border border-white/25 flex items-center justify-center font-serif text-2xl sm:text-3xl font-bold text-white shrink-0">
                    {{ strtoupper(substr($mahasiswa->Nama_Mahasiswa, 0, 1)) }}
                </div>
            @endif

            <div class="min-w-0">
                <p class="text-xs font-semibold text-[#E2E8F0] mb-1">
                    {{ $mahasiswa->kelas?->Nama_Kelas ?? $mahasiswa->ID_Kelas }} &bull; {{ $mahasiswa->Gender ?? 'Laki-laki' }}
                </p>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white leading-tight truncate">
                    {{ $mahasiswa->Nama_Mahasiswa }}
                </h1>
                <p class="text-xs text-[#E2E8F0] font-mono mt-1.5 tabular-nums">NIM: {{ $mahasiswa->NIM }}</p>
            </div>
        </div>

        {{-- Detail Data Ledger --}}
        <div class="p-5 sm:p-8 space-y-5">

            <div class="border border-[#DCD7CE] rounded-md grid grid-cols-1 sm:grid-cols-2 divide-y divide-[#E6E2D9] sm:divide-x">
                <div class="p-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block mb-1">NIM Mahasiswa</span>
                    <span class="text-sm sm:text-base font-bold text-[#18181B] font-mono tabular-nums">{{ $mahasiswa->NIM }}</span>
                </div>

                <div class="p-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block mb-1">Nama Lengkap</span>
                    <span class="text-sm sm:text-base font-bold text-[#18181B]">{{ $mahasiswa->Nama_Mahasiswa }}</span>
                </div>

                <div class="p-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block mb-1">Kelas</span>
                    <span class="text-sm sm:text-base font-bold text-[#18181B]">{{ $mahasiswa->kelas?->Nama_Kelas ?? $mahasiswa->ID_Kelas }}</span>
                </div>

                <div class="p-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block mb-1">Jenis Kelamin</span>
                    <span class="text-sm sm:text-base font-bold text-[#18181B]">{{ $mahasiswa->Gender ?? 'Laki-laki' }}</span>
                </div>

                <div class="p-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block mb-1">Tanggal Lahir</span>
                    <span class="text-sm sm:text-base font-bold text-[#18181B]">
                        {{ $mahasiswa->Tanggal_Lahir ? $mahasiswa->Tanggal_Lahir->translatedFormat('d F Y') : '-' }}
                    </span>
                </div>

                <div class="p-4 bg-[#FAF8F4]">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block mb-1">Jabatan di Kelas</span>
                    <span class="inline-flex items-center px-3 py-0.5 rounded-full text-xs font-bold {{ $jabatanNama === 'Anggota' ? 'bg-white border border-[#DCD7CE] text-[#18181B]' : 'bg-[#1E3A5F] text-white' }}">
                        {{ $jabatanNama }}
                    </span>
                </div>

                <div class="p-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block mb-1">Email Mahasiswa</span>
                    @if($emailMhs !== '-')
                        <a href="mailto:{{ $emailMhs }}" class="text-xs sm:text-sm font-semibold text-[#0F4C81] hover:underline flex items-center truncate">
                            <i class="fa-regular fa-envelope mr-1.5 text-[#52525B] shrink-0" aria-hidden="true"></i>
                            <span class="truncate">{{ $emailMhs }}</span>
                        </a>
                    @else
                        <span class="text-xs sm:text-sm text-[#52525B]">Belum diisi</span>
                    @endif
                </div>

                <div class="p-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block mb-1">WhatsApp / HP</span>
                    @if($waNumber)
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="text-xs sm:text-sm font-semibold text-[#0F4C81] hover:underline flex items-center">
                            <i class="fa-brands fa-whatsapp mr-1.5" aria-hidden="true"></i>
                            <span>{{ $noHpMhs }}</span>
                        </a>
                    @else
                        <span class="text-xs sm:text-sm text-[#52525B]">Belum diisi</span>
                    @endif
                </div>
            </div>

            {{-- Alamat Domisili --}}
            <div class="p-4 sm:p-5 rounded-md bg-[#FAF8F4] border border-[#DCD7CE]">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block mb-1.5">
                    Alamat Domisili
                </span>
                @if(!empty($mahasiswa->Alamat_Domisili))
                    <p class="text-xs sm:text-sm font-medium text-[#18181B] leading-relaxed">{{ $mahasiswa->Alamat_Domisili }}</p>
                @else
                    <p class="text-xs sm:text-sm text-[#52525B]">Belum diisi</p>
                @endif
            </div>

            {{-- Curriculum Vitae (CV) --}}
            <div class="p-4 sm:p-5 rounded-md bg-[#FAF8F4] border border-[#DCD7CE] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block">Curriculum Vitae (CV)</span>
                    @if($mahasiswa->cv_url)
                        <span class="text-xs sm:text-sm font-bold text-[#18181B]">Dokumen CV tersedia</span>
                    @else
                        <span class="text-xs sm:text-sm text-[#52525B]">CV belum diunggah</span>
                    @endif
                </div>
                @if($mahasiswa->cv_url)
                    <a href="{{ $mahasiswa->cv_url }}" target="_blank" rel="noopener noreferrer"
                       class="min-h-[44px] px-4 py-2.5 rounded-md bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs font-semibold transition-colors inline-flex items-center justify-center space-x-1.5 shrink-0">
                        <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i>
                        <span>Lihat / Unduh CV</span>
                    </a>
                @else
                    <span class="px-3 py-1.5 rounded-md bg-white border border-[#DCD7CE] text-[#52525B] text-xs font-semibold text-center">
                        Belum Tersedia
                    </span>
                @endif
            </div>

            <div class="pt-4 border-t border-[#E6E2D9] flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                <span class="text-xs text-[#52525B]">
                    {{ $mahasiswa->kelas?->Program_Studi ?? 'D-III Sistem Informasi' }} &bull; Politeknik Negeri Subang
                </span>
                <a href="{{ route('mahasiswa.index') }}" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-md bg-[#0F4C81] hover:bg-[#0B3961] text-white font-semibold text-xs transition-colors">
                    Kembali ke Data Mahasiswa
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
