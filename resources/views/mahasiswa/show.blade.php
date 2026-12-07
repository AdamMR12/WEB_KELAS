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
        <a href="{{ route('mahasiswa.index') }}" class="min-h-[40px] inline-flex items-center space-x-2 text-xs font-bold text-[#0369A1] hover:text-[#1D4ED8] hover:underline transition-colors">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Daftar Mahasiswa</span>
        </a>
    </div>

    {{-- Academic ID Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- Header Banner Card --}}
        <div class="p-5 sm:p-8 bg-[#1D4ED8] text-white flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left gap-4 sm:gap-5 border-b border-[#1E40AF]">
            @if($mahasiswa->foto_url)
                <img src="{{ $mahasiswa->foto_url }}" alt="{{ $mahasiswa->Nama_Mahasiswa }}" width="80" height="80"
                     class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border-2 border-white/40 shrink-0">
            @else
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-[#1E3A8A] border-2 border-white/30 flex items-center justify-center text-2xl sm:text-3xl font-extrabold text-white shrink-0">
                    {{ strtoupper(substr($mahasiswa->Nama_Mahasiswa, 0, 1)) }}
                </div>
            @endif

            <div class="min-w-0">
                <p class="text-xs font-bold text-[#DBEAFE] mb-1">
                    {{ $mahasiswa->kelas?->Nama_Kelas ?? $mahasiswa->ID_Kelas }} &bull; {{ $mahasiswa->Gender ?? 'Laki-laki' }}
                </p>
                <h1 class="text-xl sm:text-2xl font-extrabold text-white leading-tight truncate">
                    {{ $mahasiswa->Nama_Mahasiswa }}
                </h1>
                <p class="text-xs text-[#DBEAFE] font-mono mt-1 tabular-nums">NIM: {{ $mahasiswa->NIM }}</p>
            </div>
        </div>

        {{-- Detail Data Grid --}}
        <div class="p-5 sm:p-8 space-y-5">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block mb-1">NIM Mahasiswa</span>
                    <span class="text-sm sm:text-base font-extrabold text-[#0F172A] font-mono tabular-nums">{{ $mahasiswa->NIM }}</span>
                </div>

                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block mb-1">Nama Lengkap</span>
                    <span class="text-sm sm:text-base font-extrabold text-[#0F172A]">{{ $mahasiswa->Nama_Mahasiswa }}</span>
                </div>

                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block mb-1">Kelas</span>
                    <span class="text-sm sm:text-base font-extrabold text-[#0F172A]">{{ $mahasiswa->kelas?->Nama_Kelas ?? $mahasiswa->ID_Kelas }}</span>
                </div>

                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block mb-1">Jenis Kelamin</span>
                    <span class="text-sm sm:text-base font-extrabold text-[#0F172A]">{{ $mahasiswa->Gender ?? 'Laki-laki' }}</span>
                </div>

                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block mb-1">Tanggal Lahir</span>
                    <span class="text-sm sm:text-base font-extrabold text-[#0F172A]">
                        {{ $mahasiswa->Tanggal_Lahir ? $mahasiswa->Tanggal_Lahir->translatedFormat('d F Y') : '-' }}
                    </span>
                </div>

                <div class="p-4 rounded-xl bg-[#DBEAFE]/60 border border-[#BFDBFE]">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#1E3A8A] block mb-1">Jabatan di Kelas</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $jabatanNama === 'Anggota' ? 'bg-white text-[#0F172A]' : 'bg-[#1D4ED8] text-white' }}">
                        {{ $jabatanNama }}
                    </span>
                </div>

                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block mb-1">Email Mahasiswa</span>
                    @if($emailMhs !== '-')
                        <a href="mailto:{{ $emailMhs }}" class="text-xs sm:text-sm font-bold text-[#1D4ED8] hover:underline flex items-center truncate">
                            <i class="fa-regular fa-envelope mr-1.5 text-[#0369A1] shrink-0" aria-hidden="true"></i>
                            <span class="truncate">{{ $emailMhs }}</span>
                        </a>
                    @else
                        <span class="text-xs sm:text-sm text-[#475569]">Belum diisi</span>
                    @endif
                </div>

                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block mb-1">WhatsApp / HP</span>
                    @if($waNumber)
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="text-xs sm:text-sm font-bold text-[#0369A1] hover:underline flex items-center">
                            <i class="fa-brands fa-whatsapp mr-1.5" aria-hidden="true"></i>
                            <span>{{ $noHpMhs }}</span>
                        </a>
                    @else
                        <span class="text-xs sm:text-sm text-[#475569]">Belum diisi</span>
                    @endif
                </div>
            </div>

            {{-- Alamat Domisili --}}
            <div class="p-4 sm:p-5 rounded-xl bg-[#F8FAFC] border border-slate-200">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block mb-1.5">
                    <i class="fa-solid fa-location-dot mr-1 text-[#0369A1]" aria-hidden="true"></i> Alamat Domisili
                </span>
                @if(!empty($mahasiswa->Alamat_Domisili))
                    <p class="text-xs sm:text-sm font-semibold text-[#0F172A] leading-relaxed">{{ $mahasiswa->Alamat_Domisili }}</p>
                @else
                    <p class="text-xs sm:text-sm text-[#475569]">Belum diisi</p>
                @endif
            </div>

            {{-- Curriculum Vitae (CV) --}}
            <div class="p-4 sm:p-5 rounded-xl bg-[#DBEAFE]/40 border border-[#BFDBFE] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-[#DBEAFE] text-[#1D4ED8] flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-file-lines" aria-hidden="true"></i>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#1E3A8A] block">Curriculum Vitae (CV)</span>
                        @if($mahasiswa->cv_url)
                            <span class="text-xs sm:text-sm font-bold text-[#0F172A]">Dokumen CV tersedia</span>
                        @else
                            <span class="text-xs sm:text-sm text-[#475569]">CV belum diunggah</span>
                        @endif
                    </div>
                </div>
                @if($mahasiswa->cv_url)
                    <a href="{{ $mahasiswa->cv_url }}" target="_blank" rel="noopener noreferrer"
                       class="min-h-[44px] px-4 py-2.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold transition-colors inline-flex items-center justify-center space-x-1.5 shrink-0">
                        <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i>
                        <span>Lihat / Unduh CV</span>
                    </a>
                @else
                    <span class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-[#475569] text-xs font-bold text-center">
                        Belum Tersedia
                    </span>
                @endif
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                <span class="text-xs text-[#475569]">
                    {{ $mahasiswa->kelas?->Program_Studi ?? 'D-III Sistem Informasi' }} &bull; Politeknik Negeri Subang
                </span>
                <a href="{{ route('mahasiswa.index') }}" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#0369A1] hover:bg-[#075985] text-white font-bold text-xs transition-colors">
                    Kembali ke Data Mahasiswa
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
