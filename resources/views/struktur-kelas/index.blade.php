@extends('layouts.app')

@section('title', 'Struktur Organisasi - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#DBEAFE] text-[#1E3A8A] border border-[#BFDBFE]">
                    Bagan Organisasi
                </span>
                <span class="text-xs text-slate-500">
                    {{ $activeKelas ? $activeKelas->Nama_Kelas : 'Web Kelas' }} • Kelompok 4
                </span>
            </div>
            <h1 class="text-xl sm:text-3xl font-black text-[#0F172A] mt-1 tracking-tight">
                Struktur Kepengurusan Kelas
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Bagan kepemimpinan mahasiswa Program Studi {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi POLSUB' }}
            </p>
        </div>

        @if($isAdmin)
        <div>
            <button type="button" onclick="openModal('modal-atur-jabatan')"
                    class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#1D4ED8] to-[#0369A1] hover:from-[#1E40AF] hover:to-[#075985] text-white text-xs font-extrabold shadow-md shadow-[#1D4ED8]/20 transition flex items-center justify-center space-x-2">
                <i class="fa-solid fa-sliders"></i>
                <span>Atur Jabatan Pengurus</span>
            </button>
        </div>
        @else
        <div class="text-xs text-slate-500 bg-white px-3.5 py-2 rounded-xl border border-slate-200 flex items-center justify-center space-x-2 shadow-xs">
            <i class="fa-solid fa-lock text-slate-400"></i>
            <span>Mode Mahasiswa (Hanya Lihat)</span>
        </div>
        @endif
    </div>

    {{-- Tab Switcher Kelas jika lebih dari 1 kelas --}}
    @if($daftarKelas->count() > 1)
    <div class="bg-white rounded-2xl border border-slate-200/80 p-3.5 shadow-xs flex flex-wrap items-center gap-2">
        <span class="text-xs font-bold text-slate-500 mr-1">Kelas:</span>
        @foreach($daftarKelas as $kls)
            <a href="{{ route('struktur-kelas.index', ['kelas' => $kls->ID_Kelas]) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $selectedKelasId === $kls->ID_Kelas ? 'bg-[#1D4ED8] text-white shadow-xs' : 'bg-[#EFF6FF] text-[#1E3A8A] hover:bg-[#DBEAFE]' }}">
                {{ $kls->Nama_Kelas }} ({{ $kls->mahasiswa_count }})
            </a>
        @endforeach
    </div>
    @endif

    {{-- Alert Status Jabatan Kosong --}}
    @if(!$isComplete)
    <div class="p-3.5 sm:p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
        <div class="flex items-start sm:items-center space-x-3">
            <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0 mt-0.5 sm:mt-0">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div>
                <span class="font-bold block leading-snug">Beberapa posisi jabatan saat ini belum ditentukan.</span>
                <span class="text-amber-700 text-xs leading-relaxed block sm:inline">Posisi yang kosong ditandai dengan kartu kuning bergaris putus-putus.</span>
            </div>
        </div>
        @if($isAdmin)
        <button type="button" onclick="openModal('modal-atur-jabatan')"
                class="w-full sm:w-auto px-3.5 py-2 rounded-xl bg-amber-700 hover:bg-amber-800 text-white text-xs font-bold transition shadow-xs flex-shrink-0 text-center">
            Tetapkan Sekarang &rarr;
        </button>
        @endif
    </div>
    @endif

    {{-- BAGAN ORGANISASI HIERARKIS VISUAL --}}
    <div class="flex flex-col items-center">

        {{-- LEVEL 1: DOSEN WALI --}}
        <div class="flex flex-col items-center mb-3 sm:mb-4 w-full max-w-md">
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">
                Pembimbing / Dosen Wali
            </span>
            <div class="bg-white rounded-2xl sm:rounded-3xl border-2 border-[#1D4ED8] p-4 sm:p-6 shadow-lg w-full text-center relative glow-card">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-tr from-[#1D4ED8] to-[#0369A1] text-white flex items-center justify-center text-xl sm:text-2xl mx-auto mb-2.5 shadow-md shadow-[#1D4ED8]/25">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] sm:text-[11px] font-extrabold uppercase bg-[#DBEAFE] text-[#1E3A8A] border border-[#BFDBFE]">
                    Dosen Wali
                </span>
                <h3 class="text-sm sm:text-lg font-black text-[#0F172A] mt-2 leading-snug">
                    {{ $structure['Dosen Wali'] }}
                </h3>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-1">
                    {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi' }} • {{ $activeKelas->Institusi ?? 'Politeknik Negeri Subang' }}
                </p>
            </div>
            <div class="w-0.5 h-8 sm:h-10 bg-gradient-to-b from-[#1D4ED8] to-slate-300"></div>
        </div>

        {{-- LEVEL 2: KETUA & WAKIL KETUA --}}
        <div class="w-full max-w-4xl mb-3 sm:mb-4">
            <div class="text-center mb-2.5 sm:mb-3">
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Pimpinan Inti Kelas</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                {{-- Ketua Kelas --}}
                @php $ketua = $structure['Ketua']; @endphp
                <div class="bg-white rounded-2xl sm:rounded-3xl border {{ $ketua ? 'border-[#BFDBFE] shadow-lg glow-card' : 'border-2 border-dashed border-amber-300 bg-amber-50/20' }} p-5 sm:p-6 text-center relative overflow-hidden">
                    @if($ketua)
                        @php $emailKetua = $ketua->pengurus?->Email ?? $ketua->Email; @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase bg-amber-100 text-amber-800 border border-amber-200 mb-3">
                            <i class="fa-solid fa-crown mr-1.5 text-amber-600"></i> Ketua Kelas
                        </span>
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-tr from-[#1D4ED8] to-[#0369A1] text-white flex items-center justify-center text-lg sm:text-xl font-black mx-auto mb-2.5 shadow-md">
                            {{ strtoupper(substr($ketua->Nama_Mahasiswa, 0, 1)) }}
                        </div>
                        <h4 class="text-base sm:text-lg font-black text-[#0F172A] leading-snug">{{ $ketua->Nama_Mahasiswa }}</h4>
                        <p class="text-xs text-slate-500 font-mono mt-0.5">NIM: {{ $ketua->NIM }}</p>
                        @if($emailKetua)
                            <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-[#1D4ED8] font-semibold truncate">
                                <i class="fa-regular fa-envelope mr-1"></i> {{ $emailKetua }}
                            </div>
                        @endif
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase bg-amber-100 text-amber-800 border border-amber-200 mb-2">
                            <i class="fa-solid fa-crown mr-1.5 text-amber-600"></i> Ketua Kelas
                        </span>
                        <div class="py-4 sm:py-6">
                            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-lg mx-auto mb-2">
                                <i class="fa-solid fa-user-plus"></i>
                            </div>
                            <h4 class="text-xs sm:text-sm font-bold text-amber-800 italic">Belum ditentukan</h4>
                            <p class="text-[11px] text-amber-600 mt-0.5">Dapat ditetapkan oleh admin</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('ketua')"
                                        class="mt-3 px-3.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition shadow-xs">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Wakil Ketua Kelas --}}
                @php $wakil = $structure['Wakil Ketua']; @endphp
                <div class="bg-white rounded-2xl sm:rounded-3xl border {{ $wakil ? 'border-[#BFDBFE] shadow-lg glow-card' : 'border-2 border-dashed border-amber-300 bg-amber-50/20' }} p-5 sm:p-6 text-center relative overflow-hidden">
                    @if($wakil)
                        @php $emailWakil = $wakil->pengurus?->Email ?? $wakil->Email; @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase bg-[#DBEAFE] text-[#1E3A8A] border border-[#BFDBFE] mb-3">
                            <i class="fa-solid fa-star mr-1.5 text-[#1D4ED8]"></i> Wakil Ketua
                        </span>
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-tr from-[#0369A1] to-[#38BDF8] text-white flex items-center justify-center text-lg sm:text-xl font-black mx-auto mb-2.5 shadow-md">
                            {{ strtoupper(substr($wakil->Nama_Mahasiswa, 0, 1)) }}
                        </div>
                        <h4 class="text-base sm:text-lg font-black text-[#0F172A] leading-snug">{{ $wakil->Nama_Mahasiswa }}</h4>
                        <p class="text-xs text-slate-500 font-mono mt-0.5">NIM: {{ $wakil->NIM }}</p>
                        @if($emailWakil)
                            <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-[#1D4ED8] font-semibold truncate">
                                <i class="fa-regular fa-envelope mr-1"></i> {{ $emailWakil }}
                            </div>
                        @endif
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase bg-amber-100 text-amber-800 border border-amber-200 mb-2">
                            <i class="fa-solid fa-star mr-1.5 text-amber-600"></i> Wakil Ketua
                        </span>
                        <div class="py-4 sm:py-6">
                            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-lg mx-auto mb-2">
                                <i class="fa-solid fa-user-plus"></i>
                            </div>
                            <h4 class="text-xs sm:text-sm font-bold text-amber-800 italic">Belum ditentukan</h4>
                            <p class="text-[11px] text-amber-600 mt-0.5">Dapat ditetapkan oleh admin</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('wakil')"
                                        class="mt-3 px-3.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition shadow-xs">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="w-0.5 h-6 sm:h-10 bg-slate-300 mx-auto mt-4 sm:mt-6"></div>
        </div>

        {{-- LEVEL 3: SEKRETARIS & BENDAHARA --}}
        <div class="w-full max-w-4xl mb-4 sm:mb-6">
            <div class="text-center mb-2.5 sm:mb-3">
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Administrasi &amp; Keuangan</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                {{-- Sekretaris --}}
                @php $sekretaris = $structure['Sekretaris']; @endphp
                <div class="bg-white rounded-2xl sm:rounded-3xl border {{ $sekretaris ? 'border-[#BFDBFE] shadow-lg glow-card' : 'border-2 border-dashed border-amber-300 bg-amber-50/20' }} p-5 sm:p-6 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase {{ $sekretaris ? 'bg-[#DBEAFE] text-[#1E3A8A]' : 'bg-amber-100 text-amber-800' }} mb-3">
                        <i class="fa-solid fa-pen-fancy mr-1.5"></i> Sekretaris
                    </span>
                    @if($sekretaris)
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-tr from-[#1E3A8A] to-[#1D4ED8] text-white flex items-center justify-center text-base sm:text-lg font-black mx-auto mb-2 shadow-sm">
                            {{ strtoupper(substr($sekretaris->Nama_Mahasiswa, 0, 1)) }}
                        </div>
                        <h4 class="text-sm sm:text-base font-black text-[#0F172A] leading-snug">{{ $sekretaris->Nama_Mahasiswa }}</h4>
                        <p class="text-xs text-slate-500 font-mono">NIM: {{ $sekretaris->NIM }}</p>
                    @else
                        <div class="py-4 sm:py-5">
                            <h4 class="text-xs sm:text-sm font-bold text-amber-800 italic">Belum ditentukan</h4>
                            <p class="text-[11px] text-amber-600 mt-0.5">Posisi sekretaris kelas masih kosong</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('sekretaris')"
                                        class="mt-3 px-3.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition shadow-xs">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Bendahara --}}
                @php $bendahara = $structure['Bendahara']; @endphp
                <div class="bg-white rounded-2xl sm:rounded-3xl border {{ $bendahara ? 'border-emerald-200 shadow-lg glow-card' : 'border-2 border-dashed border-amber-300 bg-amber-50/20' }} p-5 sm:p-6 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase {{ $bendahara ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} mb-3">
                        <i class="fa-solid fa-wallet mr-1.5"></i> Bendahara
                    </span>
                    @if($bendahara)
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center text-base sm:text-lg font-black mx-auto mb-2 shadow-sm">
                            {{ strtoupper(substr($bendahara->Nama_Mahasiswa, 0, 1)) }}
                        </div>
                        <h4 class="text-sm sm:text-base font-black text-[#0F172A] leading-snug">{{ $bendahara->Nama_Mahasiswa }}</h4>
                        <p class="text-xs text-slate-500 font-mono">NIM: {{ $bendahara->NIM }}</p>
                    @else
                        <div class="py-4 sm:py-5">
                            <h4 class="text-xs sm:text-sm font-bold text-amber-800 italic">Belum ditentukan</h4>
                            <p class="text-[11px] text-amber-600 mt-0.5">Posisi bendahara kelas masih kosong</p>
                            @if($isAdmin)
                                <button type="button" onclick="openAturPosisi('bendahara')"
                                        class="mt-3 px-3.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition shadow-xs">
                                    + Tetapkan Pengurus
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="w-0.5 h-6 sm:h-10 bg-slate-300 mx-auto mt-4 sm:mt-6"></div>
        </div>

        {{-- LEVEL 4: ANGGOTA KELAS --}}
        <div class="w-full max-w-4xl">
            <div class="text-center mb-3 sm:mb-4">
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Seluruh Anggota Mahasiswa</span>
            </div>

            <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-sm p-4 sm:p-7">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5 sm:gap-3">
                    @forelse($structure['Anggota'] as $ang)
                    <a href="{{ route('mahasiswa.show', $ang->NIM) }}"
                       class="p-3 sm:p-3.5 rounded-xl sm:rounded-2xl bg-[#F8FAFC] hover:bg-[#EFF6FF] border border-slate-200/70 hover:border-[#BFDBFE] transition flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-[#DBEAFE] text-[#1D4ED8] flex items-center justify-center font-black text-xs flex-shrink-0 border border-[#BFDBFE]">
                            {{ strtoupper(substr($ang->Nama_Mahasiswa, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-grow">
                            <span class="font-bold text-[#0F172A] text-xs block truncate leading-snug">{{ $ang->Nama_Mahasiswa }}</span>
                            <span class="text-[10px] text-slate-400 font-mono block">{{ $ang->NIM }}</span>
                        </div>
                    </a>
                    @empty
                    <div class="col-span-1 sm:col-span-2 md:col-span-3 text-center text-xs text-slate-400 py-6 italic">
                        <i class="fa-solid fa-users text-2xl block mb-2 opacity-30"></i>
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
<div id="modal-atur-jabatan" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-2xl sm:rounded-3xl max-w-md w-full p-5 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4 sm:mb-5">
            <div>
                <h3 class="text-base sm:text-lg font-black text-[#0F172A]">Atur Jabatan Pengurus</h3>
                <p class="text-[11px] sm:text-xs text-slate-400">Validasi kepemilikan jabatan organisasi kelas</p>
            </div>
            <button type="button" onclick="closeModal('modal-atur-jabatan')" class="p-1.5 text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form action="{{ route('struktur-kelas.pengurus.store') }}" method="POST" class="space-y-3.5 sm:space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Mahasiswa</label>
                <select name="NIM" id="modal-select-mahasiswa" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-[#1D4ED8] font-medium">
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
                <p class="text-[11px] text-amber-600 mt-1">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> Data mahasiswa masih kosong. Silakan tambahkan data di menu <strong>Mahasiswa</strong> terlebih dahulu.
                </p>
                @endif
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Jabatan Baru</label>
                <select name="ID_Jabatan" id="modal-select-jabatan" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-[#1D4ED8] font-medium">
                    <option value="" disabled selected>-- Pilih Jabatan --</option>
                    @foreach($daftarJabatan as $jab)
                        <option value="{{ $jab->ID_Jabatan }}" data-role="{{ strtolower($jab->Nama_Jabatan) }}">
                            {{ $jab->Nama_Jabatan }}
                        </option>
                    @endforeach
                    <option value="anggota" data-role="anggota">Anggota (Kembalikan ke Anggota)</option>
                </select>
                <p class="text-[10px] sm:text-[11px] text-slate-400 mt-1.5 leading-relaxed">
                    *Catatan: Jabatan tunggal (Ketua, Wakil Ketua, Sekretaris, Bendahara) hanya dapat dipegang oleh 1 mahasiswa per kelas. Jika sudah diisi, sistem akan menolak dengan pesan validasi.
                </p>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row justify-end gap-2">
                <button type="button" onclick="closeModal('modal-atur-jabatan')" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-[#1D4ED8] hover:bg-[#1E40AF] text-white shadow-md">Simpan Jabatan</button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
    function openModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    }
    function closeModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }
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
