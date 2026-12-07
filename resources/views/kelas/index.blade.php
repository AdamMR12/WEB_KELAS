@extends('layouts.app')

@section('title', 'Profil Kelas - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4 border-b border-slate-200 pb-5">
        <div>
            <p class="text-xs font-bold text-[#0369A1]">
                Informasi Akademik &bull; {{ $activeKelas ? $activeKelas->Nama_Kelas : 'Web Kelas' }}
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] mt-1 tracking-tight">
                Profil dan Identitas Kelas
            </h1>
            <p class="text-xs sm:text-sm text-[#475569] mt-0.5">
                Data resmi entitas kelas Program Studi {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi POLSUB' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($isAdmin)
                @if($hasProfile)
                    <button type="button" onclick="openModal('modal-edit-profil')"
                            class="min-h-[42px] px-4 py-2 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold shadow-xs transition-colors inline-flex items-center space-x-1.5">
                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                        <span>Kelola Profil Kelas</span>
                    </button>
                    <button type="button" onclick="openModal('modal-delete-profil')"
                            class="min-h-[42px] px-3.5 py-2 rounded-xl bg-[#FEF3C7] hover:bg-[#FDE68A] text-[#92400E] text-xs font-bold border border-[#FDE68A] transition-colors inline-flex items-center space-x-1.5">
                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                        <span>Hapus</span>
                    </button>
                @endif
            @else
                <div class="text-xs text-[#475569] bg-white px-3.5 py-2 rounded-xl border border-slate-200 inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-lock text-[#0369A1]" aria-hidden="true"></i>
                    <span>Mode Mahasiswa (Hanya Lihat)</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Tab Switcher jika lebih dari 1 kelas --}}
    @if($daftarKelas->count() > 1)
    <div class="bg-white rounded-2xl border border-slate-200 p-3.5 flex flex-wrap items-center gap-2">
        <span class="text-xs font-bold text-[#475569] mr-1">Pilih Kelas:</span>
        @foreach($daftarKelas as $kls)
            <a href="{{ route('kelas.index', ['kelas' => $kls->ID_Kelas]) }}"
               @if($activeKelas && $activeKelas->ID_Kelas === $kls->ID_Kelas) aria-current="page" @endif
               class="min-h-[38px] inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors {{ $activeKelas && $activeKelas->ID_Kelas === $kls->ID_Kelas ? 'bg-[#1D4ED8] text-white' : 'bg-[#DBEAFE] text-[#1E3A8A] hover:bg-[#BFDBFE]' }}">
                {{ $kls->Nama_Kelas }} ({{ $kls->Angkatan }})
            </a>
        @endforeach
    </div>
    @endif

    @if(!$hasProfile)
        {{-- EMPTY STATE --}}
        <div class="p-6 sm:p-12 rounded-2xl bg-white border border-slate-200 text-center max-w-lg mx-auto my-6">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#B45309] mb-1">Belum Terdaftar</p>
            <h2 class="text-lg sm:text-xl font-extrabold text-[#0F172A]">Profil kelas belum tersedia</h2>
            <p class="text-xs sm:text-sm text-[#475569] mt-2 leading-relaxed">
                Data profil kelas belum diisi atau telah dihapus. Silakan tambahkan data profil kelas baru agar informasi resmi kelas dapat ditampilkan.
            </p>
            @if($isAdmin)
                <div class="mt-5">
                    <button type="button" onclick="openModal('modal-add-profil')"
                            class="min-h-[42px] px-5 py-2.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold transition-colors">
                        + Tambah Profil Kelas
                    </button>
                </div>
            @endif
        </div>
    @else
        {{-- PROFIL KELAS --}}
        <div class="space-y-5">

            {{-- Banner Identitas Utama (Solid Cobalt tanpa blur orb) --}}
            <div class="rounded-2xl bg-[#1D4ED8] border border-[#1E40AF] text-white p-5 sm:p-7 shadow-sm">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="max-w-xl">
                        <p class="text-xs font-semibold text-[#DBEAFE] mb-1">
                            Tahun Angkatan <span class="font-mono">{{ $activeKelas->Angkatan }}</span> &bull; Kode Kelas: <span class="font-mono">{{ $activeKelas->ID_Kelas }}</span>
                        </p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                            {{ $activeKelas->Nama_Kelas }}
                        </h2>
                        <p class="text-xs sm:text-sm text-[#DBEAFE] mt-1 font-medium leading-relaxed">
                            {{ $activeKelas->Program_Studi }} &bull; {{ $activeKelas->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}
                        </p>
                    </div>

                    <div class="bg-[#1E3A8A] border border-white/20 p-4 sm:p-5 rounded-xl min-w-0 sm:min-w-[235px]">
                        <span class="text-[11px] font-bold uppercase text-[#DBEAFE] block tracking-wider">Institusi</span>
                        <span class="text-sm font-bold text-white block mt-0.5">{{ $activeKelas->Institusi ?? 'Politeknik Negeri Subang' }}</span>
                        <span class="text-xs text-[#DBEAFE] font-semibold block mt-1.5 tabular-nums">
                            Total Terdaftar: {{ $activeKelas->mahasiswa_count }} Mahasiswa
                        </span>
                    </div>
                </div>
            </div>

            {{-- Komposisi Mahasiswa Kelas (Ledger 4 Sel Terbagi Garis) --}}
            <div class="bg-white rounded-2xl border border-slate-200 grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 overflow-hidden">
                <div class="p-4 sm:p-5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Total Mahasiswa</span>
                    <p class="text-2xl font-extrabold text-[#0F172A] mt-1 tabular-nums">{{ $activeStats['total'] }}</p>
                    <span class="text-xs text-[#475569] block mt-0.5">Anggota kelas aktif</span>
                </div>
                <div class="p-4 sm:p-5 border-l border-slate-200 sm:border-l-0">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Pengurus Inti</span>
                    <p class="text-2xl font-extrabold text-[#B45309] mt-1 tabular-nums">{{ $activeStats['pengurus'] }}</p>
                    <span class="text-xs text-[#475569] block mt-0.5">Memegang jabatan kelas</span>
                </div>
                <div class="p-4 sm:p-5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Laki-laki</span>
                    <p class="text-2xl font-extrabold text-[#0369A1] mt-1 tabular-nums">{{ $activeStats['laki_laki'] }}</p>
                    <span class="text-xs text-[#475569] block mt-0.5">Mahasiswa putra</span>
                </div>
                <div class="p-4 sm:p-5 border-l border-slate-200 sm:border-l-0">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Perempuan</span>
                    <p class="text-2xl font-extrabold text-[#1D4ED8] mt-1 tabular-nums">{{ $activeStats['perempuan'] }}</p>
                    <span class="text-xs text-[#475569] block mt-0.5">Mahasiswa putri</span>
                </div>
            </div>

            {{-- Tabel Spesifikasi Identitas & Deskripsi Resmi --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 bg-[#F8FAFC] flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-sm font-extrabold text-[#0F172A]">Rincian Identitas Resmi Kelas</h3>
                    <div class="flex items-center gap-3 text-xs">
                        <a href="{{ route('mahasiswa.index', ['kelas' => $activeKelas->ID_Kelas]) }}" class="font-bold text-[#0369A1] hover:underline">Lihat Daftar Mahasiswa</a>
                        <span class="text-slate-300" aria-hidden="true">|</span>
                        <a href="{{ route('struktur-kelas.index', ['kelas' => $activeKelas->ID_Kelas]) }}" class="font-bold text-[#1D4ED8] hover:underline">Lihat Struktur Kelas</a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-200 text-xs sm:text-sm">
                    <dl class="divide-y divide-slate-100">
                        <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:justify-between gap-1">
                            <dt class="font-bold text-[#475569]">Kode / Nama Kelas</dt>
                            <dd class="font-extrabold text-[#0F172A] sm:text-right">{{ $activeKelas->Nama_Kelas }} (<span class="font-mono">{{ $activeKelas->ID_Kelas }}</span>)</dd>
                        </div>
                        <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:justify-between gap-1">
                            <dt class="font-bold text-[#475569]">Program Studi</dt>
                            <dd class="font-semibold text-[#0F172A] sm:text-right">{{ $activeKelas->Program_Studi }}</dd>
                        </div>
                        <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:justify-between gap-1">
                            <dt class="font-bold text-[#475569]">Jurusan</dt>
                            <dd class="text-[#0F172A] sm:text-right">{{ $activeKelas->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}</dd>
                        </div>
                    </dl>

                    <dl class="divide-y divide-slate-100 border-t md:border-t-0 border-slate-100">
                        <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:justify-between gap-1">
                            <dt class="font-bold text-[#475569]">Wali Dosen</dt>
                            <dd class="font-extrabold text-[#1D4ED8] sm:text-right">{{ $activeKelas->Dosen_Wali ?: 'Agin Sugiwa, M. Ak' }}</dd>
                        </div>
                        <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:justify-between gap-1">
                            <dt class="font-bold text-[#475569]">Tahun Angkatan</dt>
                            <dd class="font-mono font-bold text-[#0F172A] sm:text-right tabular-nums">{{ $activeKelas->Angkatan }}</dd>
                        </div>
                        <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:justify-between gap-1">
                            <dt class="font-bold text-[#475569]">Institusi</dt>
                            <dd class="text-[#0F172A] sm:text-right">{{ $activeKelas->Institusi ?? 'Politeknik Negeri Subang' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="px-5 py-4 sm:py-5 border-t border-slate-200 bg-[#F8FAFC]/60">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block mb-1.5">Deskripsi Kelas</span>
                    <p class="text-xs sm:text-sm text-[#334155] leading-relaxed">
                        {{ $activeKelas->Deskripsi ?: 'Kelas ' . $activeKelas->Nama_Kelas . ' merupakan wadah pembelajaran kolaboratif Program Studi ' . $activeKelas->Program_Studi . ' di ' . ($activeKelas->Institusi ?? 'Politeknik Negeri Subang') . '.' }}
                    </p>
                </div>
            </div>

        </div>
    @endif

</div>

@if($isAdmin)
    {{-- MODAL EDIT PROFIL --}}
    @if($hasProfile)
    <div id="modal-edit-profil" role="dialog" aria-modal="true" aria-labelledby="modal-edit-profil-title" aria-hidden="true"
         class="fixed inset-0 z-50 bg-[#0F172A]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-5 sm:p-7 shadow-xl relative max-h-[90vh] overflow-y-auto border border-slate-200">
            <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4 sm:mb-5">
                <h3 id="modal-edit-profil-title" class="text-base sm:text-lg font-extrabold text-[#0F172A]">Kelola Data Profil Kelas</h3>
                <button type="button" onclick="closeModal('modal-edit-profil')" aria-label="Tutup dialog"
                        class="min-w-[40px] min-h-[40px] rounded-xl text-[#475569] hover:text-[#0F172A] hover:bg-slate-100 text-xl flex items-center justify-center transition-colors">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ route('kelas.update', $activeKelas->ID_Kelas) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit-nama-kelas" class="block text-xs font-bold text-[#0F172A] mb-1">Nama Kelas</label>
                    <input type="text" id="edit-nama-kelas" name="Nama_Kelas" value="{{ old('Nama_Kelas', $activeKelas->Nama_Kelas) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-[#0F172A]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-prodi" class="block text-xs font-bold text-[#0F172A] mb-1">Program Studi</label>
                        <input type="text" id="edit-prodi" name="Program_Studi" value="{{ old('Program_Studi', $activeKelas->Program_Studi) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
                    </div>
                    <div>
                        <label for="edit-jurusan" class="block text-xs font-bold text-[#0F172A] mb-1">Jurusan</label>
                        <input type="text" id="edit-jurusan" name="Jurusan" value="{{ old('Jurusan', $activeKelas->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer') }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-institusi" class="block text-xs font-bold text-[#0F172A] mb-1">Institusi / Kampus</label>
                        <input type="text" id="edit-institusi" name="Institusi" value="{{ old('Institusi', $activeKelas->Institusi ?? 'Politeknik Negeri Subang') }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
                    </div>
                    <div>
                        <label for="edit-angkatan" class="block text-xs font-bold text-[#0F172A] mb-1">Angkatan</label>
                        <input type="number" id="edit-angkatan" name="Angkatan" value="{{ old('Angkatan', $activeKelas->Angkatan) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono text-[#0F172A]">
                    </div>
                </div>

                <div>
                    <label for="edit-dosen-wali" class="block text-xs font-bold text-[#0F172A] mb-1">Wali Dosen</label>
                    <input type="text" id="edit-dosen-wali" name="Dosen_Wali" value="{{ old('Dosen_Wali', $activeKelas->Dosen_Wali ?? 'Agin Sugiwa, M. Ak') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
                </div>

                <div>
                    <label for="edit-deskripsi" class="block text-xs font-bold text-[#0F172A] mb-1">Deskripsi Profil Kelas</label>
                    <textarea id="edit-deskripsi" name="Deskripsi" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">{{ old('Deskripsi', $activeKelas->Deskripsi) }}</textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-edit-profil')" class="min-h-[42px] px-4 py-2 rounded-xl text-xs font-bold text-[#475569] bg-[#F8FAFC] hover:bg-slate-200 border border-slate-200 transition-colors">Batal</button>
                    <button type="submit" class="min-h-[42px] px-5 py-2 rounded-xl text-xs font-bold bg-[#1D4ED8] hover:bg-[#1E40AF] text-white transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL HAPUS PROFIL --}}
    <div id="modal-delete-profil" role="dialog" aria-modal="true" aria-labelledby="modal-delete-profil-title" aria-hidden="true"
         class="fixed inset-0 z-50 bg-[#0F172A]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-5 sm:p-6 shadow-xl text-center border border-slate-200">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#B45309] mb-1">Konfirmasi Hapus</p>
            <h3 id="modal-delete-profil-title" class="text-base font-extrabold text-[#0F172A]">Hapus Profil Kelas</h3>
            <p class="text-xs sm:text-sm text-[#475569] mt-2">
                Yakin ingin menghapus kelas <strong>{{ $activeKelas->Nama_Kelas }}</strong>? Data mahasiswa di kelas ini juga akan ikut terhapus.
            </p>
            <div class="mt-5 flex flex-col sm:flex-row justify-center gap-2">
                <button type="button" onclick="closeModal('modal-delete-profil')" class="min-h-[42px] px-4 py-2 rounded-xl text-xs font-bold text-[#475569] bg-[#F8FAFC] hover:bg-slate-200 border border-slate-200 transition-colors">Batal</button>
                <form action="{{ route('kelas.destroy', $activeKelas->ID_Kelas) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full min-h-[42px] px-4 py-2 rounded-xl text-xs font-bold bg-[#B45309] hover:bg-[#92400E] text-white transition-colors">Ya, Hapus Data</button>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- MODAL TAMBAH PROFIL KELAS --}}
    <div id="modal-add-profil" role="dialog" aria-modal="true" aria-labelledby="modal-add-profil-title" aria-hidden="true"
         class="fixed inset-0 z-50 bg-[#0F172A]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-5 sm:p-7 shadow-xl relative max-h-[90vh] overflow-y-auto border border-slate-200">
            <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4 sm:mb-5">
                <h3 id="modal-add-profil-title" class="text-base sm:text-lg font-extrabold text-[#0F172A]">Tambah Profil Kelas Baru</h3>
                <button type="button" onclick="closeModal('modal-add-profil')" aria-label="Tutup dialog"
                        class="min-w-[40px] min-h-[40px] rounded-xl text-[#475569] hover:text-[#0F172A] hover:bg-slate-100 text-xl flex items-center justify-center transition-colors">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ route('kelas.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="add-id-kelas" class="block text-xs font-bold text-[#0F172A] mb-1">ID Kelas (Opsional)</label>
                        <input type="text" id="add-id-kelas" name="ID_Kelas" placeholder="Contoh: K002"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono text-[#0F172A]">
                    </div>
                    <div>
                        <label for="add-angkatan" class="block text-xs font-bold text-[#0F172A] mb-1">Angkatan</label>
                        <input type="number" id="add-angkatan" name="Angkatan" value="{{ date('Y') }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono text-[#0F172A]">
                    </div>
                </div>

                <div>
                    <label for="add-nama-kelas" class="block text-xs font-bold text-[#0F172A] mb-1">Nama Kelas</label>
                    <input type="text" id="add-nama-kelas" name="Nama_Kelas" placeholder="Masukkan nama kelas" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-[#0F172A]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="add-prodi" class="block text-xs font-bold text-[#0F172A] mb-1">Program Studi</label>
                        <input type="text" id="add-prodi" name="Program_Studi" value="D-III Sistem Informasi" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
                    </div>
                    <div>
                        <label for="add-jurusan" class="block text-xs font-bold text-[#0F172A] mb-1">Jurusan</label>
                        <input type="text" id="add-jurusan" name="Jurusan" value="Jurusan Teknologi Informasi dan Komputer"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
                    </div>
                </div>

                <div>
                    <label for="add-institusi" class="block text-xs font-bold text-[#0F172A] mb-1">Institusi / Kampus</label>
                    <input type="text" id="add-institusi" name="Institusi" value="Politeknik Negeri Subang"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
                </div>

                <div>
                    <label for="add-dosen-wali" class="block text-xs font-bold text-[#0F172A] mb-1">Wali Dosen</label>
                    <input type="text" id="add-dosen-wali" name="Dosen_Wali" value="Agin Sugiwa, M. Ak"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
                </div>

                <div>
                    <label for="add-deskripsi" class="block text-xs font-bold text-[#0F172A] mb-1">Deskripsi</label>
                    <textarea id="add-deskripsi" name="Deskripsi" rows="3" placeholder="Tuliskan deskripsi profil kelas"
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-add-profil')" class="min-h-[42px] px-4 py-2 rounded-xl text-xs font-bold text-[#475569] bg-[#F8FAFC] hover:bg-slate-200 border border-slate-200 transition-colors">Batal</button>
                    <button type="submit" class="min-h-[42px] px-5 py-2 rounded-xl text-xs font-bold bg-[#1D4ED8] hover:bg-[#1E40AF] text-white transition-colors">Simpan Kelas</button>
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
</script>
@endsection
