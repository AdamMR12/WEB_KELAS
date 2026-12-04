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
<div class="max-w-3xl mx-auto py-4 sm:py-6">

    {{-- Tombol Kembali --}}
    <div class="mb-5">
        <a href="{{ route('mahasiswa.index') }}" class="inline-flex items-center space-x-2 text-xs font-black text-slate-500 hover:text-[#1D4ED8] transition">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Mahasiswa</span>
        </a>
    </div>

    {{-- Academic ID Card --}}
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden glow-card">

        {{-- Header Banner Card (Tema Biru Web Kelas) --}}
        <div class="p-5 sm:p-8 bg-gradient-to-r from-[#0F172A] via-[#1E3A8A] to-[#1D4ED8] text-white flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left gap-4 sm:gap-5 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

            @if($mahasiswa->foto_url)
                <img src="{{ $mahasiswa->foto_url }}" alt="{{ $mahasiswa->Nama_Mahasiswa }}"
                     class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border-2 border-white/30 shadow-lg flex-shrink-0">
            @else
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white/15 border-2 border-white/25 backdrop-blur-md flex items-center justify-center text-2xl sm:text-3xl font-black text-white flex-shrink-0 shadow-lg">
                    {{ strtoupper(substr($mahasiswa->Nama_Mahasiswa, 0, 1)) }}
                </div>
            @endif

            <div class="min-w-0">
                <span class="inline-block px-3 py-0.5 rounded-full text-xs font-black bg-white/15 text-[#DBEAFE] border border-white/20 mb-1.5">
                    {{ $mahasiswa->kelas?->Nama_Kelas ?? $mahasiswa->ID_Kelas }} • {{ $mahasiswa->Gender ?? 'Laki-laki' }}
                </span>
                <h1 class="text-xl sm:text-2xl font-black text-white leading-tight truncate">
                    {{ $mahasiswa->Nama_Mahasiswa }}
                </h1>
                <p class="text-xs text-[#BFDBFE] font-mono mt-0.5">NIM: {{ $mahasiswa->NIM }}</p>
            </div>
        </div>

        {{-- Detail Data Grid --}}
        <div class="p-4 sm:p-8 space-y-4 sm:space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div class="p-3.5 sm:p-4 rounded-xl sm:rounded-2xl bg-[#F8FAFC] border border-slate-100">
                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1">NIM Mahasiswa:</span>
                    <span class="text-sm sm:text-base font-black text-[#0F172A] font-mono">{{ $mahasiswa->NIM }}</span>
                </div>

                <div class="p-3.5 sm:p-4 rounded-xl sm:rounded-2xl bg-[#F8FAFC] border border-slate-100">
                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1">Nama Lengkap:</span>
                    <span class="text-sm sm:text-base font-black text-[#0F172A]">{{ $mahasiswa->Nama_Mahasiswa }}</span>
                </div>

                <div class="p-3.5 sm:p-4 rounded-xl sm:rounded-2xl bg-[#F8FAFC] border border-slate-100">
                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1">Kelas:</span>
                    <span class="text-sm sm:text-base font-black text-[#0F172A]">{{ $mahasiswa->kelas?->Nama_Kelas ?? $mahasiswa->ID_Kelas }}</span>
                </div>

                <div class="p-3.5 sm:p-4 rounded-xl sm:rounded-2xl bg-[#EFF6FF] border border-[#BFDBFE]">
                    <span class="text-[10px] font-black uppercase tracking-wider text-[#1D4ED8] block mb-1">Jabatan di Kelas:</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-[#DBEAFE] text-[#1E3A8A]">
                        {{ $jabatanNama }}
                    </span>
                </div>

                <div class="p-3.5 sm:p-4 rounded-xl sm:rounded-2xl bg-[#F8FAFC] border border-slate-100">
                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1">Email Mahasiswa:</span>
                    @if($emailMhs !== '-')
                        <a href="mailto:{{ $emailMhs }}" class="text-xs sm:text-sm font-bold text-[#1D4ED8] hover:underline flex items-center truncate">
                            <i class="fa-regular fa-envelope mr-1.5 text-slate-400 flex-shrink-0"></i>
                            <span class="truncate">{{ $emailMhs }}</span>
                        </a>
                    @else
                        <span class="text-xs sm:text-sm text-slate-400">-</span>
                    @endif
                </div>

                <div class="p-3.5 sm:p-4 rounded-xl sm:rounded-2xl bg-[#F8FAFC] border border-slate-100">
                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1">WhatsApp / HP:</span>
                    @if($waNumber)
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" class="text-xs sm:text-sm font-bold text-emerald-600 hover:underline flex items-center">
                            <i class="fa-brands fa-whatsapp mr-1.5"></i>
                            {{ $noHpMhs }}
                        </a>
                    @else
                        <span class="text-xs sm:text-sm text-slate-400">-</span>
                    @endif
                </div>
            </div>

            <div class="pt-4 sm:pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                <span class="text-[11px] sm:text-xs text-slate-400">
                    {{ $mahasiswa->kelas?->Program_Studi ?? 'D-III Sistem Informasi' }} • Politeknik Negeri Subang
                </span>
                <a href="{{ route('mahasiswa.index') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#0F172A] hover:bg-slate-800 text-white font-black text-xs shadow-md transition text-center">
                    &larr; Tampilkan Kembali Data
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
