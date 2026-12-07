@extends('layouts.app')

@section('title', 'Data Mahasiswa - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4 border-b border-slate-200 pb-5">
        <div>
            <p class="text-xs font-bold text-[#0369A1]">
                Direktori Akademik &bull; Kelompok 4
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] mt-1 tracking-tight">
                Data Mahasiswa Kelas
            </h1>
            <p class="text-xs sm:text-sm text-[#475569] mt-0.5">
                Daftar mahasiswa aktif Program Studi D-III Sistem Informasi POLSUB beserta status kontak dan berkas
            </p>
        </div>

        @if($isAdmin)
        <div class="flex items-center gap-2">
            <button type="button" onclick="openModal('modal-add-mhs')"
                    class="w-full sm:w-auto min-h-[42px] px-4 py-2 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold shadow-xs transition-colors inline-flex items-center justify-center space-x-2">
                <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                <span>Tambah Mahasiswa</span>
            </button>
        </div>
        @endif
    </div>

    {{-- Quick Stats Ledger --}}
    <div class="bg-white rounded-2xl border border-slate-200 grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 overflow-hidden">
        <div class="p-4 sm:p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Total Siswa</span>
            <span class="text-2xl font-extrabold text-[#0F172A] mt-1 block tabular-nums">{{ $stats['total'] }}</span>
        </div>
        <div class="p-4 sm:p-5 border-l border-slate-200 sm:border-l-0">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Pengurus</span>
            <span class="text-2xl font-extrabold text-[#B45309] mt-1 block tabular-nums">{{ $stats['pengurus'] }}</span>
        </div>
        <div class="p-4 sm:p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Laki-laki</span>
            <span class="text-2xl font-extrabold text-[#0369A1] mt-1 block tabular-nums">{{ $stats['laki_laki'] }}</span>
        </div>
        <div class="p-4 sm:p-5 border-l border-slate-200 sm:border-l-0">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Perempuan</span>
            <span class="text-2xl font-extrabold text-[#1D4ED8] mt-1 block tabular-nums">{{ $stats['perempuan'] }}</span>
        </div>
    </div>

    {{-- Search & Filter Form --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5">
        <form action="{{ route('mahasiswa.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-5">
                <label for="filter-q" class="block text-xs font-bold text-[#0F172A] mb-1">Cari Mahasiswa</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#475569]">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    </span>
                    <input type="text" id="filter-q" name="q" value="{{ $search }}" placeholder="Ketik NIM, nama, atau jabatan..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-medium text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                </div>
            </div>

            <div class="sm:col-span-3">
                <label for="filter-kelas" class="block text-xs font-bold text-[#0F172A] mb-1">Kelas</label>
                <select id="filter-kelas" name="kelas" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-[#0F172A] bg-white focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    <option value="">Semua Kelas</option>
                    @foreach($daftarKelas as $kls)
                        <option value="{{ $kls->ID_Kelas }}" {{ $kelasId == $kls->ID_Kelas ? 'selected' : '' }}>
                            {{ $kls->Nama_Kelas }} ({{ $kls->Angkatan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="filter-jabatan" class="block text-xs font-bold text-[#0F172A] mb-1">Peran</label>
                <select id="filter-jabatan" name="jabatan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-[#0F172A] bg-white focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    <option value="">Semua Peran</option>
                    @foreach($daftarJabatan as $jab)
                        <option value="{{ $jab->ID_Jabatan }}" {{ $jabatanId == $jab->ID_Jabatan ? 'selected' : '' }}>
                            {{ $jab->Nama_Jabatan }}
                        </option>
                    @endforeach
                    <option value="anggota" {{ $jabatanId === 'anggota' ? 'selected' : '' }}>Anggota</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 min-h-[42px] px-4 py-2 rounded-xl bg-[#0369A1] hover:bg-[#075985] text-white font-bold text-xs transition-colors inline-flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-filter" aria-hidden="true"></i>
                    <span>Terapkan</span>
                </button>
                @if($search !== '' || $kelasId || $jabatanId)
                    <a href="{{ route('mahasiswa.index') }}" class="min-h-[42px] inline-flex items-center justify-center px-3 py-2 rounded-xl bg-[#DBEAFE] hover:bg-[#BFDBFE] text-[#1E3A8A] font-bold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Notifikasi jika filter tidak menemukan data --}}
    @if($notFound)
    <div role="status" class="p-6 sm:p-8 rounded-2xl bg-[#FEF3C7] border border-[#FDE68A] text-center">
        <p class="text-[11px] font-bold uppercase tracking-wider text-[#92400E] mb-1">Hasil Filter Kosong</p>
        <h2 class="text-base font-extrabold text-[#0F172A]">Data mahasiswa tidak ditemukan</h2>
        <p class="text-xs sm:text-sm text-[#92400E] mt-1 max-w-md mx-auto">
            Tidak ada data yang cocok dengan filter atau kata kunci pencarian saat ini. Atur ulang filter untuk melihat semua anggota kelas.
        </p>
        <div class="mt-4">
            <a href="{{ route('mahasiswa.index') }}" class="min-h-[40px] px-4 py-2 bg-[#B45309] hover:bg-[#92400E] text-white rounded-xl text-xs font-bold inline-flex items-center transition-colors">
                Tampilkan Semua Mahasiswa
            </a>
        </div>
    </div>
    @endif

    {{-- 1. TAMPILAN DESKTOP: TABEL --}}
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-[#F8FAFC] text-[#475569] text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-5">Mahasiswa</th>
                        <th class="py-3.5 px-4">NIM</th>
                        <th class="py-3.5 px-4">Kelas &amp; Gender</th>
                        <th class="py-3.5 px-4">Jabatan</th>
                        <th class="py-3.5 px-4">Kontak &amp; Berkas</th>
                        <th class="py-3.5 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @forelse($daftarMahasiswa as $mhs)
                    @php
                        $jabatanNama = $mhs->pengurus?->jabatan?->Nama_Jabatan ?? 'Anggota';
                        $emailMhs    = $mhs->pengurus?->Email ?? $mhs->Email ?? '-';
                        $noHpMhs     = $mhs->pengurus?->No_WhatsApp ?? $mhs->No_HP ?? '';
                        $editPayload = [
                            'nim'             => $mhs->NIM,
                            'nama'            => $mhs->Nama_Mahasiswa,
                            'id_kelas'        => $mhs->ID_Kelas,
                            'kelas_nama'      => $mhs->kelas ? ($mhs->kelas->Nama_Kelas . ' (' . $mhs->kelas->Angkatan . ')') : $mhs->ID_Kelas,
                            'id_jabatan'      => $mhs->pengurus?->ID_Jabatan ?? '',
                            'gender'          => $mhs->Gender ?? 'Laki-laki',
                            'tanggal_lahir'   => $mhs->Tanggal_Lahir ? $mhs->Tanggal_Lahir->format('Y-m-d') : '',
                            'email'           => $emailMhs === '-' ? '' : $emailMhs,
                            'no_hp'           => $noHpMhs,
                            'alamat_domisili' => $mhs->Alamat_Domisili ?? '',
                            'foto_url'        => $mhs->foto_url,
                            'cv_url'          => $mhs->cv_url,
                        ];
                    @endphp
                    <tr class="hover:bg-[#F8FAFC] transition-colors">
                        <td class="py-3.5 px-5">
                            <div class="flex items-center space-x-3">
                                @if($mhs->foto_url)
                                    <img src="{{ $mhs->foto_url }}" alt="{{ $mhs->Nama_Mahasiswa }}" width="38" height="38"
                                         class="w-9 h-9 rounded-xl object-cover border border-[#BFDBFE] shrink-0">
                                @else
                                    <div class="w-9 h-9 rounded-xl bg-[#DBEAFE] border border-[#BFDBFE] text-[#1E3A8A] font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($mhs->Nama_Mahasiswa, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <a href="{{ route('mahasiswa.show', $mhs->NIM) }}" class="font-bold text-[#0F172A] hover:text-[#1D4ED8] hover:underline leading-snug block truncate">
                                        {{ $mhs->Nama_Mahasiswa }}
                                    </a>
                                    <span class="text-xs text-[#475569] block truncate">{{ $emailMhs }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 font-mono font-bold text-[#0F172A] whitespace-nowrap tabular-nums">{{ $mhs->NIM }}</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-semibold text-[#0F172A] block text-xs">{{ $mhs->kelas?->Nama_Kelas ?? $mhs->ID_Kelas }}</span>
                            <span class="text-[11px] text-[#475569]">{{ $mhs->Gender ?? 'Laki-laki' }}</span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @php $jabLower = strtolower($jabatanNama); @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold
                                {{ str_contains($jabLower, 'ketua') && !str_contains($jabLower, 'wakil') ? 'bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A]' : '' }}
                                {{ str_contains($jabLower, 'wakil') ? 'bg-[#DBEAFE] text-[#1D4ED8] border border-[#BFDBFE]' : '' }}
                                {{ str_contains($jabLower, 'sekretaris') || str_contains($jabLower, 'bendahara') ? 'bg-[#DBEAFE] text-[#0369A1] border border-[#BFDBFE]' : '' }}
                                {{ $jabLower === 'anggota' ? 'bg-[#F8FAFC] text-[#475569] border border-slate-200' : '' }}
                            ">
                                {{ $jabatanNama }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-xs">
                            <span class="font-mono text-[#0F172A] block">{{ $noHpMhs ?: '-' }}</span>
                            <div class="flex items-center gap-1.5 mt-0.5 text-[10px] font-bold">
                                <span class="{{ $mhs->foto_url ? 'text-[#0369A1]' : 'text-[#475569]' }}">
                                    {{ $mhs->foto_url ? 'Foto Ada' : 'Belum Foto' }}
                                </span>
                                <span aria-hidden="true" class="text-slate-300">&bull;</span>
                                <span class="{{ $mhs->cv_url ? 'text-[#1D4ED8]' : 'text-[#475569]' }}">
                                    {{ $mhs->cv_url ? 'CV Tersedia' : 'Belum CV' }}
                                </span>
                            </div>
                        </td>
                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                            <div class="inline-flex items-center space-x-2">
                                <a href="{{ route('mahasiswa.show', $mhs->NIM) }}"
                                   class="min-h-[36px] px-3 py-1.5 rounded-xl bg-[#DBEAFE] hover:bg-[#BFDBFE] text-[#1E3A8A] text-xs font-bold transition-colors inline-flex items-center space-x-1.5">
                                    <i class="fa-solid fa-eye text-[11px]" aria-hidden="true"></i>
                                    <span>Detail</span>
                                </a>

                                @if($isAdmin)
                                    <button type="button" onclick='editMahasiswa(@json($editPayload))'
                                            aria-label="Edit data {{ $mhs->Nama_Mahasiswa }}" title="Edit Data"
                                            class="min-w-[36px] min-h-[36px] p-2 rounded-xl bg-[#F8FAFC] hover:bg-[#DBEAFE] border border-slate-200 text-[#0369A1] text-xs font-bold transition-colors inline-flex items-center justify-center">
                                        <i class="fa-solid fa-pen text-[11px]" aria-hidden="true"></i>
                                    </button>

                                    <form action="{{ route('mahasiswa.destroy', $mhs->NIM) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa {{ addslashes($mhs->Nama_Mahasiswa) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus data {{ $mhs->Nama_Mahasiswa }}" title="Hapus Data"
                                                class="min-w-[36px] min-h-[36px] p-2 rounded-xl bg-[#FEF3C7] hover:bg-[#FDE68A] border border-[#FDE68A] text-[#92400E] text-xs font-bold transition-colors inline-flex items-center justify-center">
                                            <i class="fa-solid fa-trash-can text-[11px]" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 px-4 text-center text-[#475569]">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#0369A1] mb-1">Direktori Kosong</p>
                            <h3 class="text-sm font-bold text-[#0F172A]">Belum ada data mahasiswa</h3>
                            <p class="text-xs text-[#475569] mt-1 max-w-sm mx-auto">
                                Direktori mahasiswa saat ini masih kosong. Tambahkan data mahasiswa pertama agar muncul di tabel ini.
                            </p>
                            @if($isAdmin)
                            <div class="mt-4">
                                <button type="button" onclick="openModal('modal-add-mhs')"
                                        class="min-h-[42px] px-4 py-2 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white font-bold text-xs transition-colors">
                                    + Tambah Mahasiswa Pertama
                                </button>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100 bg-[#F8FAFC] text-xs text-[#475569] flex flex-wrap justify-between items-center gap-2">
            <span>Total: <strong class="text-[#0F172A] tabular-nums">{{ $daftarMahasiswa->total() }}</strong> data mahasiswa</span>
            <a href="{{ route('laporan-kelas.index', ['jenis' => 'mahasiswa', 'kelas' => $kelasId, 'jabatan' => $jabatanId]) }}"
               class="font-bold text-[#0369A1] hover:text-[#1D4ED8] hover:underline">
                Buka Laporan &amp; Ekspor Data
            </a>
        </div>
    </div>

    {{-- 2. TAMPILAN MOBILE CARD --}}
    <div class="md:hidden space-y-3">
        @forelse($daftarMahasiswa as $mhs)
        @php
            $jabatanNama = $mhs->pengurus?->jabatan?->Nama_Jabatan ?? 'Anggota';
            $emailMhs    = $mhs->pengurus?->Email ?? $mhs->Email ?? '';
            $noHpMhs     = $mhs->pengurus?->No_WhatsApp ?? $mhs->No_HP ?? '';
            $editPayload = [
                'nim'             => $mhs->NIM,
                'nama'            => $mhs->Nama_Mahasiswa,
                'id_kelas'        => $mhs->ID_Kelas,
                'kelas_nama'      => $mhs->kelas ? ($mhs->kelas->Nama_Kelas . ' (' . $mhs->kelas->Angkatan . ')') : $mhs->ID_Kelas,
                'id_jabatan'      => $mhs->pengurus?->ID_Jabatan ?? '',
                'gender'          => $mhs->Gender ?? 'Laki-laki',
                'tanggal_lahir'   => $mhs->Tanggal_Lahir ? $mhs->Tanggal_Lahir->format('Y-m-d') : '',
                'email'           => $emailMhs,
                'no_hp'           => $noHpMhs,
                'alamat_domisili' => $mhs->Alamat_Domisili ?? '',
                'foto_url'        => $mhs->foto_url,
                'cv_url'          => $mhs->cv_url,
            ];
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200 p-4 space-y-3">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center space-x-3 min-w-0">
                    @if($mhs->foto_url)
                        <img src="{{ $mhs->foto_url }}" alt="{{ $mhs->Nama_Mahasiswa }}" width="44" height="44"
                             class="w-11 h-11 rounded-xl object-cover border border-[#BFDBFE] shrink-0">
                    @else
                        <div class="w-11 h-11 rounded-xl bg-[#DBEAFE] border border-[#BFDBFE] text-[#1E3A8A] font-bold text-sm flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($mhs->Nama_Mahasiswa, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h3 class="font-bold text-[#0F172A] text-sm truncate leading-snug">{{ $mhs->Nama_Mahasiswa }}</h3>
                        <span class="text-xs text-[#475569] font-mono block">{{ $mhs->NIM }} &bull; {{ $mhs->kelas?->Nama_Kelas ?? $mhs->ID_Kelas }}</span>
                    </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#DBEAFE] text-[#1E3A8A] shrink-0">
                    {{ $jabatanNama }}
                </span>
            </div>

            <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs text-[#475569]">
                <span>{{ $mhs->Gender ?? 'Laki-laki' }} &bull; {{ $mhs->cv_url ? 'CV Tersedia' : 'Belum CV' }}</span>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('mahasiswa.show', $mhs->NIM) }}"
                       class="min-h-[38px] inline-flex items-center px-3.5 py-1.5 rounded-xl bg-[#DBEAFE] text-[#1E3A8A] font-bold text-xs">Detail</a>
                    @if($isAdmin)
                        <button type="button" onclick='editMahasiswa(@json($editPayload))'
                                aria-label="Edit {{ $mhs->Nama_Mahasiswa }}"
                                class="min-w-[38px] min-h-[38px] p-2 rounded-xl bg-[#F8FAFC] border border-slate-200 text-[#0369A1] text-xs inline-flex items-center justify-center">
                            <i class="fa-solid fa-pen" aria-hidden="true"></i>
                        </button>
                        <form action="{{ route('mahasiswa.destroy', $mhs->NIM) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus {{ addslashes($mhs->Nama_Mahasiswa) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Hapus {{ $mhs->Nama_Mahasiswa }}"
                                    class="min-w-[38px] min-h-[38px] p-2 rounded-xl bg-[#FEF3C7] border border-[#FDE68A] text-[#92400E] text-xs inline-flex items-center justify-center">
                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        @endforelse
    </div>

    @if($daftarMahasiswa->hasPages())
        <div>{{ $daftarMahasiswa->links() }}</div>
    @endif

</div>

@if($isAdmin)
{{-- MODAL TAMBAH MAHASISWA --}}
<div id="modal-add-mhs" role="dialog" aria-modal="true" aria-labelledby="modal-add-mhs-title" aria-hidden="true"
     class="fixed inset-0 z-50 bg-[#0F172A]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-5 sm:p-7 shadow-xl relative max-h-[90vh] overflow-y-auto border border-slate-200">
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4 sm:mb-5">
            <h3 id="modal-add-mhs-title" class="text-base sm:text-lg font-extrabold text-[#0F172A]">Tambah Mahasiswa Baru</h3>
            <button type="button" onclick="closeModal('modal-add-mhs')" aria-label="Tutup dialog"
                    class="min-w-[40px] min-h-[40px] rounded-xl text-[#475569] hover:text-[#0F172A] hover:bg-slate-100 text-xl flex items-center justify-center transition-colors">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="add-nim" class="block text-xs font-bold text-[#0F172A] mb-1">NIM</label>
                    <input type="text" id="add-nim" name="NIM" value="{{ old('NIM') }}" required placeholder="Contoh: 10112050"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono text-[#0F172A]">
                </div>
                <div>
                    <label for="add-gender" class="block text-xs font-bold text-[#0F172A] mb-1">Jenis Kelamin</label>
                    <select id="add-gender" name="Gender" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A] bg-white">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="add-nama" class="block text-xs font-bold text-[#0F172A] mb-1">Nama Lengkap Mahasiswa</label>
                <input type="text" id="add-nama" name="Nama_Mahasiswa" value="{{ old('Nama_Mahasiswa') }}" required placeholder="Masukkan nama lengkap"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-[#0F172A]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="add-kelas-display" class="block text-xs font-bold text-[#0F172A] mb-1">Kelas</label>
                    <input type="hidden" name="ID_Kelas" value="{{ $activeKelas?->ID_Kelas ?? '' }}">
                    <input type="text" id="add-kelas-display" readonly
                           value="{{ $activeKelas ? ($activeKelas->Nama_Kelas . ' (' . $activeKelas->Angkatan . ')') : 'Belum ada kelas terdaftar' }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFC] text-[#0F172A] font-semibold text-sm">
                </div>
                <div>
                    <label for="add-tgllahir" class="block text-xs font-bold text-[#0F172A] mb-1">Tanggal Lahir (Opsional)</label>
                    <input type="date" id="add-tgllahir" name="Tanggal_Lahir" value="{{ old('Tanggal_Lahir') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="add-jabatan" class="block text-xs font-bold text-[#0F172A] mb-1">Jabatan Awal</label>
                    <select id="add-jabatan" name="ID_Jabatan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A] bg-white">
                        <option value="">Anggota Biasa</option>
                        @foreach($daftarJabatan as $jab)
                            <option value="{{ $jab->ID_Jabatan }}">{{ $jab->Nama_Jabatan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="add-nohp" class="block text-xs font-bold text-[#0F172A] mb-1">No HP / WhatsApp</label>
                    <input type="text" id="add-nohp" name="No_WhatsApp" value="{{ old('No_WhatsApp') }}" placeholder="0812xxxxxxxx"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
                </div>
            </div>

            <div>
                <label for="add-email" class="block text-xs font-bold text-[#0F172A] mb-1">Email Mahasiswa</label>
                <input type="email" id="add-email" name="Email" value="{{ old('Email') }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
            </div>

            <div>
                <label for="add-alamat" class="block text-xs font-bold text-[#0F172A] mb-1">Alamat Domisili</label>
                <textarea id="add-alamat" name="Alamat_Domisili" rows="2" placeholder="Masukkan alamat domisili saat ini"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">{{ old('Alamat_Domisili') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="add-foto" class="block text-xs font-bold text-[#0F172A] mb-1">Foto Mahasiswa</label>
                    <input type="file" id="add-foto" name="Foto" accept="image/jpeg,image/png,image/webp"
                           class="w-full text-xs text-[#475569] file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#DBEAFE] file:text-[#1E3A8A] hover:file:bg-[#BFDBFE] border border-slate-300 rounded-xl p-1.5">
                    <span class="text-[11px] text-[#475569] block mt-1">JPG, PNG, WebP (Maks. 2 MB)</span>
                </div>
                <div>
                    <label for="add-cv" class="block text-xs font-bold text-[#0F172A] mb-1">Curriculum Vitae / CV (Opsional)</label>
                    <input type="file" id="add-cv" name="CV" accept=".pdf,.doc,.docx"
                           class="w-full text-xs text-[#475569] file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#DBEAFE] file:text-[#1E3A8A] hover:file:bg-[#BFDBFE] border border-slate-300 rounded-xl p-1.5">
                    <span class="text-[11px] text-[#475569] block mt-1">PDF, DOC, DOCX (Maks. 5 MB)</span>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row justify-end gap-2">
                <button type="button" onclick="closeModal('modal-add-mhs')" class="min-h-[42px] px-4 py-2 rounded-xl text-xs font-bold text-[#475569] bg-[#F8FAFC] hover:bg-slate-200 border border-slate-200 transition-colors">Batal</button>
                <button type="submit" class="min-h-[42px] px-5 py-2 rounded-xl text-xs font-bold bg-[#1D4ED8] hover:bg-[#1E40AF] text-white transition-colors">Simpan Mahasiswa</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT MAHASISWA --}}
<div id="modal-edit-mhs" role="dialog" aria-modal="true" aria-labelledby="modal-edit-mhs-title" aria-hidden="true"
     class="fixed inset-0 z-50 bg-[#0F172A]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-5 sm:p-7 shadow-xl relative max-h-[90vh] overflow-y-auto border border-slate-200">
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4 sm:mb-5">
            <h3 id="modal-edit-mhs-title" class="text-base sm:text-lg font-extrabold text-[#0F172A]">Edit Data Mahasiswa</h3>
            <button type="button" onclick="closeModal('modal-edit-mhs')" aria-label="Tutup dialog"
                    class="min-w-[40px] min-h-[40px] rounded-xl text-[#475569] hover:text-[#0F172A] hover:bg-slate-100 text-xl flex items-center justify-center transition-colors">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <form id="form-edit-mhs" action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit-nim" class="block text-xs font-bold text-[#0F172A] mb-1">NIM</label>
                    <input type="text" id="edit-nim" readonly class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFC] text-[#475569] text-sm font-mono">
                </div>
                <div>
                    <label for="edit-gender" class="block text-xs font-bold text-[#0F172A] mb-1">Jenis Kelamin</label>
                    <select id="edit-gender" name="Gender" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A] bg-white">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="edit-nama" class="block text-xs font-bold text-[#0F172A] mb-1">Nama Lengkap Mahasiswa</label>
                <input type="text" id="edit-nama" name="Nama_Mahasiswa" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-[#0F172A]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit-kelas-label" class="block text-xs font-bold text-[#0F172A] mb-1">Kelas</label>
                    <input type="hidden" id="edit-kelas" name="ID_Kelas">
                    <input type="text" id="edit-kelas-label" readonly
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFC] text-[#0F172A] font-semibold text-sm">
                </div>
                <div>
                    <label for="edit-tgllahir" class="block text-xs font-bold text-[#0F172A] mb-1">Tanggal Lahir</label>
                    <input type="date" id="edit-tgllahir" name="Tanggal_Lahir"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit-jabatan" class="block text-xs font-bold text-[#0F172A] mb-1">Jabatan</label>
                    <select id="edit-jabatan" name="ID_Jabatan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A] bg-white">
                        <option value="">Anggota Biasa</option>
                        @foreach($daftarJabatan as $jab)
                            <option value="{{ $jab->ID_Jabatan }}">{{ $jab->Nama_Jabatan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="edit-nohp" class="block text-xs font-bold text-[#0F172A] mb-1">No HP / WhatsApp</label>
                    <input type="text" id="edit-nohp" name="No_WhatsApp"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
                </div>
            </div>

            <div>
                <label for="edit-email" class="block text-xs font-bold text-[#0F172A] mb-1">Email Mahasiswa</label>
                <input type="email" id="edit-email" name="Email"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]">
            </div>

            <div>
                <label for="edit-alamat" class="block text-xs font-bold text-[#0F172A] mb-1">Alamat Domisili</label>
                <textarea id="edit-alamat" name="Alamat_Domisili" rows="2" placeholder="Masukkan alamat domisili saat ini"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-[#0F172A]"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit-foto" class="block text-xs font-bold text-[#0F172A] mb-1">Ganti Foto Mahasiswa</label>
                    <input type="file" id="edit-foto" name="Foto" accept="image/jpeg,image/png,image/webp"
                           class="w-full text-xs text-[#475569] file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#DBEAFE] file:text-[#1E3A8A] hover:file:bg-[#BFDBFE] border border-slate-300 rounded-xl p-1.5">
                    <span id="edit-foto-status" class="text-[11px] text-[#475569] block mt-1">Biarkan kosong jika tidak diganti</span>
                </div>
                <div>
                    <label for="edit-cv" class="block text-xs font-bold text-[#0F172A] mb-1">Ganti / Upload CV</label>
                    <input type="file" id="edit-cv" name="CV" accept=".pdf,.doc,.docx"
                           class="w-full text-xs text-[#475569] file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#DBEAFE] file:text-[#1E3A8A] hover:file:bg-[#BFDBFE] border border-slate-300 rounded-xl p-1.5">
                    <div id="edit-cv-status" class="text-[11px] text-[#475569] mt-1">PDF, DOC, DOCX (Maks. 5 MB)</div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row justify-end gap-2">
                <button type="button" onclick="closeModal('modal-edit-mhs')" class="min-h-[42px] px-4 py-2 rounded-xl text-xs font-bold text-[#475569] bg-[#F8FAFC] hover:bg-slate-200 border border-slate-200 transition-colors">Batal</button>
                <button type="submit" class="min-h-[42px] px-5 py-2 rounded-xl text-xs font-bold bg-[#1D4ED8] hover:bg-[#1E40AF] text-white transition-colors">Simpan Perubahan</button>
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

    function editMahasiswa(data) {
        document.getElementById('form-edit-mhs').action = "{{ url('/mahasiswa') }}/" + encodeURIComponent(data.nim);
        document.getElementById('edit-nim').value = data.nim || '';
        document.getElementById('edit-nama').value = data.nama || '';
        document.getElementById('edit-kelas').value = data.id_kelas || '';
        document.getElementById('edit-kelas-label').value = data.kelas_nama || data.id_kelas || '-';
        document.getElementById('edit-tgllahir').value = data.tanggal_lahir || '';
        document.getElementById('edit-jabatan').value = data.id_jabatan || '';
        document.getElementById('edit-nohp').value = data.no_hp || '';
        document.getElementById('edit-email').value = data.email || '';
        document.getElementById('edit-alamat').value = data.alamat_domisili || '';
        document.getElementById('edit-gender').value = data.gender || 'Laki-laki';

        const fotoStatus = document.getElementById('edit-foto-status');
        if (fotoStatus) {
            fotoStatus.textContent = data.foto_url
                ? 'Foto saat ini sudah tersimpan (kosongkan jika tidak diganti)'
                : 'Belum ada foto tersimpan (JPG, PNG, WebP maks. 2 MB)';
        }

        const cvStatus = document.getElementById('edit-cv-status');
        if (cvStatus) {
            cvStatus.textContent = '';
            if (data.cv_url) {
                const link = document.createElement('a');
                link.href = data.cv_url;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.className = 'text-[#1D4ED8] font-bold hover:underline';
                link.textContent = 'Lihat CV tersimpan';
                cvStatus.appendChild(link);
                cvStatus.appendChild(document.createTextNode(' (upload baru untuk mengganti)'));
            } else {
                cvStatus.textContent = 'PDF, DOC, DOCX (Maks. 5 MB)';
            }
        }

        openModal('modal-edit-mhs');
    }
</script>
@endsection
