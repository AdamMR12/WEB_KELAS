@extends('layouts.app')

@section('title', 'Struktur Organisasi - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4">
        <div>
            <p class="text-xs font-bold text-[#0369A1]">
                Bagan Organisasi &bull; {{ $activeKelas ? $activeKelas->Nama_Kelas : 'Web Kelas' }}
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] mt-1 tracking-tight">
                Struktur Kepengurusan Kelas
            </h1>
            <p class="text-xs sm:text-sm text-[#475569] mt-0.5">
                Bagan kepemimpinan mahasiswa Program Studi {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi POLSUB' }}
            </p>
        </div>

        @if($isAdmin)
        <div>
            <button type="button" onclick="openModal('modal-atur-jabatan')"
                    class="w-full sm:w-auto min-h-[44px] px-4 py-2.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold shadow-xs transition-colors inline-flex items-center justify-center space-x-2">
                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                <span>Atur Jabatan Pengurus</span>
            </button>
        </div>
        @else
        <div class="text-xs text-[#475569] bg-white px-3.5 py-2.5 rounded-xl border border-slate-200 inline-flex items-center justify-center space-x-2">
            <i class="fa-solid fa-lock text-[#0369A1]" aria-hidden="true"></i>
            <span>Mode Mahasiswa (Hanya Lihat)</span>
        </div>
        @endif
    </div>

    {{-- Tab Switcher Kelas jika lebih dari 1 kelas --}}
    @if($daftarKelas->count() > 1)
    <div class="bg-white rounded-2xl border border-slate-200 p-3.5 flex flex-wrap items-center gap-2">
        <span class="text-xs font-bold text-[#475569] mr-1">Kelas:</span>
        @foreach($daftarKelas as $kls)
            <a href="{{ route('struktur-kelas.index', ['kelas' => $kls->ID_Kelas]) }}"
               @if($selectedKelasId === $kls->ID_Kelas) aria-current="page" @endif
               class="min-h-[40px] inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors {{ $selectedKelasId === $kls->ID_Kelas ? 'bg-[#1D4ED8] text-white' : 'bg-[#DBEAFE] text-[#1E3A8A] hover:bg-[#BFDBFE]' }}">
                {{ $kls->Nama_Kelas }} ({{ $kls->mahasiswa_count }})
            </a>
        @endforeach
    </div>
    @endif

    {{-- Alert Status Jabatan Kosong --}}
    @if(!$isComplete)
    <div role="status" class="p-4 rounded-2xl bg-[#FEF3C7] border border-[#FDE68A] text-[#0F172A] text-xs sm:text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-start sm:items-center space-x-3">
            <div class="w-8 h-8 rounded-xl bg-white text-[#B45309] flex items-center justify-center shrink-0">
                <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
            </div>
            <div>
                <span class="font-bold block leading-snug text-[#0F172A]">Beberapa posisi jabatan saat ini belum ditentukan.</span>
                <span class="text-[#92400E] text-xs leading-relaxed block sm:inline">Posisi yang kosong ditandai dengan kartu amber bergaris putus-putus.</span>
            </div>
        </div>
        @if($isAdmin)
        <button type="button" onclick="openModal('modal-atur-jabatan')"
                class="w-full sm:w-auto min-h-[44px] px-4 py-2 rounded-xl bg-[#B45309] hover:bg-[#92400E] text-white text-xs font-bold transition-colors shrink-0 text-center">
            Tetapkan Pengurus
        </button>
        @endif
    </div>
    @endif

    {{-- BAGAN ORGANISASI HIERARKIS VISUAL --}}
    <div class="flex flex-col items-center">

        {{-- LEVEL 1: WALI DOSEN --}}
        <div class="flex flex-col items-center mb-3 sm:mb-4 w-full max-w-md">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-2">
                Wali Dosen
            </span>
            <div class="bg-white rounded-2xl border-2 border-[#1D4ED8] p-5 sm:p-6 w-full text-center shadow-xs">
                <div class="w-14 h-14 rounded-2xl bg-[#1D4ED8] text-white flex items-center justify-center text-2xl mx-auto mb-2.5">
                    <i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase bg-[#DBEAFE] text-[#1E3A8A] border border-[#BFDBFE]">
                    Wali Dosen
                </span>
                <h2 class="text-base sm:text-lg font-extrabold text-[#0F172A] mt-2 leading-snug">
                    {{ $structure['Dosen Wali'] }}
                </h2>
                <p class="text-xs text-[#475569] mt-1">
                    {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi' }} &bull; {{ $activeKelas->Institusi ?? 'Politeknik Negeri Subang' }}
                </p>
            </div>
            <div class="w-0.5 h-8 bg-[#BFDBFE]" aria-hidden="true"></div>
        </div>

        {{-- LEVEL 2: KETUA & WAKIL KETUA --}}
        <div class="w-full max-w-4xl mb-3 sm:mb-4">
            <div class="text-center mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">Pimpinan Inti Kelas</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                {{-- Ketua Kelas --}}
                @php $ketua = $structure['Ketua']; @endphp
                <div class="bg-white rounded-2xl border {{ $ketua ? 'border-[#BFDBFE]' : 'border-2 border-dashed border-[#B45309]/60 bg-[#FEF3C7]/40' }} p-5 sm:p-6 text-center">
                    @if($ketua)
                        @php $emailKetua = $ketua->pengurus?->Email ?? $ketua->Email; @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] mb-3">
                            <i class="fa-solid fa-crown mr-1.5" aria-hidden="true"></i> Ketua Kelas
                        </span>
                        <a href="{{ route('mahasiswa.show', $ketua->NIM) }}" class="block group">
                            @if($ketua->foto_url)
                                <img src="{{ $ketua->foto_url }}" alt="{{ $ketua->Nama_Mahasiswa }}" width="80" height="80"
                                     class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border-2 border-[#BFDBFE] mx-auto mb-2.5">
                            @else
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-[#1D4ED8] text-white flex items-center justify-center text-xl font-extrabold mx-auto mb-2.5">
                                    {{ strtoupper(substr($ketua->Nama_Mahasiswa, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="text-base sm:text-lg font-extrabold text-[#0F172A] group-hover:text-[#1D4ED8] transition-colors leading-snug">{{ $ketua->Nama_Mahasiswa }}</h3>
                        </a>
                        <p class="text-xs text-[#475569] font-mono mt-0.5 tabular-nums">NIM: {{ $ketua->NIM }}</p>
                        @if($emailKetua)
                            <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-[#0369A1] font-semibold truncate">
                                <i class="fa-regular fa-envelope mr-1" aria-hidden="true"></i> {{ $emailKetua }}
                            </div>
                        @endif
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] mb-2">
                            <i class="fa-solid fa-crown mr-1.5" aria-hidden="true"></i> Ketua Kelas
                        </span>
                        <div class="py-4 sm:py-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#FEF3C7] text-[#B45309] flex items-center justify-center text-lg mx-auto mb-2">
                                <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                            </div>
                            <h3 class="text-xs sm:text-sm font-bold text-[#0F172A]">Belum ditentukan</h3>
                            <p class="text-xs text-[#92400E] mt-0.5">Dapat ditetapkan oleh admin</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('ketua')"
                                        class="mt-3 min-h-[40px] px-4 py-2 rounded-xl bg-[#B45309] hover:bg-[#92400E] text-white text-xs font-bold transition-colors">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Wakil Ketua Kelas --}}
                @php $wakil = $structure['Wakil Ketua']; @endphp
                <div class="bg-white rounded-2xl border {{ $wakil ? 'border-[#BFDBFE]' : 'border-2 border-dashed border-[#B45309]/60 bg-[#FEF3C7]/40' }} p-5 sm:p-6 text-center">
                    @if($wakil)
                        @php $emailWakil = $wakil->pengurus?->Email ?? $wakil->Email; @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase bg-[#DBEAFE] text-[#1E3A8A] border border-[#BFDBFE] mb-3">
                            <i class="fa-solid fa-star mr-1.5" aria-hidden="true"></i> Wakil Ketua
                        </span>
                        <a href="{{ route('mahasiswa.show', $wakil->NIM) }}" class="block group">
                            @if($wakil->foto_url)
                                <img src="{{ $wakil->foto_url }}" alt="{{ $wakil->Nama_Mahasiswa }}" width="80" height="80"
                                     class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border-2 border-[#BFDBFE] mx-auto mb-2.5">
                            @else
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-[#0369A1] text-white flex items-center justify-center text-xl font-extrabold mx-auto mb-2.5">
                                    {{ strtoupper(substr($wakil->Nama_Mahasiswa, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="text-base sm:text-lg font-extrabold text-[#0F172A] group-hover:text-[#1D4ED8] transition-colors leading-snug">{{ $wakil->Nama_Mahasiswa }}</h3>
                        </a>
                        <p class="text-xs text-[#475569] font-mono mt-0.5 tabular-nums">NIM: {{ $wakil->NIM }}</p>
                        @if($emailWakil)
                            <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-[#0369A1] font-semibold truncate">
                                <i class="fa-regular fa-envelope mr-1" aria-hidden="true"></i> {{ $emailWakil }}
                            </div>
                        @endif
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] mb-2">
                            <i class="fa-solid fa-star mr-1.5" aria-hidden="true"></i> Wakil Ketua
                        </span>
                        <div class="py-4 sm:py-6">
                            <div class="w-12 h-12 rounded-2xl bg-[#FEF3C7] text-[#B45309] flex items-center justify-center text-lg mx-auto mb-2">
                                <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                            </div>
                            <h3 class="text-xs sm:text-sm font-bold text-[#0F172A]">Belum ditentukan</h3>
                            <p class="text-xs text-[#92400E] mt-0.5">Dapat ditetapkan oleh admin</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('wakil')"
                                        class="mt-3 min-h-[40px] px-4 py-2 rounded-xl bg-[#B45309] hover:bg-[#92400E] text-white text-xs font-bold transition-colors">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="w-0.5 h-8 bg-[#BFDBFE] mx-auto mt-4 sm:mt-6" aria-hidden="true"></div>
        </div>

        {{-- LEVEL 3: SEKRETARIS & BENDAHARA --}}
        <div class="w-full max-w-4xl mb-4 sm:mb-6">
            <div class="text-center mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">Administrasi dan Keuangan</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                {{-- Sekretaris --}}
                @php $sekretaris = $structure['Sekretaris']; @endphp
                <div class="bg-white rounded-2xl border {{ $sekretaris ? 'border-[#BFDBFE]' : 'border-2 border-dashed border-[#B45309]/60 bg-[#FEF3C7]/40' }} p-5 sm:p-6 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase {{ $sekretaris ? 'bg-[#DBEAFE] text-[#1E3A8A] border border-[#BFDBFE]' : 'bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A]' }} mb-3">
                        <i class="fa-solid fa-pen-fancy mr-1.5" aria-hidden="true"></i> Sekretaris
                    </span>
                    @if($sekretaris)
                        <a href="{{ route('mahasiswa.show', $sekretaris->NIM) }}" class="block group">
                            @if($sekretaris->foto_url)
                                <img src="{{ $sekretaris->foto_url }}" alt="{{ $sekretaris->Nama_Mahasiswa }}" width="64" height="64"
                                     class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-cover border-2 border-[#BFDBFE] mx-auto mb-2">
                            @else
                                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-[#0369A1] text-white flex items-center justify-center text-lg font-extrabold mx-auto mb-2">
                                    {{ strtoupper(substr($sekretaris->Nama_Mahasiswa, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="text-sm sm:text-base font-extrabold text-[#0F172A] group-hover:text-[#1D4ED8] transition-colors leading-snug">{{ $sekretaris->Nama_Mahasiswa }}</h3>
                        </a>
                        <p class="text-xs text-[#475569] font-mono tabular-nums">NIM: {{ $sekretaris->NIM }}</p>
                    @else
                        <div class="py-4 sm:py-5">
                            <h3 class="text-xs sm:text-sm font-bold text-[#0F172A]">Belum ditentukan</h3>
                            <p class="text-xs text-[#92400E] mt-0.5">Posisi sekretaris kelas masih kosong</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('sekretaris')"
                                        class="mt-3 min-h-[40px] px-4 py-2 rounded-xl bg-[#B45309] hover:bg-[#92400E] text-white text-xs font-bold transition-colors">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Bendahara --}}
                @php $bendahara = $structure['Bendahara']; @endphp
                <div class="bg-white rounded-2xl border {{ $bendahara ? 'border-[#BFDBFE]' : 'border-2 border-dashed border-[#B45309]/60 bg-[#FEF3C7]/40' }} p-5 sm:p-6 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase {{ $bendahara ? 'bg-[#DBEAFE] text-[#1E3A8A] border border-[#BFDBFE]' : 'bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A]' }} mb-3">
                        <i class="fa-solid fa-wallet mr-1.5" aria-hidden="true"></i> Bendahara
                    </span>
                    @if($bendahara)
                        <a href="{{ route('mahasiswa.show', $bendahara->NIM) }}" class="block group">
                            @if($bendahara->foto_url)
                                <img src="{{ $bendahara->foto_url }}" alt="{{ $bendahara->Nama_Mahasiswa }}" width="64" height="64"
                                     class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-cover border-2 border-[#BFDBFE] mx-auto mb-2">
                            @else
                                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-[#0369A1] text-white flex items-center justify-center text-lg font-extrabold mx-auto mb-2">
                                    {{ strtoupper(substr($bendahara->Nama_Mahasiswa, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="text-sm sm:text-base font-extrabold text-[#0F172A] group-hover:text-[#1D4ED8] transition-colors leading-snug">{{ $bendahara->Nama_Mahasiswa }}</h3>
                        </a>
                        <p class="text-xs text-[#475569] font-mono tabular-nums">NIM: {{ $bendahara->NIM }}</p>
                    @else
                        <div class="py-4 sm:py-5">
                            <h3 class="text-xs sm:text-sm font-bold text-[#0F172A]">Belum ditentukan</h3>
                            <p class="text-xs text-[#92400E] mt-0.5">Posisi bendahara kelas masih kosong</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('bendahara')"
                                        class="mt-3 min-h-[40px] px-4 py-2 rounded-xl bg-[#B45309] hover:bg-[#92400E] text-white text-xs font-bold transition-colors">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="w-0.5 h-8 bg-[#BFDBFE] mx-auto mt-4 sm:mt-6" aria-hidden="true"></div>
        </div>

        {{-- LEVEL 3B: PENGURUS LAINNYA --}}
        @if($structure['Lainnya']->isNotEmpty())
        <div class="w-full max-w-4xl mb-4 sm:mb-6">
            <div class="text-center mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">Bidang dan Seksi Lainnya</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4">
                @foreach($structure['Lainnya'] as $lain)
                    <a href="{{ route('mahasiswa.show', $lain->NIM) }}"
                       class="surface-card bg-white rounded-2xl border border-[#BFDBFE] hover:border-[#1D4ED8] p-4 flex items-center space-x-3">
                        @if($lain->foto_url)
                            <img src="{{ $lain->foto_url }}" alt="{{ $lain->Nama_Mahasiswa }}" width="48" height="48"
                                 class="w-12 h-12 rounded-2xl object-cover border border-[#BFDBFE] shrink-0">
                        @else
                            <div class="w-12 h-12 rounded-2xl bg-[#DBEAFE] text-[#1E3A8A] flex items-center justify-center font-bold text-sm shrink-0 border border-[#BFDBFE]">
                                {{ strtoupper(substr($lain->Nama_Mahasiswa, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <span class="inline-block px-2 py-0.5 rounded-full text-[11px] font-bold uppercase bg-[#DBEAFE] text-[#1E3A8A] mb-1">
                                {{ $lain->pengurus?->jabatan?->Nama_Jabatan ?? 'Pengurus' }}
                            </span>
                            <h3 class="text-xs sm:text-sm font-extrabold text-[#0F172A] truncate">{{ $lain->Nama_Mahasiswa }}</h3>
                            <p class="text-[11px] text-[#475569] font-mono">{{ $lain->NIM }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="w-0.5 h-8 bg-[#BFDBFE] mx-auto mt-4 sm:mt-6" aria-hidden="true"></div>
        </div>
        @endif

        {{-- LEVEL 4: ANGGOTA KELAS --}}
        <div class="w-full max-w-4xl">
            <div class="text-center mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">Seluruh Anggota Mahasiswa</span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-7">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @forelse($structure['Anggota'] as $ang)
                    <a href="{{ route('mahasiswa.show', $ang->NIM) }}"
                       class="surface-card p-3 sm:p-3.5 rounded-xl bg-[#F8FAFC] hover:bg-[#DBEAFE]/50 border border-slate-200 hover:border-[#1D4ED8]/50 flex items-center space-x-3">
                        @if($ang->foto_url)
                            <img src="{{ $ang->foto_url }}" alt="{{ $ang->Nama_Mahasiswa }}" width="36" height="36"
                                 class="w-9 h-9 rounded-xl object-cover border border-[#BFDBFE] shrink-0">
                        @else
                            <div class="w-9 h-9 rounded-xl bg-[#DBEAFE] text-[#1E3A8A] flex items-center justify-center font-bold text-xs shrink-0 border border-[#BFDBFE]">
                                {{ strtoupper(substr($ang->Nama_Mahasiswa, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0 flex-grow">
                            <span class="font-bold text-[#0F172A] text-xs block truncate leading-snug">{{ $ang->Nama_Mahasiswa }}</span>
                            <span class="text-[11px] text-[#475569] font-mono block">{{ $ang->NIM }}</span>
                        </div>
                    </a>
                    @empty
                    <div class="col-span-1 sm:col-span-2 md:col-span-3 text-center text-xs text-[#475569] py-6">
                        <i class="fa-solid fa-users text-2xl block mb-2 text-[#0369A1]" aria-hidden="true"></i>
                        Belum ada mahasiswa yang tercatat sebagai anggota biasa.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

</div>

@if($isAdmin)
{{-- MODAL ATUR JABATAN PENGURUS --}}
<div id="modal-atur-jabatan" role="dialog" aria-modal="true" aria-labelledby="modal-atur-jabatan-title" aria-hidden="true"
     class="fixed inset-0 z-50 bg-[#0F172A]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-5 sm:p-7 shadow-xl relative max-h-[90vh] overflow-y-auto border border-slate-200">
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4 sm:mb-5">
            <div>
                <h3 id="modal-atur-jabatan-title" class="text-base sm:text-lg font-extrabold text-[#0F172A]">Atur Jabatan Pengurus</h3>
                <p class="text-xs text-[#475569]">Tetapkan atau ubah jabatan organisasi kelas</p>
            </div>
            <button type="button" onclick="closeModal('modal-atur-jabatan')" aria-label="Tutup dialog"
                    class="min-w-[44px] min-h-[44px] rounded-xl text-[#475569] hover:text-[#0F172A] hover:bg-slate-100 text-xl flex items-center justify-center transition-colors">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <form action="{{ route('struktur-kelas.pengurus.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="modal-select-mahasiswa" class="block text-xs font-bold text-[#0F172A] mb-1">Pilih Mahasiswa</label>
                <select name="NIM" id="modal-select-mahasiswa" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-medium text-[#0F172A] bg-white">
                    <option value="" disabled selected>-- Pilih Mahasiswa --</option>
                    @forelse($kandidatMahasiswa as $std)
                        <option value="{{ $std->NIM }}">
                            {{ $std->NIM }} - {{ $std->Nama_Mahasiswa }} (Saat ini: {{ $std->pengurus?->jabatan?->Nama_Jabatan ?? 'Anggota' }})
                        </option>
                    @empty
                        <option value="" disabled>-- Belum ada mahasiswa terdaftar --</option>
                    @endforelse
                </select>
                @if($kandidatMahasiswa->isEmpty())
                <p class="text-xs text-[#92400E] mt-1">
                    <i class="fa-solid fa-triangle-exclamation mr-1" aria-hidden="true"></i> Data mahasiswa masih kosong. Tambahkan data di menu <strong>Mahasiswa</strong> terlebih dahulu.
                </p>
                @endif
            </div>

            <div>
                <label for="modal-select-jabatan" class="block text-xs font-bold text-[#0F172A] mb-1">Pilih Jabatan Baru</label>
                <select name="ID_Jabatan" id="modal-select-jabatan" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-medium text-[#0F172A] bg-white">
                    <option value="" disabled selected>-- Pilih Jabatan --</option>
                    @foreach($daftarJabatan as $jab)
                        <option value="{{ $jab->ID_Jabatan }}" data-role="{{ strtolower($jab->Nama_Jabatan) }}">
                            {{ $jab->Nama_Jabatan }}
                        </option>
                    @endforeach
                    <option value="anggota" data-role="anggota">Anggota (Kembalikan ke Anggota)</option>
                </select>
                <p class="text-xs text-[#475569] mt-1.5 leading-relaxed">
                    Jabatan tunggal (Ketua, Wakil Ketua, Sekretaris, Bendahara) hanya dapat diisi oleh 1 mahasiswa per kelas.
                </p>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row justify-end gap-2">
                <button type="button" onclick="closeModal('modal-atur-jabatan')" class="min-h-[44px] px-4 py-2.5 rounded-xl text-xs font-bold text-[#475569] bg-[#F8FAFC] hover:bg-slate-200 border border-slate-200 transition-colors">Batal</button>
                <button type="submit" class="min-h-[44px] px-5 py-2.5 rounded-xl text-xs font-bold bg-[#1D4ED8] hover:bg-[#1E40AF] text-white transition-colors">Simpan Jabatan</button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
    function openAturPosisi(keyword) {
        const selectJabatan = document.getElementById('modal-select-jabatan');
        if (selectJabatan) {
            for (const opt of selectJabatan.options) {
                const role = (opt.dataset.role || '').toLowerCase();
                if (keyword === 'ketua' && role.includes('ketua') && !role.includes('wakil')) {
                    selectJabatan.value = opt.value;
                    break;
                } else if (keyword !== 'ketua' && role.includes(keyword)) {
                    selectJabatan.value = opt.value;
                    break;
                }
            }
        }
        openModal('modal-atur-jabatan');
    }
</script>
@endsection
