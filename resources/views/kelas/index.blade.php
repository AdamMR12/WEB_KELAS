@extends('layouts.app')

@section('title', 'Profil Kelas - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4 border-b border-[#DCD7CE] pb-5">
        <div>
            <p class="text-xs font-semibold text-[#0F4C81]">
                Informasi Akademik &bull; {{ $activeKelas ? $activeKelas->Nama_Kelas : 'Web Kelas' }}
            </p>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#18181B] mt-1 tracking-tight">
                Profil dan Identitas Kelas
            </h1>
            <p class="text-xs sm:text-sm text-[#52525B] mt-1">
                Data resmi entitas kelas Program Studi {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi POLSUB' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($isAdmin)
                @if($hasProfile)
                    <button type="button" onclick="openModal('modal-edit-profil')"
                            class="min-h-[44px] px-4 py-2.5 rounded-md bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs font-semibold transition-colors inline-flex items-center space-x-2">
                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                        <span>Kelola Profil Kelas</span>
                    </button>
                    <button type="button" onclick="openModal('modal-delete-profil')"
                            class="min-h-[44px] px-3.5 py-2.5 rounded-md bg-[#FFF7ED] hover:bg-[#FFEDD5] text-[#9A3412] text-xs font-semibold border border-[#FED7AA] transition-colors inline-flex items-center space-x-1.5">
                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                        <span>Hapus</span>
                    </button>
                @endif
            @else
                <div class="text-xs text-[#52525B] bg-white px-3.5 py-2.5 rounded-md border border-[#DCD7CE] inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-lock text-[#0F4C81]" aria-hidden="true"></i>
                    <span>Mode Mahasiswa (Hanya Lihat)</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Tab Switcher jika lebih dari 1 kelas --}}
    @if($daftarKelas->count() > 1)
    <div class="bg-white rounded-lg border border-[#DCD7CE] p-3.5 flex flex-wrap items-center gap-2">
        <span class="text-xs font-bold text-[#52525B] mr-1">Pilih Kelas:</span>
        @foreach($daftarKelas as $kls)
            <a href="{{ route('kelas.index', ['kelas' => $kls->ID_Kelas]) }}"
               @if($activeKelas && $activeKelas->ID_Kelas === $kls->ID_Kelas) aria-current="page" @endif
               class="min-h-[40px] inline-flex items-center px-3.5 py-1.5 rounded-md text-xs font-semibold transition-colors {{ $activeKelas && $activeKelas->ID_Kelas === $kls->ID_Kelas ? 'bg-[#1E3A5F] text-white' : 'bg-[#EDEAE2] text-[#1E3A5F] hover:bg-[#DCD7CE]' }}">
                {{ $kls->Nama_Kelas }} ({{ $kls->Angkatan }})
            </a>
        @endforeach
    </div>
    @endif

    @if(!$hasProfile)
        {{-- EMPTY STATE --}}
        <div class="p-6 sm:p-12 rounded-lg bg-white border border-[#DCD7CE] text-center max-w-lg mx-auto my-6">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#9A3412] mb-2">Belum Terdaftar</p>
            <h2 class="font-serif text-xl font-bold text-[#18181B]">Profil kelas belum tersedia</h2>
            <p class="text-xs sm:text-sm text-[#52525B] mt-2 leading-relaxed">
                Data profil kelas belum diisi atau telah dihapus. Tambahkan data profil kelas agar mahasiswa dapat melihat informasi resmi kelas.
            </p>
            @if($isAdmin)
                <div class="mt-5">
                    <button type="button" onclick="openModal('modal-add-profil')"
                            class="min-h-[44px] px-5 py-2.5 rounded-md bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs font-semibold transition-colors">
                        + Tambah Profil Kelas
                    </button>
                </div>
            @endif
        </div>
    @else
        {{-- PROFIL KELAS --}}
        <div class="space-y-5">

            {{-- Dossier Masthead --}}
            <div class="rounded-lg bg-[#1E3A5F] border border-[#162D4A] text-white p-5 sm:p-7">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5 sm:gap-6">
                    <div class="max-w-xl">
                        <p class="text-xs font-semibold text-[#E2E8F0] mb-1.5">
                            Angkatan <span class="font-mono">{{ $activeKelas->Angkatan }}</span> &bull; Kode Kelas: <span class="font-mono">{{ $activeKelas->ID_Kelas }}</span>
                        </p>
                        <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-white">
                            {{ $activeKelas->Nama_Kelas }}
                        </h2>
                        <p class="text-xs sm:text-sm text-[#E2E8F0] mt-1 font-medium leading-relaxed">
                            {{ $activeKelas->Program_Studi }} &bull; {{ $activeKelas->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}
                        </p>
                    </div>

                    <div class="bg-[#162D4A] border border-white/15 p-4 sm:p-5 rounded-md min-w-0 sm:min-w-[235px]">
                        <span class="text-[11px] font-bold uppercase text-[#E2E8F0] block tracking-wider">Institusi</span>
                        <span class="font-serif text-base font-bold text-white block mt-0.5">{{ $activeKelas->Institusi ?? 'Politeknik Negeri Subang' }}</span>
                        <span class="text-xs text-[#E2E8F0] font-mono block mt-1.5 tabular-nums">
                            Total Terdaftar: {{ $activeKelas->mahasiswa_count }} Mahasiswa
                        </span>
                    </div>
                </div>
            </div>

            {{-- Specification Ledger --}}
            <div class="bg-white rounded-lg border border-[#DCD7CE] grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-[#E6E2D9]">
                <div class="p-5 sm:p-6">
                    <span class="text-[11px] font-bold uppercase text-[#52525B] tracking-wider block">Program Studi</span>
                    <h3 class="font-serif text-lg font-bold text-[#18181B] mt-1.5">{{ $activeKelas->Program_Studi }}</h3>
                    <p class="text-xs text-[#52525B] mt-1">{{ $activeKelas->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}</p>
                </div>

                <div class="p-5 sm:p-6">
                    <span class="text-[11px] font-bold uppercase text-[#52525B] tracking-wider block">Wali Dosen</span>
                    <h3 class="font-serif text-lg font-bold text-[#18181B] mt-1.5 leading-snug">
                        {{ $activeKelas->Dosen_Wali ?: 'Agin Sugiwa, M. Ak' }}
                    </h3>
                    <p class="text-xs text-[#52525B] mt-1">Dosen Pembimbing Akademik</p>
                </div>

                <div class="p-5 sm:p-6">
                    <span class="text-[11px] font-bold uppercase text-[#52525B] tracking-wider block">Kelas dan Tim Pengelola</span>
                    <h3 class="font-serif text-lg font-bold text-[#18181B] mt-1.5">
                        {{ $activeKelas->Nama_Kelas }}
                    </h3>
                    <p class="text-xs text-[#0F4C81] font-semibold mt-1">Kelompok 4 &bull; Struktur Kelas</p>
                </div>
            </div>

            {{-- Deskripsi Kelas --}}
            <div class="bg-white rounded-lg border border-[#DCD7CE] p-5 sm:p-7">
                <div class="pb-3 border-b border-[#E6E2D9] mb-4">
                    <h3 class="text-xs font-bold text-[#52525B] uppercase tracking-wider">Deskripsi dan Profil Kelas</h3>
                </div>
                <p class="text-sm text-[#3F3F46] leading-relaxed max-w-4xl">
                    {{ $activeKelas->Deskripsi ?: 'Kelas ' . $activeKelas->Nama_Kelas . ' merupakan wadah pembelajaran kolaboratif Program Studi ' . $activeKelas->Program_Studi . ' di ' . ($activeKelas->Institusi ?? 'Politeknik Negeri Subang') . '.' }}
                </p>
            </div>

        </div>
    @endif

</div>

@if($isAdmin)
    {{-- MODAL EDIT PROFIL --}}
    @if($hasProfile)
    <div id="modal-edit-profil" role="dialog" aria-modal="true" aria-labelledby="modal-edit-profil-title" aria-hidden="true"
         class="fixed inset-0 z-50 bg-[#18181B]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
        <div class="bg-white rounded-lg max-w-lg w-full p-5 sm:p-7 shadow-xl relative max-h-[90vh] overflow-y-auto border border-[#DCD7CE]">
            <div class="flex items-center justify-between pb-3.5 border-b border-[#E6E2D9] mb-4 sm:mb-5">
                <h3 id="modal-edit-profil-title" class="font-serif text-xl font-bold text-[#18181B]">Kelola Data Profil Kelas</h3>
                <button type="button" onclick="closeModal('modal-edit-profil')" aria-label="Tutup dialog"
                        class="min-w-[44px] min-h-[44px] rounded-md text-[#52525B] hover:text-[#18181B] hover:bg-[#EDEAE2] text-xl flex items-center justify-center transition-colors">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ route('kelas.update', $activeKelas->ID_Kelas) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit-nama-kelas" class="block text-xs font-bold text-[#18181B] mb-1">Nama Kelas</label>
                    <input type="text" id="edit-nama-kelas" name="Nama_Kelas" value="{{ old('Nama_Kelas', $activeKelas->Nama_Kelas) }}" required
                           class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm font-bold text-[#18181B]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-prodi" class="block text-xs font-bold text-[#18181B] mb-1">Program Studi</label>
                        <input type="text" id="edit-prodi" name="Program_Studi" value="{{ old('Program_Studi', $activeKelas->Program_Studi) }}" required
                               class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
                    </div>
                    <div>
                        <label for="edit-jurusan" class="block text-xs font-bold text-[#18181B] mb-1">Jurusan</label>
                        <input type="text" id="edit-jurusan" name="Jurusan" value="{{ old('Jurusan', $activeKelas->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer') }}"
                               class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-institusi" class="block text-xs font-bold text-[#18181B] mb-1">Institusi / Kampus</label>
                        <input type="text" id="edit-institusi" name="Institusi" value="{{ old('Institusi', $activeKelas->Institusi ?? 'Politeknik Negeri Subang') }}"
                               class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
                    </div>
                    <div>
                        <label for="edit-angkatan" class="block text-xs font-bold text-[#18181B] mb-1">Angkatan</label>
                        <input type="number" id="edit-angkatan" name="Angkatan" value="{{ old('Angkatan', $activeKelas->Angkatan) }}" required
                               class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm font-mono text-[#18181B]">
                    </div>
                </div>

                <div>
                    <label for="edit-dosen-wali" class="block text-xs font-bold text-[#18181B] mb-1">Wali Dosen</label>
                    <input type="text" id="edit-dosen-wali" name="Dosen_Wali" value="{{ old('Dosen_Wali', $activeKelas->Dosen_Wali ?? 'Agin Sugiwa, M. Ak') }}"
                           class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
                </div>

                <div>
                    <label for="edit-deskripsi" class="block text-xs font-bold text-[#18181B] mb-1">Deskripsi Profil Kelas</label>
                    <textarea id="edit-deskripsi" name="Deskripsi" rows="3" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">{{ old('Deskripsi', $activeKelas->Deskripsi) }}</textarea>
                </div>

                <div class="pt-3 border-t border-[#E6E2D9] flex flex-col sm:flex-row justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-edit-profil')" class="min-h-[44px] px-4 py-2.5 rounded-md text-xs font-semibold text-[#52525B] bg-[#FAF8F4] hover:bg-[#EDEAE2] border border-[#DCD7CE] transition-colors">Batal</button>
                    <button type="submit" class="min-h-[44px] px-5 py-2.5 rounded-md text-xs font-semibold bg-[#1E3A5F] hover:bg-[#162D4A] text-white transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL HAPUS PROFIL --}}
    <div id="modal-delete-profil" role="dialog" aria-modal="true" aria-labelledby="modal-delete-profil-title" aria-hidden="true"
         class="fixed inset-0 z-50 bg-[#18181B]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
        <div class="bg-white rounded-lg max-w-sm w-full p-5 sm:p-6 shadow-xl text-center border border-[#DCD7CE]">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#9A3412] mb-2">Konfirmasi Hapus</p>
            <h3 id="modal-delete-profil-title" class="font-serif text-lg font-bold text-[#18181B]">Hapus Profil Kelas</h3>
            <p class="text-xs sm:text-sm text-[#52525B] mt-2">
                Yakin ingin menghapus kelas <strong>{{ $activeKelas->Nama_Kelas }}</strong>? Data mahasiswa di kelas ini juga akan ikut terhapus.
            </p>
            <div class="mt-5 flex flex-col sm:flex-row justify-center gap-2">
                <button type="button" onclick="closeModal('modal-delete-profil')" class="min-h-[44px] px-4 py-2.5 rounded-md text-xs font-semibold text-[#52525B] bg-[#FAF8F4] hover:bg-[#EDEAE2] border border-[#DCD7CE] transition-colors">Batal</button>
                <form action="{{ route('kelas.destroy', $activeKelas->ID_Kelas) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full min-h-[44px] px-4 py-2.5 rounded-md text-xs font-semibold bg-[#9A3412] hover:bg-[#7C2D12] text-white transition-colors">Ya, Hapus Data</button>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- MODAL TAMBAH PROFIL KELAS --}}
    <div id="modal-add-profil" role="dialog" aria-modal="true" aria-labelledby="modal-add-profil-title" aria-hidden="true"
         class="fixed inset-0 z-50 bg-[#18181B]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
        <div class="bg-white rounded-lg max-w-lg w-full p-5 sm:p-7 shadow-xl relative max-h-[90vh] overflow-y-auto border border-[#DCD7CE]">
            <div class="flex items-center justify-between pb-3.5 border-b border-[#E6E2D9] mb-4 sm:mb-5">
                <h3 id="modal-add-profil-title" class="font-serif text-xl font-bold text-[#18181B]">Tambah Profil Kelas Baru</h3>
                <button type="button" onclick="closeModal('modal-add-profil')" aria-label="Tutup dialog"
                        class="min-w-[44px] min-h-[44px] rounded-md text-[#52525B] hover:text-[#18181B] hover:bg-[#EDEAE2] text-xl flex items-center justify-center transition-colors">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ route('kelas.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="add-id-kelas" class="block text-xs font-bold text-[#18181B] mb-1">ID Kelas (Opsional)</label>
                        <input type="text" id="add-id-kelas" name="ID_Kelas" placeholder="Contoh: K002"
                               class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm font-mono text-[#18181B]">
                    </div>
                    <div>
                        <label for="add-angkatan" class="block text-xs font-bold text-[#18181B] mb-1">Angkatan</label>
                        <input type="number" id="add-angkatan" name="Angkatan" value="{{ date('Y') }}" required
                               class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm font-mono text-[#18181B]">
                    </div>
                </div>

                <div>
                    <label for="add-nama-kelas" class="block text-xs font-bold text-[#18181B] mb-1">Nama Kelas</label>
                    <input type="text" id="add-nama-kelas" name="Nama_Kelas" placeholder="Masukkan nama kelas" required
                           class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm font-bold text-[#18181B]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="add-prodi" class="block text-xs font-bold text-[#18181B] mb-1">Program Studi</label>
                        <input type="text" id="add-prodi" name="Program_Studi" value="D-III Sistem Informasi" required
                               class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
                    </div>
                    <div>
                        <label for="add-jurusan" class="block text-xs font-bold text-[#18181B] mb-1">Jurusan</label>
                        <input type="text" id="add-jurusan" name="Jurusan" value="Jurusan Teknologi Informasi dan Komputer"
                               class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
                    </div>
                </div>

                <div>
                    <label for="add-institusi" class="block text-xs font-bold text-[#18181B] mb-1">Institusi / Kampus</label>
                    <input type="text" id="add-institusi" name="Institusi" value="Politeknik Negeri Subang"
                           class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
                </div>

                <div>
                    <label for="add-dosen-wali" class="block text-xs font-bold text-[#18181B] mb-1">Wali Dosen</label>
                    <input type="text" id="add-dosen-wali" name="Dosen_Wali" value="Agin Sugiwa, M. Ak"
                           class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
                </div>

                <div>
                    <label for="add-deskripsi" class="block text-xs font-bold text-[#18181B] mb-1">Deskripsi</label>
                    <textarea id="add-deskripsi" name="Deskripsi" rows="3" placeholder="Tuliskan deskripsi profil kelas"
                              class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]"></textarea>
                </div>

                <div class="pt-3 border-t border-[#E6E2D9] flex flex-col sm:flex-row justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-add-profil')" class="min-h-[44px] px-4 py-2.5 rounded-md text-xs font-semibold text-[#52525B] bg-[#FAF8F4] hover:bg-[#EDEAE2] border border-[#DCD7CE] transition-colors">Batal</button>
                    <button type="submit" class="min-h-[44px] px-5 py-2.5 rounded-md text-xs font-semibold bg-[#1E3A5F] hover:bg-[#162D4A] text-white transition-colors">Simpan Kelas</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
