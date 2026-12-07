@extends('layouts.app')

@section('title', 'Struktur Organisasi - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4 border-b border-[#DCD7CE] pb-5">
        <div>
            <p class="text-xs font-semibold text-[#0F4C81]">
                Bagan Organisasi &bull; {{ $activeKelas ? $activeKelas->Nama_Kelas : 'Web Kelas' }}
            </p>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#18181B] mt-1 tracking-tight">
                Struktur Kepengurusan Kelas
            </h1>
            <p class="text-xs sm:text-sm text-[#52525B] mt-1">
                Bagan kepemimpinan mahasiswa Program Studi {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi POLSUB' }}
            </p>
        </div>

        @if($isAdmin)
        <div>
            <button type="button" onclick="openModal('modal-atur-jabatan')"
                    class="w-full sm:w-auto min-h-[44px] px-4 py-2.5 rounded-md bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs font-semibold transition-colors inline-flex items-center justify-center space-x-2">
                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                <span>Atur Jabatan Pengurus</span>
            </button>
        </div>
        @else
        <div class="text-xs text-[#52525B] bg-white px-3.5 py-2.5 rounded-md border border-[#DCD7CE] inline-flex items-center justify-center space-x-2">
            <i class="fa-solid fa-lock text-[#0F4C81]" aria-hidden="true"></i>
            <span>Mode Mahasiswa (Hanya Lihat)</span>
        </div>
        @endif
    </div>

    {{-- Tab Switcher Kelas jika lebih dari 1 kelas --}}
    @if($daftarKelas->count() > 1)
    <div class="bg-white rounded-lg border border-[#DCD7CE] p-3.5 flex flex-wrap items-center gap-2">
        <span class="text-xs font-bold text-[#52525B] mr-1">Kelas:</span>
        @foreach($daftarKelas as $kls)
            <a href="{{ route('struktur-kelas.index', ['kelas' => $kls->ID_Kelas]) }}"
               @if($selectedKelasId === $kls->ID_Kelas) aria-current="page" @endif
               class="min-h-[40px] inline-flex items-center px-3.5 py-1.5 rounded-md text-xs font-semibold transition-colors {{ $selectedKelasId === $kls->ID_Kelas ? 'bg-[#1E3A5F] text-white' : 'bg-[#EDEAE2] text-[#1E3A5F] hover:bg-[#DCD7CE]' }}">
                {{ $kls->Nama_Kelas }} ({{ $kls->mahasiswa_count }})
            </a>
        @endforeach
    </div>
    @endif

    {{-- Alert Status Jabatan Kosong --}}
    @if(!$isComplete)
    <div role="status" class="p-4 rounded-lg bg-[#FFF7ED] border border-[#FED7AA] border-l-4 border-l-[#9A3412] text-[#18181B] text-xs sm:text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <span class="font-bold block leading-snug text-[#18181B]">Beberapa posisi jabatan saat ini belum ditentukan.</span>
            <span class="text-[#9A3412] text-xs leading-relaxed block sm:inline">Posisi yang masih kosong ditandai dengan garis batas putus-putus pada bagan di bawah.</span>
        </div>
        @if($isAdmin)
        <button type="button" onclick="openModal('modal-atur-jabatan')"
                class="w-full sm:w-auto min-h-[44px] px-4 py-2 rounded-md bg-[#9A3412] hover:bg-[#7C2D12] text-white text-xs font-semibold transition-colors shrink-0 text-center">
            Tetapkan Pengurus
        </button>
        @endif
    </div>
    @endif

    {{-- BAGAN ORGANISASI HIERARKIS --}}
    <div class="flex flex-col items-center">

        {{-- LEVEL 1: WALI DOSEN --}}
        <div class="flex flex-col items-center mb-3 sm:mb-4 w-full max-w-md">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] mb-2">
                Pembina Akademik
            </span>
            <div class="bg-white rounded-lg border border-[#DCD7CE] border-t-4 border-t-[#1E3A5F] p-5 sm:p-6 w-full text-center">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#0F4C81]">
                    Wali Dosen
                </span>
                <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#18181B] mt-1 leading-snug">
                    {{ $structure['Dosen Wali'] }}
                </h2>
                <p class="text-xs text-[#52525B] mt-1">
                    {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi' }} &bull; {{ $activeKelas->Institusi ?? 'Politeknik Negeri Subang' }}
                </p>
            </div>
            <div class="w-px h-8 bg-[#C7C0B5]" aria-hidden="true"></div>
        </div>

        {{-- LEVEL 2: KETUA & WAKIL KETUA --}}
        <div class="w-full max-w-4xl mb-3 sm:mb-4">
            <div class="text-center mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B]">Pimpinan Inti Kelas</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                {{-- Ketua Kelas --}}
                @php $ketua = $structure['Ketua']; @endphp
                <div class="rounded-lg p-5 sm:p-6 text-center {{ $ketua ? 'bg-white border border-[#DCD7CE] border-t-4 border-t-[#9A3412]' : 'bg-[#FAF8F4] border border-dashed border-[#C7C0B5]' }}">
                    <span class="text-[11px] font-bold uppercase tracking-wider {{ $ketua ? 'text-[#9A3412]' : 'text-[#52525B]' }} block mb-3">
                        Ketua Kelas
                    </span>
                    @if($ketua)
                        @php $emailKetua = $ketua->pengurus?->Email ?? $ketua->Email; @endphp
                        <a href="{{ route('mahasiswa.show', $ketua->NIM) }}" class="block group">
                            @if($ketua->foto_url)
                                <img src="{{ $ketua->foto_url }}" alt="{{ $ketua->Nama_Mahasiswa }}" width="80" height="80"
                                     class="w-16 h-16 sm:w-20 sm:h-20 rounded-md object-cover border border-[#DCD7CE] mx-auto mb-3">
                            @else
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-md bg-[#1E3A5F] text-white flex items-center justify-center font-serif text-xl font-bold mx-auto mb-3">
                                    {{ strtoupper(substr($ketua->Nama_Mahasiswa, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="font-serif text-lg sm:text-xl font-bold text-[#18181B] group-hover:text-[#0F4C81] transition-colors leading-snug">{{ $ketua->Nama_Mahasiswa }}</h3>
                        </a>
                        <p class="text-xs text-[#52525B] font-mono mt-1 tabular-nums">NIM: {{ $ketua->NIM }}</p>
                        @if($emailKetua)
                            <div class="mt-3 pt-3 border-t border-[#E6E2D9] text-xs text-[#0F4C81] font-semibold truncate">
                                {{ $emailKetua }}
                            </div>
                        @endif
                    @else
                        <div class="py-4 sm:py-6">
                            <h3 class="font-serif text-base font-bold text-[#18181B]">Belum ditentukan</h3>
                            <p class="text-xs text-[#52525B] mt-1">Posisi ketua kelas masih kosong</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('ketua')"
                                        class="mt-3 min-h-[40px] px-4 py-2 rounded-md bg-[#9A3412] hover:bg-[#7C2D12] text-white text-xs font-semibold transition-colors">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Wakil Ketua Kelas --}}
                @php $wakil = $structure['Wakil Ketua']; @endphp
                <div class="rounded-lg p-5 sm:p-6 text-center {{ $wakil ? 'bg-white border border-[#DCD7CE] border-t-4 border-t-[#1E3A5F]' : 'bg-[#FAF8F4] border border-dashed border-[#C7C0B5]' }}">
                    <span class="text-[11px] font-bold uppercase tracking-wider {{ $wakil ? 'text-[#0F4C81]' : 'text-[#52525B]' }} block mb-3">
                        Wakil Ketua
                    </span>
                    @if($wakil)
                        @php $emailWakil = $wakil->pengurus?->Email ?? $wakil->Email; @endphp
                        <a href="{{ route('mahasiswa.show', $wakil->NIM) }}" class="block group">
                            @if($wakil->foto_url)
                                <img src="{{ $wakil->foto_url }}" alt="{{ $wakil->Nama_Mahasiswa }}" width="80" height="80"
                                     class="w-16 h-16 sm:w-20 sm:h-20 rounded-md object-cover border border-[#DCD7CE] mx-auto mb-3">
                            @else
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-md bg-[#0F4C81] text-white flex items-center justify-center font-serif text-xl font-bold mx-auto mb-3">
                                    {{ strtoupper(substr($wakil->Nama_Mahasiswa, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="font-serif text-lg sm:text-xl font-bold text-[#18181B] group-hover:text-[#0F4C81] transition-colors leading-snug">{{ $wakil->Nama_Mahasiswa }}</h3>
                        </a>
                        <p class="text-xs text-[#52525B] font-mono mt-1 tabular-nums">NIM: {{ $wakil->NIM }}</p>
                        @if($emailWakil)
                            <div class="mt-3 pt-3 border-t border-[#E6E2D9] text-xs text-[#0F4C81] font-semibold truncate">
                                {{ $emailWakil }}
                            </div>
                        @endif
                    @else
                        <div class="py-4 sm:py-6">
                            <h3 class="font-serif text-base font-bold text-[#18181B]">Belum ditentukan</h3>
                            <p class="text-xs text-[#52525B] mt-1">Posisi wakil ketua masih kosong</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('wakil')"
                                        class="mt-3 min-h-[40px] px-4 py-2 rounded-md bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs font-semibold transition-colors">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="w-px h-8 bg-[#C7C0B5] mx-auto mt-4 sm:mt-6" aria-hidden="true"></div>
        </div>

        {{-- LEVEL 3: SEKRETARIS & BENDAHARA --}}
        <div class="w-full max-w-4xl mb-4 sm:mb-6">
            <div class="text-center mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B]">Administrasi dan Keuangan</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                {{-- Sekretaris --}}
                @php $sekretaris = $structure['Sekretaris']; @endphp
                <div class="rounded-lg p-5 sm:p-6 text-center {{ $sekretaris ? 'bg-white border border-[#DCD7CE]' : 'bg-[#FAF8F4] border border-dashed border-[#C7C0B5]' }}">
                    <span class="text-[11px] font-bold uppercase tracking-wider {{ $sekretaris ? 'text-[#0F4C81]' : 'text-[#52525B]' }} block mb-3">
                        Sekretaris
                    </span>
                    @if($sekretaris)
                        <a href="{{ route('mahasiswa.show', $sekretaris->NIM) }}" class="block group">
                            @if($sekretaris->foto_url)
                                <img src="{{ $sekretaris->foto_url }}" alt="{{ $sekretaris->Nama_Mahasiswa }}" width="64" height="64"
                                     class="w-14 h-14 sm:w-16 sm:h-16 rounded-md object-cover border border-[#DCD7CE] mx-auto mb-2.5">
                            @else
                                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-md bg-[#1E3A5F] text-white flex items-center justify-center font-serif text-lg font-bold mx-auto mb-2.5">
                                    {{ strtoupper(substr($sekretaris->Nama_Mahasiswa, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="font-serif text-base sm:text-lg font-bold text-[#18181B] group-hover:text-[#0F4C81] transition-colors leading-snug">{{ $sekretaris->Nama_Mahasiswa }}</h3>
                        </a>
                        <p class="text-xs text-[#52525B] font-mono tabular-nums mt-0.5">NIM: {{ $sekretaris->NIM }}</p>
                    @else
                        <div class="py-4 sm:py-5">
                            <h3 class="font-serif text-base font-bold text-[#18181B]">Belum ditentukan</h3>
                            <p class="text-xs text-[#52525B] mt-1">Posisi sekretaris kelas masih kosong</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('sekretaris')"
                                        class="mt-3 min-h-[40px] px-4 py-2 rounded-md bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs font-semibold transition-colors">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Bendahara --}}
                @php $bendahara = $structure['Bendahara']; @endphp
                <div class="rounded-lg p-5 sm:p-6 text-center {{ $bendahara ? 'bg-white border border-[#DCD7CE]' : 'bg-[#FAF8F4] border border-dashed border-[#C7C0B5]' }}">
                    <span class="text-[11px] font-bold uppercase tracking-wider {{ $bendahara ? 'text-[#0F4C81]' : 'text-[#52525B]' }} block mb-3">
                        Bendahara
                    </span>
                    @if($bendahara)
                        <a href="{{ route('mahasiswa.show', $bendahara->NIM) }}" class="block group">
                            @if($bendahara->foto_url)
                                <img src="{{ $bendahara->foto_url }}" alt="{{ $bendahara->Nama_Mahasiswa }}" width="64" height="64"
                                     class="w-14 h-14 sm:w-16 sm:h-16 rounded-md object-cover border border-[#DCD7CE] mx-auto mb-2.5">
                            @else
                                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-md bg-[#0F4C81] text-white flex items-center justify-center font-serif text-lg font-bold mx-auto mb-2.5">
                                    {{ strtoupper(substr($bendahara->Nama_Mahasiswa, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="font-serif text-base sm:text-lg font-bold text-[#18181B] group-hover:text-[#0F4C81] transition-colors leading-snug">{{ $bendahara->Nama_Mahasiswa }}</h3>
                        </a>
                        <p class="text-xs text-[#52525B] font-mono tabular-nums mt-0.5">NIM: {{ $bendahara->NIM }}</p>
                    @else
                        <div class="py-4 sm:py-5">
                            <h3 class="font-serif text-base font-bold text-[#18181B]">Belum ditentukan</h3>
                            <p class="text-xs text-[#52525B] mt-1">Posisi bendahara kelas masih kosong</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('bendahara')"
                                        class="mt-3 min-h-[40px] px-4 py-2 rounded-md bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs font-semibold transition-colors">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="w-px h-8 bg-[#C7C0B5] mx-auto mt-4 sm:mt-6" aria-hidden="true"></div>
        </div>

        {{-- LEVEL 3B: PENGURUS LAINNYA --}}
        @if($structure['Lainnya']->isNotEmpty())
        <div class="w-full max-w-4xl mb-4 sm:mb-6">
            <div class="text-center mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B]">Bidang dan Seksi Lainnya</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4">
                @foreach($structure['Lainnya'] as $lain)
                    <a href="{{ route('mahasiswa.show', $lain->NIM) }}"
                       class="surface-card bg-white rounded-lg border border-[#DCD7CE] hover:border-[#1E3A5F] p-4 flex items-center space-x-3">
                        @if($lain->foto_url)
                            <img src="{{ $lain->foto_url }}" alt="{{ $lain->Nama_Mahasiswa }}" width="48" height="48"
                                 class="w-12 h-12 rounded-md object-cover border border-[#DCD7CE] shrink-0">
                        @else
                            <div class="w-12 h-12 rounded-md bg-[#1E3A5F] text-white flex items-center justify-center font-bold text-sm shrink-0">
                                {{ strtoupper(substr($lain->Nama_Mahasiswa, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#0F4C81] block">
                                {{ $lain->pengurus?->jabatan?->Nama_Jabatan ?? 'Pengurus' }}
                            </span>
                            <h3 class="text-xs sm:text-sm font-bold text-[#18181B] truncate">{{ $lain->Nama_Mahasiswa }}</h3>
                            <p class="text-[11px] text-[#52525B] font-mono">{{ $lain->NIM }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="w-px h-8 bg-[#C7C0B5] mx-auto mt-4 sm:mt-6" aria-hidden="true"></div>
        </div>
        @endif

        {{-- LEVEL 4: ANGGOTA KELAS --}}
        <div class="w-full max-w-4xl">
            <div class="text-center mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B]">Seluruh Anggota Mahasiswa</span>
            </div>

            <div class="bg-white rounded-lg border border-[#DCD7CE] p-4 sm:p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @forelse($structure['Anggota'] as $ang)
                    <a href="{{ route('mahasiswa.show', $ang->NIM) }}"
                       class="surface-card p-3 rounded-md bg-[#FAF8F4] hover:bg-[#EDEAE2]/60 border border-[#E6E2D9] hover:border-[#1E3A5F] flex items-center space-x-3">
                        @if($ang->foto_url)
                            <img src="{{ $ang->foto_url }}" alt="{{ $ang->Nama_Mahasiswa }}" width="36" height="36"
                                 class="w-9 h-9 rounded-md object-cover border border-[#DCD7CE] shrink-0">
                        @else
                            <div class="w-9 h-9 rounded-md bg-[#1E3A5F] text-white flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(substr($ang->Nama_Mahasiswa, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0 flex-grow">
                            <span class="font-bold text-[#18181B] text-xs block truncate leading-snug">{{ $ang->Nama_Mahasiswa }}</span>
                            <span class="text-[11px] text-[#52525B] font-mono block">{{ $ang->NIM }}</span>
                        </div>
                    </a>
                    @empty
                    <div class="col-span-1 sm:col-span-2 md:col-span-3 text-center text-xs text-[#52525B] py-6">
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
     class="fixed inset-0 z-50 bg-[#18181B]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-lg max-w-md w-full p-5 sm:p-7 shadow-xl relative max-h-[90vh] overflow-y-auto border border-[#DCD7CE]">
        <div class="flex items-center justify-between pb-3.5 border-b border-[#E6E2D9] mb-4 sm:mb-5">
            <div>
                <h3 id="modal-atur-jabatan-title" class="font-serif text-xl font-bold text-[#18181B]">Atur Jabatan Pengurus</h3>
                <p class="text-xs text-[#52525B]">Tetapkan atau ubah jabatan organisasi kelas</p>
            </div>
            <button type="button" onclick="closeModal('modal-atur-jabatan')" aria-label="Tutup dialog"
                    class="min-w-[44px] min-h-[44px] rounded-md text-[#52525B] hover:text-[#18181B] hover:bg-[#EDEAE2] text-xl flex items-center justify-center transition-colors">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <form action="{{ route('struktur-kelas.pengurus.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="modal-select-mahasiswa" class="block text-xs font-bold text-[#18181B] mb-1">Pilih Mahasiswa</label>
                <select name="NIM" id="modal-select-mahasiswa" required
                        class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-xs sm:text-sm font-medium text-[#18181B] bg-white">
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
                <p class="text-xs text-[#9A3412] mt-1">
                    <i class="fa-solid fa-triangle-exclamation mr-1" aria-hidden="true"></i> Data mahasiswa masih kosong. Tambahkan data di menu <strong>Mahasiswa</strong> terlebih dahulu.
                </p>
                @endif
            </div>

            <div>
                <label for="modal-select-jabatan" class="block text-xs font-bold text-[#18181B] mb-1">Pilih Jabatan Baru</label>
                <select name="ID_Jabatan" id="modal-select-jabatan" required
                        class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-xs sm:text-sm font-medium text-[#18181B] bg-white">
                    <option value="" disabled selected>-- Pilih Jabatan --</option>
                    @foreach($daftarJabatan as $jab)
                        <option value="{{ $jab->ID_Jabatan }}" data-role="{{ strtolower($jab->Nama_Jabatan) }}">
                            {{ $jab->Nama_Jabatan }}
                        </option>
                    @endforeach
                    <option value="anggota" data-role="anggota">Anggota (Kembalikan ke Anggota)</option>
                </select>
                <p class="text-xs text-[#52525B] mt-1.5 leading-relaxed">
                    Jabatan tunggal (Ketua, Wakil Ketua, Sekretaris, Bendahara) hanya dapat diisi oleh 1 mahasiswa per kelas.
                </p>
            </div>

            <div class="pt-3 border-t border-[#E6E2D9] flex flex-col sm:flex-row justify-end gap-2">
                <button type="button" onclick="closeModal('modal-atur-jabatan')" class="min-h-[44px] px-4 py-2.5 rounded-md text-xs font-semibold text-[#52525B] bg-[#FAF8F4] hover:bg-[#EDEAE2] border border-[#DCD7CE] transition-colors">Batal</button>
                <button type="submit" class="min-h-[44px] px-5 py-2.5 rounded-md text-xs font-semibold bg-[#1E3A5F] hover:bg-[#162D4A] text-white transition-colors">Simpan Jabatan</button>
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
