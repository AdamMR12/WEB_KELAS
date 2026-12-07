@extends('layouts.app')

@section('title', 'Data Mahasiswa - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4 border-b border-[#DCD7CE] pb-5">
        <div>
            <p class="text-xs font-semibold text-[#0F4C81]">
                Direktori Akademik &bull; Kelompok 4
            </p>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#18181B] mt-1 tracking-tight">
                Data Mahasiswa Kelas
            </h1>
            <p class="text-xs sm:text-sm text-[#52525B] mt-1">
                Daftar mahasiswa aktif Program Studi D-III Sistem Informasi POLSUB
            </p>
        </div>

        @if($isAdmin)
        <div class="flex items-center gap-2">
            <button type="button" onclick="openModal('modal-add-mhs')"
                    class="w-full sm:w-auto min-h-[44px] px-4 py-2.5 rounded-md bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs font-semibold transition-colors inline-flex items-center justify-center space-x-2">
                <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                <span>Tambah Mahasiswa</span>
            </button>
        </div>
        @endif
    </div>

    {{-- Quick Stats Ledger --}}
    <div class="bg-white rounded-lg border border-[#DCD7CE] grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#E6E2D9]">
        <div class="p-4 sm:p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block">Total Siswa</span>
            <span class="font-serif text-2xl sm:text-3xl font-bold text-[#18181B] mt-1 block tabular-nums">{{ $stats['total'] }}</span>
        </div>
        <div class="p-4 sm:p-5 border-l border-[#E6E2D9] sm:border-l-0">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block">Pengurus</span>
            <span class="font-serif text-2xl sm:text-3xl font-bold text-[#9A3412] mt-1 block tabular-nums">{{ $stats['pengurus'] }}</span>
        </div>
        <div class="p-4 sm:p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block">Laki-laki</span>
            <span class="font-serif text-2xl sm:text-3xl font-bold text-[#0F4C81] mt-1 block tabular-nums">{{ $stats['laki_laki'] }}</span>
        </div>
        <div class="p-4 sm:p-5 border-l border-[#E6E2D9] sm:border-l-0">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block">Perempuan</span>
            <span class="font-serif text-2xl sm:text-3xl font-bold text-[#1E3A5F] mt-1 block tabular-nums">{{ $stats['perempuan'] }}</span>
        </div>
    </div>

    {{-- Search & Filter Form --}}
    <div class="bg-white rounded-lg border border-[#DCD7CE] p-4 sm:p-5">
        <form action="{{ route('mahasiswa.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-5">
                <label for="filter-q" class="block text-xs font-bold text-[#18181B] mb-1">Cari Mahasiswa</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#52525B]">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    </span>
                    <input type="text" id="filter-q" name="q" value="{{ $search }}" placeholder="Ketik NIM, nama, atau jabatan..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-md border border-[#DCD7CE] text-xs sm:text-sm font-medium text-[#18181B]">
                </div>
            </div>

            <div class="sm:col-span-3">
                <label for="filter-kelas" class="block text-xs font-bold text-[#18181B] mb-1">Kelas</label>
                <select id="filter-kelas" name="kelas" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-xs sm:text-sm text-[#18181B] bg-white">
                    <option value="">Semua Kelas</option>
                    @foreach($daftarKelas as $kls)
                        <option value="{{ $kls->ID_Kelas }}" {{ $kelasId == $kls->ID_Kelas ? 'selected' : '' }}>
                            {{ $kls->Nama_Kelas }} ({{ $kls->Angkatan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="filter-jabatan" class="block text-xs font-bold text-[#18181B] mb-1">Peran</label>
                <select id="filter-jabatan" name="jabatan" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-xs sm:text-sm text-[#18181B] bg-white">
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
                <button type="submit" class="flex-1 min-h-[44px] px-4 py-2.5 rounded-md bg-[#0F4C81] hover:bg-[#0B3961] text-white font-semibold text-xs transition-colors inline-flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-filter" aria-hidden="true"></i>
                    <span>Terapkan</span>
                </button>
                @if($search !== '' || $kelasId || $jabatanId)
                    <a href="{{ route('mahasiswa.index') }}" class="min-h-[44px] inline-flex items-center justify-center px-3 py-2.5 rounded-md bg-[#EDEAE2] hover:bg-[#DCD7CE] text-[#1E3A5F] font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Notifikasi jika filter tidak menemukan data --}}
    @if($notFound)
    <div role="status" class="p-6 sm:p-8 rounded-lg bg-[#FFF7ED] border border-[#FED7AA] text-center">
        <p class="text-[11px] font-bold uppercase tracking-wider text-[#9A3412] mb-1">Hasil Filter Kosong</p>
        <h2 class="font-serif text-lg font-bold text-[#18181B]">Data mahasiswa tidak ditemukan</h2>
        <p class="text-xs sm:text-sm text-[#9A3412] mt-1 max-w-md mx-auto">
            Tidak ada data yang cocok dengan filter atau kata kunci pencarian saat ini. Atur ulang filter untuk melihat semua anggota kelas.
        </p>
        <div class="mt-4">
            <a href="{{ route('mahasiswa.index') }}" class="min-h-[44px] px-4 py-2.5 bg-[#9A3412] hover:bg-[#7C2D12] text-white rounded-md text-xs font-semibold inline-flex items-center transition-colors">
                Tampilkan Semua Mahasiswa
            </a>
        </div>
    </div>
    @endif

    {{-- 1. TAMPILAN DESKTOP: TABEL --}}
    <div class="hidden md:block bg-white rounded-lg border border-[#DCD7CE] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#DCD7CE] bg-[#EFECE6] text-[#52525B] text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-6">Mahasiswa</th>
                        <th class="py-3.5 px-6">NIM</th>
                        <th class="py-3.5 px-6">Kelas</th>
                        <th class="py-3.5 px-6">Jabatan</th>
                        <th class="py-3.5 px-6">Gender</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6E2D9] text-xs sm:text-sm">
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
                    <tr class="hover:bg-[#FAF8F4] transition-colors">
                        <td class="py-3.5 px-6">
                            <div class="flex items-center space-x-3">
                                @if($mhs->foto_url)
                                    <img src="{{ $mhs->foto_url }}" alt="{{ $mhs->Nama_Mahasiswa }}" width="36" height="36"
                                         class="w-9 h-9 rounded-md object-cover border border-[#DCD7CE] shrink-0">
                                @else
                                    <div class="w-9 h-9 rounded-md bg-[#1E3A5F] text-white font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($mhs->Nama_Mahasiswa, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-bold text-[#18181B] leading-snug">{{ $mhs->Nama_Mahasiswa }}</p>
                                    <span class="text-xs text-[#52525B]">{{ $emailMhs }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-6 font-mono font-bold text-[#18181B] whitespace-nowrap tabular-nums">{{ $mhs->NIM }}</td>
                        <td class="py-3.5 px-6">
                            <span class="px-2.5 py-1 rounded-md text-xs bg-[#FAF8F4] border border-[#DCD7CE] font-semibold text-[#18181B]">
                                {{ $mhs->kelas?->Nama_Kelas ?? $mhs->ID_Kelas }}
                            </span>
                        </td>
                        <td class="py-3.5 px-6">
                            @php $jabLower = strtolower($jabatanNama); @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold
                                {{ str_contains($jabLower, 'ketua') && !str_contains($jabLower, 'wakil') ? 'bg-[#FFF7ED] text-[#9A3412] border border-[#FED7AA]' : '' }}
                                {{ str_contains($jabLower, 'wakil') ? 'bg-[#1E3A5F] text-white' : '' }}
                                {{ str_contains($jabLower, 'sekretaris') || str_contains($jabLower, 'bendahara') ? 'bg-[#EDEAE2] text-[#1E3A5F] border border-[#DCD7CE]' : '' }}
                                {{ $jabLower === 'anggota' ? 'bg-[#FAF8F4] text-[#52525B] border border-[#E6E2D9]' : '' }}
                            ">
                                {{ $jabatanNama }}
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-xs text-[#52525B] whitespace-nowrap">{{ $mhs->Gender ?? 'Laki-laki' }}</td>
                        <td class="py-3.5 px-6 text-center whitespace-nowrap">
                            <div class="inline-flex items-center space-x-2">
                                <a href="{{ route('mahasiswa.show', $mhs->NIM) }}"
                                   class="min-h-[36px] px-3 py-1.5 rounded-md bg-[#EDEAE2] hover:bg-[#DCD7CE] text-[#1E3A5F] text-xs font-semibold transition-colors inline-flex items-center space-x-1.5">
                                    <i class="fa-solid fa-eye text-[11px]" aria-hidden="true"></i>
                                    <span>Detail</span>
                                </a>

                                @if($isAdmin)
                                    <button type="button" onclick='editMahasiswa(@json($editPayload))'
                                            aria-label="Edit data {{ $mhs->Nama_Mahasiswa }}" title="Edit Data"
                                            class="min-w-[36px] min-h-[36px] p-2 rounded-md bg-white hover:bg-[#EDEAE2] border border-[#DCD7CE] text-[#0F4C81] text-xs font-bold transition-colors inline-flex items-center justify-center">
                                        <i class="fa-solid fa-pen text-[11px]" aria-hidden="true"></i>
                                    </button>

                                    <form action="{{ route('mahasiswa.destroy', $mhs->NIM) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa {{ addslashes($mhs->Nama_Mahasiswa) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus data {{ $mhs->Nama_Mahasiswa }}" title="Hapus Data"
                                                class="min-w-[36px] min-h-[36px] p-2 rounded-md bg-[#FFF7ED] hover:bg-[#FFEDD5] border border-[#FED7AA] text-[#9A3412] text-xs font-bold transition-colors inline-flex items-center justify-center">
                                            <i class="fa-solid fa-trash-can text-[11px]" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 px-4 text-center text-[#52525B]">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#0F4C81] mb-1">Direktori Kosong</p>
                            <h3 class="font-serif text-lg font-bold text-[#18181B]">Belum ada data mahasiswa</h3>
                            <p class="text-xs text-[#52525B] mt-1 max-w-sm mx-auto">
                                Direktori mahasiswa saat ini masih kosong. Tambahkan data mahasiswa pertama agar muncul di tabel ini.
                            </p>
                            @if($isAdmin)
                            <div class="mt-4">
                                <button type="button" onclick="openModal('modal-add-mhs')"
                                        class="min-h-[44px] px-4 py-2 rounded-md bg-[#1E3A5F] hover:bg-[#162D4A] text-white font-semibold text-xs transition-colors">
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
        <div class="p-4 border-t border-[#E6E2D9] bg-[#FAF8F4] text-xs text-[#52525B] flex flex-wrap justify-between items-center gap-2">
            <span>Total: <strong class="text-[#18181B] tabular-nums">{{ $daftarMahasiswa->total() }}</strong> data mahasiswa</span>
            <a href="{{ route('laporan-kelas.index', ['jenis' => 'mahasiswa', 'kelas' => $kelasId, 'jabatan' => $jabatanId]) }}"
               class="font-semibold text-[#0F4C81] hover:underline">
                Export Laporan PDF / Excel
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
        <div class="bg-white rounded-lg border border-[#DCD7CE] p-4 space-y-3">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center space-x-3 min-w-0">
                    @if($mhs->foto_url)
                        <img src="{{ $mhs->foto_url }}" alt="{{ $mhs->Nama_Mahasiswa }}" width="44" height="44"
                             class="w-11 h-11 rounded-md object-cover border border-[#DCD7CE] shrink-0">
                    @else
                        <div class="w-11 h-11 rounded-md bg-[#1E3A5F] text-white font-bold text-sm flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($mhs->Nama_Mahasiswa, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h3 class="font-bold text-[#18181B] text-sm truncate leading-snug">{{ $mhs->Nama_Mahasiswa }}</h3>
                        <span class="text-xs text-[#52525B] font-mono block">{{ $mhs->NIM }}</span>
                    </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#EDEAE2] text-[#1E3A5F] shrink-0">
                    {{ $jabatanNama }}
                </span>
            </div>

            <div class="pt-2.5 border-t border-[#E6E2D9] flex items-center justify-between text-xs text-[#52525B]">
                <span>{{ $mhs->Gender ?? 'Laki-laki' }}</span>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('mahasiswa.show', $mhs->NIM) }}"
                       class="min-h-[40px] inline-flex items-center px-3.5 py-2 rounded-md bg-[#EDEAE2] text-[#1E3A5F] font-semibold text-xs">Detail</a>
                    @if($isAdmin)
                        <button type="button" onclick='editMahasiswa(@json($editPayload))'
                                aria-label="Edit {{ $mhs->Nama_Mahasiswa }}"
                                class="min-w-[40px] min-h-[40px] p-2 rounded-md bg-white border border-[#DCD7CE] text-[#0F4C81] text-xs inline-flex items-center justify-center">
                            <i class="fa-solid fa-pen" aria-hidden="true"></i>
                        </button>
                        <form action="{{ route('mahasiswa.destroy', $mhs->NIM) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus {{ addslashes($mhs->Nama_Mahasiswa) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Hapus {{ $mhs->Nama_Mahasiswa }}"
                                    class="min-w-[40px] min-h-[40px] p-2 rounded-md bg-[#FFF7ED] border border-[#FED7AA] text-[#9A3412] text-xs inline-flex items-center justify-center">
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
     class="fixed inset-0 z-50 bg-[#18181B]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-lg max-w-lg w-full p-5 sm:p-7 shadow-xl relative max-h-[90vh] overflow-y-auto border border-[#DCD7CE]">
        <div class="flex items-center justify-between pb-3.5 border-b border-[#E6E2D9] mb-4 sm:mb-5">
            <h3 id="modal-add-mhs-title" class="font-serif text-xl font-bold text-[#18181B]">Tambah Mahasiswa Baru</h3>
            <button type="button" onclick="closeModal('modal-add-mhs')" aria-label="Tutup dialog"
                    class="min-w-[44px] min-h-[44px] rounded-md text-[#52525B] hover:text-[#18181B] hover:bg-[#EDEAE2] text-xl flex items-center justify-center transition-colors">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="add-nim" class="block text-xs font-bold text-[#18181B] mb-1">NIM</label>
                    <input type="text" id="add-nim" name="NIM" value="{{ old('NIM') }}" required placeholder="Contoh: 10112050"
                           class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm font-mono text-[#18181B]">
                </div>
                <div>
                    <label for="add-gender" class="block text-xs font-bold text-[#18181B] mb-1">Jenis Kelamin</label>
                    <select id="add-gender" name="Gender" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B] bg-white">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="add-nama" class="block text-xs font-bold text-[#18181B] mb-1">Nama Lengkap Mahasiswa</label>
                <input type="text" id="add-nama" name="Nama_Mahasiswa" value="{{ old('Nama_Mahasiswa') }}" required placeholder="Masukkan nama lengkap"
                       class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm font-bold text-[#18181B]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="add-kelas-display" class="block text-xs font-bold text-[#18181B] mb-1">Kelas</label>
                    <input type="hidden" name="ID_Kelas" value="{{ $activeKelas?->ID_Kelas ?? '' }}">
                    <input type="text" id="add-kelas-display" readonly
                           value="{{ $activeKelas ? ($activeKelas->Nama_Kelas . ' (' . $activeKelas->Angkatan . ')') : 'Belum ada kelas terdaftar' }}"
                           class="w-full px-3.5 py-2.5 rounded-md border border-[#E6E2D9] bg-[#FAF8F4] text-[#18181B] font-semibold text-sm">
                </div>
                <div>
                    <label for="add-tgllahir" class="block text-xs font-bold text-[#18181B] mb-1">Tanggal Lahir (Opsional)</label>
                    <input type="date" id="add-tgllahir" name="Tanggal_Lahir" value="{{ old('Tanggal_Lahir') }}"
                           class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="add-jabatan" class="block text-xs font-bold text-[#18181B] mb-1">Jabatan Awal</label>
                    <select id="add-jabatan" name="ID_Jabatan" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B] bg-white">
                        <option value="">Anggota Biasa</option>
                        @foreach($daftarJabatan as $jab)
                            <option value="{{ $jab->ID_Jabatan }}">{{ $jab->Nama_Jabatan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="add-nohp" class="block text-xs font-bold text-[#18181B] mb-1">No HP / WhatsApp</label>
                    <input type="text" id="add-nohp" name="No_WhatsApp" value="{{ old('No_WhatsApp') }}" placeholder="0812xxxxxxxx"
                           class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
                </div>
            </div>

            <div>
                <label for="add-email" class="block text-xs font-bold text-[#18181B] mb-1">Email Mahasiswa</label>
                <input type="email" id="add-email" name="Email" value="{{ old('Email') }}"
                       class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
            </div>

            <div>
                <label for="add-alamat" class="block text-xs font-bold text-[#18181B] mb-1">Alamat Domisili</label>
                <textarea id="add-alamat" name="Alamat_Domisili" rows="2" placeholder="Masukkan alamat domisili saat ini"
                          class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">{{ old('Alamat_Domisili') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="add-foto" class="block text-xs font-bold text-[#18181B] mb-1">Foto Mahasiswa</label>
                    <input type="file" id="add-foto" name="Foto" accept="image/jpeg,image/png,image/webp"
                           class="w-full text-xs text-[#52525B] file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#EDEAE2] file:text-[#1E3A5F] hover:file:bg-[#DCD7CE] border border-[#DCD7CE] rounded-md p-1.5">
                    <span class="text-[11px] text-[#52525B] block mt-1">JPG, PNG, WebP (Maks. 2 MB)</span>
                </div>
                <div>
                    <label for="add-cv" class="block text-xs font-bold text-[#18181B] mb-1">Curriculum Vitae / CV (Opsional)</label>
                    <input type="file" id="add-cv" name="CV" accept=".pdf,.doc,.docx"
                           class="w-full text-xs text-[#52525B] file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#EDEAE2] file:text-[#1E3A5F] hover:file:bg-[#DCD7CE] border border-[#DCD7CE] rounded-md p-1.5">
                    <span class="text-[11px] text-[#52525B] block mt-1">PDF, DOC, DOCX (Maks. 5 MB)</span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#E6E2D9] flex flex-col sm:flex-row justify-end gap-2">
                <button type="button" onclick="closeModal('modal-add-mhs')" class="min-h-[44px] px-4 py-2.5 rounded-md text-xs font-semibold text-[#52525B] bg-[#FAF8F4] hover:bg-[#EDEAE2] border border-[#DCD7CE] transition-colors">Batal</button>
                <button type="submit" class="min-h-[44px] px-5 py-2.5 rounded-md text-xs font-semibold bg-[#1E3A5F] hover:bg-[#162D4A] text-white transition-colors">Simpan Mahasiswa</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT MAHASISWA --}}
<div id="modal-edit-mhs" role="dialog" aria-modal="true" aria-labelledby="modal-edit-mhs-title" aria-hidden="true"
     class="fixed inset-0 z-50 bg-[#18181B]/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-lg max-w-lg w-full p-5 sm:p-7 shadow-xl relative max-h-[90vh] overflow-y-auto border border-[#DCD7CE]">
        <div class="flex items-center justify-between pb-3.5 border-b border-[#E6E2D9] mb-4 sm:mb-5">
            <h3 id="modal-edit-mhs-title" class="font-serif text-xl font-bold text-[#18181B]">Edit Data Mahasiswa</h3>
            <button type="button" onclick="closeModal('modal-edit-mhs')" aria-label="Tutup dialog"
                    class="min-w-[44px] min-h-[44px] rounded-md text-[#52525B] hover:text-[#18181B] hover:bg-[#EDEAE2] text-xl flex items-center justify-center transition-colors">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <form id="form-edit-mhs" action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit-nim" class="block text-xs font-bold text-[#18181B] mb-1">NIM</label>
                    <input type="text" id="edit-nim" readonly class="w-full px-3.5 py-2.5 rounded-md border border-[#E6E2D9] bg-[#FAF8F4] text-[#52525B] text-sm font-mono">
                </div>
                <div>
                    <label for="edit-gender" class="block text-xs font-bold text-[#18181B] mb-1">Jenis Kelamin</label>
                    <select id="edit-gender" name="Gender" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B] bg-white">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="edit-nama" class="block text-xs font-bold text-[#18181B] mb-1">Nama Lengkap Mahasiswa</label>
                <input type="text" id="edit-nama" name="Nama_Mahasiswa" required
                       class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm font-bold text-[#18181B]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit-kelas-label" class="block text-xs font-bold text-[#18181B] mb-1">Kelas</label>
                    <input type="hidden" id="edit-kelas" name="ID_Kelas">
                    <input type="text" id="edit-kelas-label" readonly
                           class="w-full px-3.5 py-2.5 rounded-md border border-[#E6E2D9] bg-[#FAF8F4] text-[#18181B] font-semibold text-sm">
                </div>
                <div>
                    <label for="edit-tgllahir" class="block text-xs font-bold text-[#18181B] mb-1">Tanggal Lahir</label>
                    <input type="date" id="edit-tgllahir" name="Tanggal_Lahir"
                           class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit-jabatan" class="block text-xs font-bold text-[#18181B] mb-1">Jabatan</label>
                    <select id="edit-jabatan" name="ID_Jabatan" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B] bg-white">
                        <option value="">Anggota Biasa</option>
                        @foreach($daftarJabatan as $jab)
                            <option value="{{ $jab->ID_Jabatan }}">{{ $jab->Nama_Jabatan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="edit-nohp" class="block text-xs font-bold text-[#18181B] mb-1">No HP / WhatsApp</label>
                    <input type="text" id="edit-nohp" name="No_WhatsApp"
                           class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
                </div>
            </div>

            <div>
                <label for="edit-email" class="block text-xs font-bold text-[#18181B] mb-1">Email Mahasiswa</label>
                <input type="email" id="edit-email" name="Email"
                       class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]">
            </div>

            <div>
                <label for="edit-alamat" class="block text-xs font-bold text-[#18181B] mb-1">Alamat Domisili</label>
                <textarea id="edit-alamat" name="Alamat_Domisili" rows="2" placeholder="Masukkan alamat domisili saat ini"
                          class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-sm text-[#18181B]"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit-foto" class="block text-xs font-bold text-[#18181B] mb-1">Ganti Foto Mahasiswa</label>
                    <input type="file" id="edit-foto" name="Foto" accept="image/jpeg,image/png,image/webp"
                           class="w-full text-xs text-[#52525B] file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#EDEAE2] file:text-[#1E3A5F] hover:file:bg-[#DCD7CE] border border-[#DCD7CE] rounded-md p-1.5">
                    <span id="edit-foto-status" class="text-[11px] text-[#52525B] block mt-1">Biarkan kosong jika tidak diganti</span>
                </div>
                <div>
                    <label for="edit-cv" class="block text-xs font-bold text-[#18181B] mb-1">Ganti / Upload CV</label>
                    <input type="file" id="edit-cv" name="CV" accept=".pdf,.doc,.docx"
                           class="w-full text-xs text-[#52525B] file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#EDEAE2] file:text-[#1E3A5F] hover:file:bg-[#DCD7CE] border border-[#DCD7CE] rounded-md p-1.5">
                    <div id="edit-cv-status" class="text-[11px] text-[#52525B] mt-1">PDF, DOC, DOCX (Maks. 5 MB)</div>
                </div>
            </div>

            <div class="pt-3 border-t border-[#E6E2D9] flex flex-col sm:flex-row justify-end gap-2">
                <button type="button" onclick="closeModal('modal-edit-mhs')" class="min-h-[44px] px-4 py-2.5 rounded-md text-xs font-semibold text-[#52525B] bg-[#FAF8F4] hover:bg-[#EDEAE2] border border-[#DCD7CE] transition-colors">Batal</button>
                <button type="submit" class="min-h-[44px] px-5 py-2.5 rounded-md text-xs font-semibold bg-[#1E3A5F] hover:bg-[#162D4A] text-white transition-colors">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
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
                link.className = 'text-[#0F4C81] font-bold hover:underline';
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
