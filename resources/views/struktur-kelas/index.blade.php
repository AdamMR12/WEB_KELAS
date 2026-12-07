@extends('layouts.app')

@section('title', 'Struktur Organisasi - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4 border-b border-slate-200 pb-5">
        <div>
            <p class="text-xs font-bold text-[#0369A1]">
                Bagan Organisasi &bull; {{ $activeKelas ? $activeKelas->Nama_Kelas : 'Web Kelas' }}
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] mt-1 tracking-tight">
                Struktur Kepengurusan Kelas
            </h1>
            <p class="text-xs sm:text-sm text-[#475569] mt-0.5">
                Bagan kepemimpinan dan anggota mahasiswa Program Studi {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi POLSUB' }}
            </p>
        </div>

        @if($isAdmin)
        <div>
            <button type="button" onclick="openModal('modal-atur-jabatan')"
                    class="w-full sm:w-auto min-h-[42px] px-4 py-2 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold shadow-xs transition-colors inline-flex items-center justify-center space-x-2">
                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                <span>Atur Jabatan Pengurus</span>
            </button>
        </div>
        @else
        <div class="text-xs text-[#475569] bg-white px-3.5 py-2 rounded-xl border border-slate-200 inline-flex items-center justify-center space-x-2">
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
               class="min-h-[38px] inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors {{ $selectedKelasId === $kls->ID_Kelas ? 'bg-[#1D4ED8] text-white' : 'bg-[#DBEAFE] text-[#1E3A8A] hover:bg-[#BFDBFE]' }}">
                {{ $kls->Nama_Kelas }} ({{ $kls->mahasiswa_count }})
            </a>
        @endforeach
    </div>
    @endif

    {{-- Alert Status Jabatan Kosong --}}
    @if(!$isComplete)
    <div role="status" class="p-4 rounded-2xl bg-[#FEF3C7] border border-[#FDE68A] border-l-4 border-l-[#B45309] text-[#0F172A] text-xs sm:text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <span class="font-bold block leading-snug text-[#0F172A]">Beberapa posisi pengurus inti saat ini belum ditentukan.</span>
            <span class="text-[#92400E] text-xs leading-relaxed block sm:inline">Posisi yang masih kosong ditandai dengan garis batas putus-putus pada bagan di bawah.</span>
        </div>
        @if($isAdmin)
        <button type="button" onclick="openModal('modal-atur-jabatan')"
                class="w-full sm:w-auto min-h-[40px] px-4 py-2 rounded-xl bg-[#B45309] hover:bg-[#92400E] text-white text-xs font-bold transition-colors shrink-0 text-center">
            Tetapkan Pengurus
        </button>
        @endif
    </div>
    @endif

    {{-- BAGAN ORGANISASI HIERARKIS --}}
    <div class="flex flex-col items-center">

        {{-- LEVEL 1: WALI DOSEN --}}
        <div class="flex flex-col items-center mb-3 sm:mb-4 w-full max-w-md">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-2">
                Pembina Akademik
            </span>
            <div class="bg-white rounded-2xl border border-slate-200 border-t-4 border-t-[#1D4ED8] p-5 sm:p-6 w-full text-center shadow-xs">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#1D4ED8]">
                    Wali Dosen
                </span>
                <h2 class="text-lg sm:text-xl font-extrabold text-[#0F172A] mt-1 leading-snug">
                    {{ $structure['Dosen Wali'] }}
                </h2>
                <p class="text-xs text-[#475569] mt-1">
                    {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi' }} &bull; {{ $activeKelas->Institusi ?? 'Politeknik Negeri Subang' }}
                </p>
            </div>
            <div class="w-0.5 h-7 bg-[#BFDBFE]" aria-hidden="true"></div>
        </div>

        {{-- LEVEL 2: KETUA & WAKIL KETUA --}}
        <div class="w-full max-w-4xl mb-3 sm:mb-4">
            <div class="text-center mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">Pimpinan Inti Kelas</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                {{-- Ketua Kelas --}}
                @php $ketua = $structure['Ketua']; @endphp
                <div class="rounded-2xl p-5 sm:p-6 text-center {{ $ketua ? 'bg-white border border-slate-200 border-t-4 border-t-[#B45309]' : 'bg-slate-50 border-2 border-dashed border-slate-300' }}">
                    <span class="text-[11px] font-bold uppercase tracking-wider {{ $ketua ? 'text-[#B45309]' : 'text-[#475569]' }} block mb-3">
                        Ketua Kelas
                    </span>
                    @if($ketua)
                        @php
                            $emailKetua = $ketua->pengurus?->Email ?? $ketua->Email;
                            $waKetua    = $ketua->pengurus?->No_WhatsApp ?? $ketua->No_HP;
                        @endphp
                        <a href="{{ route('mahasiswa.show', $ketua->NIM) }}" class="block group">
                            @if($ketua->foto_url)
                                <img src="{{ $ketua->foto_url }}" alt="{{ $ketua->Nama_Mahasiswa }}" width="80" height="80"
                                     class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover border border-[#BFDBFE] mx-auto mb-2.5">
                            @else
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl bg-[#1D4ED8] text-white flex items-center justify-center text-xl font-extrabold mx-auto mb-2.5">
                                    {{ strtoupper(substr($ketua->Nama_Mahasiswa, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="text-base sm:text-lg font-extrabold text-[#0F172A] group-hover:text-[#1D4ED8] transition-colors leading-snug">{{ $ketua->Nama_Mahasiswa }}</h3>
                        </a>
                        <p class="text-xs text-[#475569] font-mono mt-0.5 tabular-nums">NIM: {{ $ketua->NIM }}</p>
                        @if($emailKetua || $waKetua)
                            <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-[#475569] space-y-0.5">
                                @if($emailKetua)
                                    <p class="text-[#0369A1] font-semibold truncate">{{ $emailKetua }}</p>
                                @endif
                                @if($waKetua)
                                    <p class="font-mono text-[11px]">WA: {{ $waKetua }}</p>
                                @endif
                            </div>
                        @endif
                    @else
                        <div class="py-4 sm:py-5">
                            <h3 class="text-sm font-bold text-[#0F172A]">Belum ditentukan</h3>
                            <p class="text-xs text-[#475569] mt-1">Posisi ketua kelas masih kosong</p>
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
                <div class="rounded-2xl p-5 sm:p-6 text-center {{ $wakil ? 'bg-white border border-slate-200 border-t-4 border-t-[#1D4ED8]' : 'bg-slate-50 border-2 border-dashed border-slate-300' }}">
                    <span class="text-[11px] font-bold uppercase tracking-wider {{ $wakil ? 'text-[#1D4ED8]' : 'text-[#475569]' }} block mb-3">
                        Wakil Ketua
                    </span>
                    @if($wakil)
                        @php
                            $emailWakil = $wakil->pengurus?->Email ?? $wakil->Email;
                            $waWakil    = $wakil->pengurus?->No_WhatsApp ?? $wakil->No_HP;
                        @endphp
                        <a href="{{ route('mahasiswa.show', $wakil->NIM) }}" class="block group">
                            @if($wakil->foto_url)
                                <img src="{{ $wakil->foto_url }}" alt="{{ $wakil->Nama_Mahasiswa }}" width="80" height="80"
                                     class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover border border-[#BFDBFE] mx-auto mb-2.5">
                            @else
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl bg-[#0369A1] text-white flex items-center justify-center text-xl font-extrabold mx-auto mb-2.5">
                                    {{ strtoupper(substr($wakil->Nama_Mahasiswa, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="text-base sm:text-lg font-extrabold text-[#0F172A] group-hover:text-[#1D4ED8] transition-colors leading-snug">{{ $wakil->Nama_Mahasiswa }}</h3>
                        </a>
                        <p class="text-xs text-[#475569] font-mono mt-0.5 tabular-nums">NIM: {{ $wakil->NIM }}</p>
                        @if($emailWakil || $waWakil)
                            <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-[#475569] space-y-0.5">
                                @if($emailWakil)
                                    <p class="text-[#0369A1] font-semibold truncate">{{ $emailWakil }}</p>
                                @endif
                                @if($waWakil)
                                    <p class="font-mono text-[11px]">WA: {{ $waWakil }}</p>
                                @endif
                            </div>
                        @endif
                    @else
                        <div class="py-4 sm:py-5">
                            <h3 class="text-sm font-bold text-[#0F172A]">Belum ditentukan</h3>
                            <p class="text-xs text-[#475569] mt-1">Posisi wakil ketua masih kosong</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('wakil')"
                                        class="mt-3 min-h-[40px] px-4 py-2 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold transition-colors">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="w-0.5 h-7 bg-[#BFDBFE] mx-auto mt-4 sm:mt-6" aria-hidden="true"></div>
        </div>

        {{-- LEVEL 3: SEKRETARIS & BENDAHARA --}}
        <div class="w-full max-w-4xl mb-4 sm:mb-6">
            <div class="text-center mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">Administrasi dan Keuangan</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                {{-- Sekretaris --}}
                @php $sekretaris = $structure['Sekretaris']; @endphp
                <div class="rounded-2xl p-5 sm:p-6 text-center {{ $sekretaris ? 'bg-white border border-slate-200 border-t-4 border-t-[#0369A1]' : 'bg-slate-50 border-2 border-dashed border-slate-300' }}">
                    <span class="text-[11px] font-bold uppercase tracking-wider {{ $sekretaris ? 'text-[#0369A1]' : 'text-[#475569]' }} block mb-3">
                        Sekretaris
                    </span>
                    @if($sekretaris)
                        @php $emailSek = $sekretaris->pengurus?->Email ?? $sekretaris->Email; @endphp
                        <a href="{{ route('mahasiswa.show', $sekretaris->NIM) }}" class="block group">
                            @if($sekretaris->foto_url)
                                <img src="{{ $sekretaris->foto_url }}" alt="{{ $sekretaris->Nama_Mahasiswa }}" width="64" height="64"
                                     class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl object-cover border border-[#BFDBFE] mx-auto mb-2.5">
                            @else
                                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl bg-[#0369A1] text-white flex items-center justify-center text-lg font-extrabold mx-auto mb-2.5">
                                    {{ strtoupper(substr($sekretaris->Nama_Mahasiswa, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="text-sm sm:text-base font-extrabold text-[#0F172A] group-hover:text-[#1D4ED8] transition-colors leading-snug">{{ $sekretaris->Nama_Mahasiswa }}</h3>
                        </a>
                        <p class="text-xs text-[#475569] font-mono tabular-nums mt-0.5">NIM: {{ $sekretaris->NIM }}</p>
                        @if($emailSek)
                            <p class="text-xs text-[#0369A1] font-semibold mt-2 pt-2 border-t border-slate-100 truncate">{{ $emailSek }}</p>
                        @endif
                    @else
                        <div class="py-4 sm:py-5">
                            <h3 class="text-sm font-bold text-[#0F172A]">Belum ditentukan</h3>
                            <p class="text-xs text-[#475569] mt-1">Posisi sekretaris kelas masih kosong</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('sekretaris')"
                                        class="mt-3 min-h-[40px] px-4 py-2 rounded-xl bg-[#0369A1] hover:bg-[#075985] text-white text-xs font-bold transition-colors">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Bendahara --}}
                @php $bendahara = $structure['Bendahara']; @endphp
                <div class="rounded-2xl p-5 sm:p-6 text-center {{ $bendahara ? 'bg-white border border-slate-200 border-t-4 border-t-[#0369A1]' : 'bg-slate-50 border-2 border-dashed border-slate-300' }}">
                    <span class="text-[11px] font-bold uppercase tracking-wider {{ $bendahara ? 'text-[#0369A1]' : 'text-[#475569]' }} block mb-3">
                        Bendahara
                    </span>
                    @if($bendahara)
                        @php $emailBen = $bendahara->pengurus?->Email ?? $bendahara->Email; @endphp
                        <a href="{{ route('mahasiswa.show', $bendahara->NIM) }}" class="block group">
                            @if($bendahara->foto_url)
                                <img src="{{ $bendahara->foto_url }}" alt="{{ $bendahara->Nama_Mahasiswa }}" width="64" height="64"
                                     class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl object-cover border border-[#BFDBFE] mx-auto mb-2.5">
                            @else
                                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl bg-[#0369A1] text-white flex items-center justify-center text-lg font-extrabold mx-auto mb-2.5">
                                    {{ strtoupper(substr($bendahara->Nama_Mahasiswa, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="text-sm sm:text-base font-extrabold text-[#0F172A] group-hover:text-[#1D4ED8] transition-colors leading-snug">{{ $bendahara->Nama_Mahasiswa }}</h3>
                        </a>
                        <p class="text-xs text-[#475569] font-mono tabular-nums mt-0.5">NIM: {{ $bendahara->NIM }}</p>
                        @if($emailBen)
                            <p class="text-xs text-[#0369A1] font-semibold mt-2 pt-2 border-t border-slate-100 truncate">{{ $emailBen }}</p>
                        @endif
                    @else
                        <div class="py-4 sm:py-5">
                            <h3 class="text-sm font-bold text-[#0F172A]">Belum ditentukan</h3>
                            <p class="text-xs text-[#475569] mt-1">Posisi bendahara kelas masih kosong</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('bendahara')"
                                        class="mt-3 min-h-[40px] px-4 py-2 rounded-xl bg-[#0369A1] hover:bg-[#075985] text-white text-xs font-bold transition-colors">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="w-0.5 h-7 bg-[#BFDBFE] mx-auto mt-4 sm:mt-6" aria-hidden="true"></div>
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
                       class="bg-white rounded-2xl border border-slate-200 hover:border-[#1D4ED8] p-4 flex items-center space-x-3 transition-colors">
                        @if($lain->foto_url)
                            <img src="{{ $lain->foto_url }}" alt="{{ $lain->Nama_Mahasiswa }}" width="48" height="48"
                                 class="w-12 h-12 rounded-xl object-cover border border-[#BFDBFE] shrink-0">
                        @else
                            <div class="w-12 h-12 rounded-xl bg-[#DBEAFE] text-[#1E3A8A] flex items-center justify-center font-bold text-sm shrink-0 border border-[#BFDBFE]">
                                {{ strtoupper(substr($lain->Nama_Mahasiswa, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#0369A1] block">
                                {{ $lain->pengurus?->jabatan?->Nama_Jabatan ?? 'Pengurus' }}
                            </span>
                            <h3 class="text-xs sm:text-sm font-extrabold text-[#0F172A] truncate">{{ $lain->Nama_Mahasiswa }}</h3>
                            <p class="text-[11px] text-[#475569] font-mono">{{ $lain->NIM }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="w-0.5 h-7 bg-[#BFDBFE] mx-auto mt-4 sm:mt-6" aria-hidden="true"></div>
        </div>
        @endif

        {{-- LEVEL 4: ANGGOTA KELAS --}}
        <div class="w-full max-w-4xl">
            <div class="text-center mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">Seluruh Anggota Mahasiswa</span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @forelse($structure['Anggota'] as $ang)
                    <a href="{{ route('mahasiswa.show', $ang->NIM) }}"
                       class="p-3 rounded-xl bg-[#F8FAFC] hover:bg-[#DBEAFE]/40 border border-slate-200 hover:border-[#1D4ED8]/50 flex items-center space-x-3 transition-colors">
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
                    class="min-w-[40px] min-h-[40px] rounded-xl text-[#475569] hover:text-[#0F172A] hover:bg-slate-100 text-xl flex items-center justify-center transition-colors">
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
                <button type="button" onclick="closeModal('modal-atur-jabatan')" class="min-h-[42px] px-4 py-2 rounded-xl text-xs font-bold text-[#475569] bg-[#F8FAFC] hover:bg-slate-200 border border-slate-200 transition-colors">Batal</button>
                <button type="submit" class="min-h-[42px] px-5 py-2 rounded-xl text-xs font-bold bg-[#1D4ED8] hover:bg-[#1E40AF] text-white transition-colors">Simpan Jabatan</button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
    (function () {
        let activeModal = null;
        window.openModal = function (id) {
            const el = document.getElementById(id);
            if (!el) return;
            activeModal = el;
            el.classList.remove('hidden');
            el.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
        };
        window.closeModal = function (id) {
            const el = id ? document.getElementById(id) : activeModal;
            if (!el) return;
            el.classList.add('hidden');
            el.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
            if (activeModal === el) activeModal = null;
        };
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && activeModal && !activeModal.classList.contains('hidden')) {
                window.closeModal(activeModal.id);
            }
        });
        document.addEventListener('click', function (e) {
            if (activeModal && e.target === activeModal) {
                window.closeModal(activeModal.id);
            }
        });
    })();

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
