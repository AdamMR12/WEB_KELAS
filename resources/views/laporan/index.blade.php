@extends('layouts.app')

@section('title', 'Generate Laporan - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Section (no-print) --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4 border-b border-[#DCD7CE] pb-5 no-print">
        <div>
            <p class="text-xs font-semibold text-[#0F4C81]">
                Administrasi Laporan &bull; Kelompok 4
            </p>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#18181B] mt-1 tracking-tight">
                Generate dan Ekspor Laporan
            </h1>
            <p class="text-xs sm:text-sm text-[#52525B] mt-1">
                Cetak pratinjau dokumen resmi dan unduh arsip data kelas dalam format PDF atau Excel
            </p>
        </div>

        @if($dataFound)
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
            <button type="button" onclick="window.print()"
                    class="min-h-[44px] px-4 py-2.5 rounded-md bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-xs font-semibold transition-colors inline-flex items-center justify-center space-x-2">
                <i class="fa-solid fa-print" aria-hidden="true"></i>
                <span>Cetak Dokumen</span>
            </button>

            @if($jenis === 'profil')
                <a href="{{ route('laporan-kelas.kelas.pdf') }}" target="_blank" rel="noopener noreferrer"
                   class="min-h-[44px] px-4 py-2.5 rounded-md bg-[#9A3412] hover:bg-[#7C2D12] text-white text-xs font-semibold transition-colors inline-flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                    <span>Export PDF</span>
                </a>
            @else
                <a href="{{ route('laporan-kelas.mahasiswa.pdf', ['kelas' => $kelasId, 'jabatan' => $jabatanId]) }}" target="_blank" rel="noopener noreferrer"
                   class="min-h-[44px] px-4 py-2.5 rounded-md bg-[#9A3412] hover:bg-[#7C2D12] text-white text-xs font-semibold transition-colors inline-flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                    <span>Export PDF</span>
                </a>
            @endif

            <a href="{{ route('laporan-kelas.mahasiswa.excel', ['jenis' => $jenis, 'kelas' => $kelasId, 'jabatan' => $jabatanId]) }}"
               class="min-h-[44px] px-4 py-2.5 rounded-md bg-[#0F4C81] hover:bg-[#0B3961] text-white text-xs font-semibold transition-colors inline-flex items-center justify-center space-x-2">
                <i class="fa-solid fa-file-excel" aria-hidden="true"></i>
                <span>Export Excel</span>
            </a>
        </div>
        @endif
    </div>

    {{-- Filter Form Card (no-print) --}}
    <div class="bg-white rounded-lg border border-[#DCD7CE] p-4 sm:p-6 no-print">
        <form action="{{ route('laporan-kelas.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 sm:gap-4 items-end">
            <div>
                <label for="laporan-jenis" class="block text-xs font-bold uppercase text-[#18181B] tracking-wider mb-1.5">
                    Jenis Laporan
                </label>
                <select id="laporan-jenis" name="jenis" onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-xs sm:text-sm font-semibold bg-[#FAF8F4] text-[#18181B]">
                    <option value="mahasiswa" {{ $jenis === 'mahasiswa' ? 'selected' : '' }}>Data Mahasiswa dan Pengurus</option>
                    <option value="profil" {{ $jenis === 'profil' ? 'selected' : '' }}>Profil Resmi Kelas</option>
                </select>
            </div>

            <div>
                <label for="laporan-kelas" class="block text-xs font-bold uppercase text-[#18181B] tracking-wider mb-1.5">
                    Filter Kelas
                </label>
                <select id="laporan-kelas" name="kelas" onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-xs sm:text-sm font-semibold bg-[#FAF8F4] text-[#18181B]">
                    <option value="">Semua Kelas</option>
                    @foreach($daftarKelas as $kls)
                        <option value="{{ $kls->ID_Kelas }}" {{ $kelasId == $kls->ID_Kelas ? 'selected' : '' }}>
                            {{ $kls->Nama_Kelas }} ({{ $kls->Angkatan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="laporan-jabatan" class="block text-xs font-bold uppercase text-[#18181B] tracking-wider mb-1.5">
                    Filter Jabatan
                </label>
                <select id="laporan-jabatan" name="jabatan" {{ $jenis === 'profil' ? 'disabled' : '' }} onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 rounded-md border border-[#DCD7CE] text-xs sm:text-sm font-semibold bg-[#FAF8F4] text-[#18181B] disabled:bg-[#EDEAE2] disabled:text-[#52525B]">
                    <option value="semua" {{ $jabatanId === 'semua' ? 'selected' : '' }}>Semua Mahasiswa</option>
                    <option value="pengurus" {{ $jabatanId === 'pengurus' ? 'selected' : '' }}>Hanya Pengurus Inti</option>
                    @foreach($daftarJabatan as $jab)
                        <option value="{{ $jab->ID_Jabatan }}" {{ $jabatanId == $jab->ID_Jabatan ? 'selected' : '' }}>
                            {{ $jab->Nama_Jabatan }}
                        </option>
                    @endforeach
                    <option value="anggota" {{ $jabatanId === 'anggota' ? 'selected' : '' }}>Anggota Saja</option>
                </select>
            </div>

            <div>
                <button type="submit"
                        class="w-full min-h-[44px] py-2.5 px-5 rounded-md bg-[#0F4C81] hover:bg-[#0B3961] text-white font-semibold text-xs transition-colors">
                    Terapkan Filter Laporan
                </button>
            </div>
        </form>
    </div>

    {{-- KOP SURAT RESMI CETAK (Hanya Muncul Saat Print) --}}
    <div class="hidden print:block mb-8 border-b-2 border-[#18181B] pb-4 text-center">
        <h2 class="text-xl font-extrabold uppercase tracking-wider text-[#18181B]">POLITEKNIK NEGERI SUBANG</h2>
        <h3 class="text-sm font-bold uppercase tracking-wide text-[#18181B]">JURUSAN TEKNOLOGI INFORMASI DAN KOMPUTER</h3>
        <p class="text-xs text-[#52525B] mt-0.5">Program Studi D-III Sistem Informasi &bull; {{ $activeKelas->Nama_Kelas ?? 'Sistem Informasi 2A' }}</p>
        <p class="text-xs font-bold italic mt-2 uppercase border-t border-slate-300 pt-1">
            {{ $jenis === 'profil' ? 'Dokumen Profil Kelas' : 'Laporan Daftar Mahasiswa dan Struktur Kepengurusan' }}
        </p>
    </div>

    {{-- PRATINJAU LAPORAN --}}
    @if(!$dataFound)
        <div role="status" class="bg-[#FFF7ED] rounded-lg border border-[#FED7AA] p-6 sm:p-10 text-center">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#9A3412] mb-1">Kriteria Kosong</p>
            <h2 class="font-serif text-lg sm:text-xl font-bold text-[#18181B]">Tidak ada data untuk dilaporkan</h2>
            <p class="text-xs sm:text-sm text-[#9A3412] mt-1 max-w-md mx-auto">
                Kriteria filter yang dipilih belum memiliki data di basis data kelas. Ubah filter atau tambahkan data kelas/mahasiswa terlebih dahulu.
            </p>
        </div>
    @else
        <div class="bg-white rounded-lg border border-[#DCD7CE] overflow-hidden p-4 sm:p-7">
            <div class="flex flex-wrap items-baseline justify-between pb-4 border-b border-[#E6E2D9] mb-5 gap-2">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#0F4C81]">Pratinjau Dokumen Cetak</span>
                    <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#18181B] mt-0.5 leading-snug">
                        {{ $jenis === 'profil' ? 'Laporan Profil Kelas' : 'Laporan Daftar dan Struktur Mahasiswa' }}
                    </h2>
                </div>
                <span class="text-xs font-mono text-[#52525B] shrink-0">Tanggal: {{ date('d F Y') }}</span>
            </div>

            @if($jenis === 'profil')
                @php $profilList = $kelasId ? $daftarKelas->where('ID_Kelas', $kelasId) : $daftarKelas; @endphp
                <div class="space-y-6">
                    @foreach($profilList as $kls)
                    <div class="overflow-x-auto border border-[#E6E2D9] rounded-md">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <tbody class="divide-y divide-[#E6E2D9]">
                                <tr>
                                    <th class="py-3 px-4 bg-[#FAF8F4] font-bold text-[#52525B] w-1/3">Kode / Nama Kelas</th>
                                    <td class="py-3 px-4 font-bold text-[#18181B]">{{ $kls->Nama_Kelas }} ({{ $kls->ID_Kelas }})</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#FAF8F4] font-bold text-[#52525B]">Program Studi</th>
                                    <td class="py-3 px-4 text-[#18181B] font-semibold">{{ $kls->Program_Studi }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#FAF8F4] font-bold text-[#52525B]">Jurusan</th>
                                    <td class="py-3 px-4 text-[#18181B]">{{ $kls->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#FAF8F4] font-bold text-[#52525B]">Institusi / Perguruan Tinggi</th>
                                    <td class="py-3 px-4 text-[#18181B]">{{ $kls->Institusi ?? 'Politeknik Negeri Subang' }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#FAF8F4] font-bold text-[#52525B]">Tahun Angkatan</th>
                                    <td class="py-3 px-4 text-[#18181B] font-mono font-bold tabular-nums">{{ $kls->Angkatan }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#FAF8F4] font-bold text-[#52525B]">Wali Dosen</th>
                                    <td class="py-3 px-4 font-bold text-[#0F4C81]">{{ $kls->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#FAF8F4] font-bold text-[#52525B]">Jumlah Mahasiswa</th>
                                    <td class="py-3 px-4 font-bold text-[#18181B] tabular-nums">{{ $kls->mahasiswa_count }} Mahasiswa</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#FAF8F4] font-bold text-[#52525B]">Deskripsi</th>
                                    <td class="py-3 px-4 text-[#3F3F46] leading-relaxed">{{ $kls->Deskripsi ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="overflow-x-auto border border-[#E6E2D9] rounded-md">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-[#EFECE6] text-[#52525B] font-bold uppercase tracking-wider text-[11px] border-b border-[#DCD7CE]">
                                <th class="py-3 px-4 text-center w-12">No</th>
                                <th class="py-3 px-4">NIM</th>
                                <th class="py-3 px-4">Nama Mahasiswa</th>
                                <th class="py-3 px-4">Kelas</th>
                                <th class="py-3 px-4">Jabatan</th>
                                <th class="py-3 px-4">Gender</th>
                                <th class="py-3 px-4">Email</th>
                                <th class="py-3 px-4">No HP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E6E2D9]">
                            @foreach($dataMahasiswa as $index => $mhs)
                            @php
                                $jabNama = $mhs->pengurus?->jabatan?->Nama_Jabatan ?? 'Anggota';
                                $jabLower = strtolower($jabNama);
                            @endphp
                            <tr class="hover:bg-[#FAF8F4]">
                                <td class="py-3 px-4 text-center text-[#52525B] font-mono tabular-nums">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 font-mono font-bold text-[#18181B] tabular-nums">{{ $mhs->NIM }}</td>
                                <td class="py-3 px-4 font-bold text-[#18181B]">{{ $mhs->Nama_Mahasiswa }}</td>
                                <td class="py-3 px-4 text-[#52525B]">{{ $mhs->kelas?->Nama_Kelas ?? $mhs->ID_Kelas }}</td>
                                <td class="py-3 px-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold
                                        {{ str_contains($jabLower, 'ketua') && !str_contains($jabLower, 'wakil') ? 'bg-[#FFF7ED] text-[#9A3412] border border-[#FED7AA]' : '' }}
                                        {{ str_contains($jabLower, 'wakil') ? 'bg-[#1E3A5F] text-white' : '' }}
                                        {{ str_contains($jabLower, 'sekretaris') || str_contains($jabLower, 'bendahara') ? 'bg-[#EDEAE2] text-[#1E3A5F] border border-[#DCD7CE]' : '' }}
                                        {{ $jabLower === 'anggota' ? 'bg-[#FAF8F4] text-[#52525B] border border-[#E6E2D9]' : '' }}
                                    ">
                                        {{ $jabNama }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-[#52525B]">{{ $mhs->Gender ?? 'Laki-laki' }}</td>
                                <td class="py-3 px-4 text-[#52525B]">{{ $mhs->pengurus?->Email ?? $mhs->Email ?? '-' }}</td>
                                <td class="py-3 px-4 text-[#52525B] font-mono">{{ $mhs->pengurus?->No_WhatsApp ?? $mhs->No_HP ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Tanda Tangan Cetak Khusus Print --}}
            <div class="hidden print:grid grid-cols-2 mt-16 pt-8 text-center text-xs">
                <div>
                    <p>Mengetahui,</p>
                    <p class="font-bold">Ketua Kelas</p>
                    <div class="h-20"></div>
                    <p class="font-bold underline">Aakip Hasan Mutakin</p>
                    <p>NIM. 10112001</p>
                </div>
                <div>
                    <p>Subang, {{ date('d F Y') }}</p>
                    <p class="font-bold">Wali Dosen</p>
                    <div class="h-20"></div>
                    <p class="font-bold underline">{{ $activeKelas->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}</p>
                    <p>D-III Sistem Informasi POLSUB</p>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
