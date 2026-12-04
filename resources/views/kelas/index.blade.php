@extends('layouts.app')

@section('title', 'Profil Kelas - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#DBEAFE] text-[#0369A1] border border-[#BFDBFE]">
                    Informasi Akademik
                </span>
                <span class="text-xs text-[#475569]">
                    {{ $activeKelas ? $activeKelas->Nama_Kelas : 'Web Kelas' }}
                </span>
            </div>
            <h1 class="text-xl sm:text-3xl font-black text-[#0F172A] mt-1 tracking-tight">
                Profil &amp; Identitas Kelas
            </h1>
            <p class="text-xs sm:text-sm text-[#475569] mt-0.5">
                Data resmi entitas kelas Program Studi {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi POLSUB' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($isAdmin)
                @if($hasProfile)
                    <button type="button" onclick="openModal('modal-edit-profil')"
                            class="px-4 py-2.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:ring-offset-2 text-white text-xs font-extrabold shadow-sm transition flex items-center space-x-1.5">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <span>Kelola Profil Kelas</span>
                    </button>
                    <button type="button" onclick="openModal('modal-delete-profil')"
                            class="px-3.5 py-2.5 rounded-xl bg-[#FEF3C7] hover:bg-[#FDE68A] text-[#B45309] text-xs font-bold border border-[#FDE68A] transition flex items-center space-x-1">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Hapus</span>
                    </button>
                @endif
                <button type="button" onclick="openModal('modal-add-profil')"
                        class="px-4 py-2.5 rounded-xl bg-[#DBEAFE] hover:bg-[#BFDBFE] text-[#0369A1] border border-[#BFDBFE] text-xs font-bold transition flex items-center space-x-1.5">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Kelas Baru</span>
                </button>
            @else
                <div class="text-xs text-[#475569] bg-white px-3.5 py-2 rounded-xl border border-slate-200 shadow-xs text-center">
                    <i class="fa-solid fa-lock text-[#0369A1] mr-1"></i> Mode Mahasiswa (Hanya Lihat)
                </div>
            @endif
        </div>
    </div>

    {{-- Tab Switcher jika lebih dari 1 kelas --}}
    @if($daftarKelas->count() > 1)
    <div class="bg-white rounded-2xl border border-slate-200 p-3.5 shadow-xs flex flex-wrap items-center gap-2">
        <span class="text-xs font-bold text-[#475569] mr-1">Pilih Kelas:</span>
        @foreach($daftarKelas as $kls)
            <a href="{{ route('kelas.index', ['kelas' => $kls->ID_Kelas]) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $activeKelas && $activeKelas->ID_Kelas === $kls->ID_Kelas ? 'bg-[#1D4ED8] text-white shadow-xs' : 'bg-[#DBEAFE] text-[#0369A1] hover:bg-[#BFDBFE]' }}">
                {{ $kls->Nama_Kelas }} ({{ $kls->Angkatan }})
            </a>
        @endforeach
    </div>
    @endif

    @if(!$hasProfile)
        {{-- EMPTY STATE --}}
        <div class="p-6 sm:p-12 rounded-2xl sm:rounded-3xl bg-white border border-slate-200 text-center shadow-sm max-w-lg mx-auto my-6">
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-[#FEF3C7] text-[#B45309] border border-[#FDE68A] flex items-center justify-center text-xl sm:text-2xl mx-auto mb-4">
                <i class="fa-solid fa-id-card-clip"></i>
            </div>
            <h2 class="text-lg sm:text-xl font-black text-[#0F172A]">Profil kelas belum tersedia</h2>
            <p class="text-xs text-[#475569] mt-2 leading-relaxed">
                Data profil kelas belum diisi atau telah dihapus. Silakan tambahkan data profil kelas baru.
            </p>
            @if($isAdmin)
                <div class="mt-5">
                    <button type="button" onclick="openModal('modal-add-profil')"
                            class="px-5 py-2.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold shadow-sm">
                        + Tambah Profil Kelas
                    </button>
                </div>
            @endif
        </div>
    @else
        {{-- BENTO GRID PROFIL KELAS --}}
        <div class="space-y-4 sm:space-y-6">

            {{-- Hero Top Header Banner (Primary Cobalt + Secondary Cerulean) --}}
            <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-[#1D4ED8] to-[#0369A1] text-white p-5 sm:p-9 shadow-lg">
                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-5 sm:gap-6">
                    <div class="max-w-xl">
                        <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[11px] sm:text-xs font-bold bg-white/15 text-[#F8FAFC] border border-white/25 mb-2.5">
                            Tahun Angkatan {{ $activeKelas->Angkatan }} • Kode: {{ $activeKelas->ID_Kelas }}
                        </span>
                        <h2 class="text-xl sm:text-3xl font-black tracking-tight text-white">
                            {{ $activeKelas->Nama_Kelas }}
                        </h2>
                        <p class="text-xs sm:text-sm text-[#DBEAFE] mt-1 font-medium leading-relaxed">
                            {{ $activeKelas->Program_Studi }} • {{ $activeKelas->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}
                        </p>
                    </div>

                    <div class="bg-white/10 border border-white/25 backdrop-blur-md p-4 sm:p-5 rounded-2xl min-w-0 sm:min-w-[220px]">
                        <span class="text-[10px] font-black uppercase text-[#DBEAFE] block tracking-widest">Institusi</span>
                        <span class="text-xs sm:text-sm font-bold text-white block mt-0.5">{{ $activeKelas->Institusi ?? 'Politeknik Negeri Subang' }}</span>
                        <span class="text-[11px] sm:text-xs text-[#DBEAFE] font-semibold block mt-1">
                            Total Terdaftar: {{ $activeKelas->mahasiswa_count }} Mahasiswa
                        </span>
                    </div>
                </div>
            </div>

            {{-- Bento Details Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs glow-card">
                    <div class="w-10 h-10 rounded-xl bg-[#DBEAFE] text-[#1D4ED8] flex items-center justify-center text-base mb-3">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <span class="text-[10px] font-black uppercase text-[#475569] tracking-wider block">Program Studi</span>
                    <h3 class="text-sm sm:text-base font-black text-[#0F172A] mt-1">{{ $activeKelas->Program_Studi }}</h3>
                    <p class="text-[11px] sm:text-xs text-[#475569] mt-0.5">{{ $activeKelas->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}</p>
                </div>

                <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs glow-card">
                    <div class="w-10 h-10 rounded-xl bg-[#DBEAFE] text-[#0369A1] flex items-center justify-center text-base mb-3">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <span class="text-[10px] font-black uppercase text-[#475569] tracking-wider block">Dosen Pembimbing / Wali</span>
                    <h3 class="text-sm sm:text-base font-black text-[#0F172A] mt-1 leading-snug">
                        {{ $activeKelas->Dosen_Wali ?: 'Rahmat Irsyada, M.Pd. & Usep Abdul Rosid, M.Kom.' }}
                    </h3>
                    <p class="text-[11px] sm:text-xs text-[#475569] mt-0.5">Dosen Pengampu Kelas</p>
                </div>

                <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs glow-card">
                    <div class="w-10 h-10 rounded-xl bg-[#FEF3C7] text-[#B45309] flex items-center justify-center text-base mb-3">
                        <i class="fa-solid fa-code"></i>
                    </div>
                    <span class="text-[10px] font-black uppercase text-[#475569] tracking-wider block">Mata Kuliah &amp; Tim</span>
                    <h3 class="text-sm sm:text-base font-black text-[#0F172A] mt-1">
                        {{ $activeKelas->Mata_Kuliah ?: 'Pemrograman Website [PSI3310]' }}
                    </h3>
                    <p class="text-[11px] sm:text-xs text-[#0369A1] font-bold mt-0.5">Kelompok 4 • Struktur Kelas</p>
                </div>
            </div>

            {{-- Deskripsi Kelas Card --}}
            <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 p-5 sm:p-8 shadow-xs">
                <div class="flex items-center space-x-2.5 pb-3 sm:pb-4 border-b border-slate-100 mb-3 sm:mb-4">
                    <div class="w-8 h-8 rounded-lg bg-[#DBEAFE] text-[#0369A1] flex items-center justify-center text-sm">
                        <i class="fa-solid fa-align-left"></i>
                    </div>
                    <h3 class="text-xs sm:text-sm font-black text-[#0F172A] uppercase tracking-wider">Deskripsi &amp; Profil Kelas</h3>
                </div>
                <p class="text-xs sm:text-sm text-[#475569] leading-relaxed font-normal">
                    {{ $activeKelas->Deskripsi ?: 'Kelas ' . $activeKelas->Nama_Kelas . ' merupakan wadah pembelajaran kolaboratif Program Studi ' . $activeKelas->Program_Studi . ' di ' . ($activeKelas->Institusi ?? 'Politeknik Negeri Subang') . '.' }}
                </p>
            </div>

        </div>
    @endif

</div>

@if($isAdmin)
    {{-- MODAL EDIT PROFIL --}}
    @if($hasProfile)
    <div id="modal-edit-profil" class="fixed inset-0 z-50 bg-[#0F172A]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
        <div class="bg-white rounded-2xl sm:rounded-3xl max-w-lg w-full p-5 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto border border-slate-200">
            <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4 sm:mb-5">
                <h3 class="text-base sm:text-lg font-black text-[#0F172A]">Kelola Data Profil Kelas</h3>
                <button type="button" onclick="closeModal('modal-edit-profil')" class="p-1.5 text-slate-400 hover:text-[#0F172A] text-lg">&times;</button>
            </div>

            <form action="{{ route('kelas.update', $activeKelas->ID_Kelas) }}" method="POST" class="space-y-3.5 sm:space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-[#0F172A] mb-1">Nama Kelas</label>
                    <input type="text" name="Nama_Kelas" value="{{ old('Nama_Kelas', $activeKelas->Nama_Kelas) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8] font-bold">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-1">Program Studi</label>
                        <input type="text" name="Program_Studi" value="{{ old('Program_Studi', $activeKelas->Program_Studi) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-1">Jurusan</label>
                        <input type="text" name="Jurusan" value="{{ old('Jurusan', $activeKelas->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer') }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0F172A] mb-1">Institusi / Kampus</label>
                    <input type="text" name="Institusi" value="{{ old('Institusi', $activeKelas->Institusi ?? 'Politeknik Negeri Subang') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-1">Angkatan</label>
                        <input type="number" name="Angkatan" value="{{ old('Angkatan', $activeKelas->Angkatan) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8] font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-1">Mata Kuliah</label>
                        <input type="text" name="Mata_Kuliah" value="{{ old('Mata_Kuliah', $activeKelas->Mata_Kuliah ?? 'Pemrograman Website [PSI3310]') }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0F172A] mb-1">Dosen Pengampu / Wali</label>
                    <input type="text" name="Dosen_Wali" value="{{ old('Dosen_Wali', $activeKelas->Dosen_Wali ?? 'Rahmat Irsyada, M.Pd. & Usep Abdul Rosid, M.Kom.') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0F172A] mb-1">Deskripsi Profil Kelas</label>
                    <textarea name="Deskripsi" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">{{ old('Deskripsi', $activeKelas->Deskripsi) }}</textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-edit-profil')" class="px-4 py-2.5 rounded-xl text-xs font-bold text-[#475569] bg-[#F8FAFC] hover:bg-slate-100">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-[#1D4ED8] hover:bg-[#1E40AF] text-white shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL HAPUS PROFIL --}}
    <div id="modal-delete-profil" class="fixed inset-0 z-50 bg-[#0F172A]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
        <div class="bg-white rounded-2xl sm:rounded-3xl max-w-sm w-full p-5 sm:p-6 shadow-2xl text-center border border-slate-200">
            <div class="w-14 h-14 rounded-2xl bg-[#FEF3C7] text-[#B45309] border border-[#FDE68A] flex items-center justify-center text-xl mx-auto mb-3">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 class="text-base font-black text-[#0F172A]">Konfirmasi Hapus Profil?</h3>
            <p class="text-xs text-[#475569] mt-2">
                Yakin ingin menghapus kelas <strong>{{ $activeKelas->Nama_Kelas }}</strong>? Data mahasiswa di kelas ini juga akan ikut terhapus.
            </p>
            <div class="mt-5 flex flex-col sm:flex-row justify-center gap-2">
                <button type="button" onclick="closeModal('modal-delete-profil')" class="px-4 py-2.5 rounded-xl text-xs font-bold text-[#475569] bg-[#F8FAFC] hover:bg-slate-100">Batal</button>
                <form action="{{ route('kelas.destroy', $activeKelas->ID_Kelas) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2.5 rounded-xl text-xs font-bold bg-[#B45309] hover:bg-[#92400E] text-white shadow-sm">Ya, Hapus Data</button>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- MODAL TAMBAH PROFIL KELAS --}}
    <div id="modal-add-profil" class="fixed inset-0 z-50 bg-[#0F172A]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
        <div class="bg-white rounded-2xl sm:rounded-3xl max-w-lg w-full p-5 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto border border-slate-200">
            <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4 sm:mb-5">
                <h3 class="text-base sm:text-lg font-black text-[#0F172A]">Tambah Profil Kelas Baru</h3>
                <button type="button" onclick="closeModal('modal-add-profil')" class="p-1.5 text-slate-400 hover:text-[#0F172A] text-lg">&times;</button>
            </div>

            <form action="{{ route('kelas.store') }}" method="POST" class="space-y-3.5 sm:space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-1">ID Kelas (Opsional)</label>
                        <input type="text" name="ID_Kelas" placeholder="Contoh: K002"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8] font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-1">Angkatan</label>
                        <input type="number" name="Angkatan" value="{{ date('Y') }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8] font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0F172A] mb-1">Nama Kelas</label>
                    <input type="text" name="Nama_Kelas" placeholder="Sistem Informasi 2B" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8] font-bold">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-1">Program Studi</label>
                        <input type="text" name="Program_Studi" value="D-III Sistem Informasi" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-1">Jurusan</label>
                        <input type="text" name="Jurusan" value="Jurusan Teknologi Informasi dan Komputer"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0F172A] mb-1">Institusi / Kampus</label>
                    <input type="text" name="Institusi" value="Politeknik Negeri Subang"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0F172A] mb-1">Dosen Pengampu / Wali</label>
                    <input type="text" name="Dosen_Wali" value="Rahmat Irsyada, M.Pd. & Usep Abdul Rosid, M.Kom."
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0F172A] mb-1">Deskripsi</label>
                    <textarea name="Deskripsi" rows="3" placeholder="Deskripsi profil kelas..."
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-add-profil')" class="px-4 py-2.5 rounded-xl text-xs font-bold text-[#475569] bg-[#F8FAFC] hover:bg-slate-100">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-[#1D4ED8] hover:bg-[#1E40AF] text-white shadow-sm">Simpan Kelas</button>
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
</script>
@endsection
