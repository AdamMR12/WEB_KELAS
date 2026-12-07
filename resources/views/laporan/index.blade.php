@extends('layouts.app')

@section('title', 'Generate Laporan - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Section (no-print) --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4 border-b border-slate-200 pb-5 no-print">
        <div>
            <p class="text-xs font-bold text-[#0369A1]">
                Administrasi Laporan &bull; Kelompok 4
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] mt-1 tracking-tight">
                Generate dan Ekspor Laporan
            </h1>
            <p class="text-xs sm:text-sm text-[#475569] mt-0.5">
                Cetak pratinjau dokumen resmi atau unduh arsip data kelas dalam format PDF, Word (.doc), dan Excel (.xls)
            </p>
        </div>

        @if($dataFound)
        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <button type="button" onclick="window.print()"
                    class="min-h-[42px] px-3.5 py-2 rounded-xl bg-[#0F172A] hover:bg-slate-800 text-white text-xs font-bold transition-colors inline-flex items-center justify-center space-x-1.5">
                <i class="fa-solid fa-print" aria-hidden="true"></i>
                <span>Cetak</span>
            </button>

            @if($jenis === 'profil')
                <a href="{{ route('laporan-kelas.kelas.pdf', ['kelas' => $kelasId]) }}" target="_blank" rel="noopener noreferrer"
                   class="min-h-[42px] px-3.5 py-2 rounded-xl bg-[#B45309] hover:bg-[#92400E] text-white text-xs font-bold transition-colors inline-flex items-center justify-center space-x-1.5">
                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                    <span>Export PDF</span>
                </a>
            @else
                <a href="{{ route('laporan-kelas.mahasiswa.pdf', ['kelas' => $kelasId, 'jabatan' => $jabatanId]) }}" target="_blank" rel="noopener noreferrer"
                   class="min-h-[42px] px-3.5 py-2 rounded-xl bg-[#B45309] hover:bg-[#92400E] text-white text-xs font-bold transition-colors inline-flex items-center justify-center space-x-1.5">
                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                    <span>Export PDF</span>
                </a>
            @endif

            <a href="{{ route('laporan-kelas.word', ['jenis' => $jenis, 'kelas' => $kelasId, 'jabatan' => $jabatanId]) }}"
               class="min-h-[42px] px-3.5 py-2 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold transition-colors inline-flex items-center justify-center space-x-1.5">
                <i class="fa-solid fa-file-word" aria-hidden="true"></i>
                <span>Export Word (.doc)</span>
            </a>

            <a href="{{ route('laporan-kelas.mahasiswa.excel', ['jenis' => $jenis, 'kelas' => $kelasId, 'jabatan' => $jabatanId]) }}"
               class="min-h-[42px] px-3.5 py-2 rounded-xl bg-[#0369A1] hover:bg-[#075985] text-white text-xs font-bold transition-colors inline-flex items-center justify-center space-x-1.5">
                <i class="fa-solid fa-file-excel" aria-hidden="true"></i>
                <span>Export Excel (.xls)</span>
            </a>
        </div>
        @endif
    </div>

    {{-- Filter Form Card (no-print) --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 no-print">
        <form action="{{ route('laporan-kelas.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 sm:gap-4 items-end">
            <div>
                <label for="laporan-jenis" class="block text-xs font-bold uppercase text-[#0F172A] tracking-wider mb-1.5">
                    Jenis Laporan
                </label>
                <select id="laporan-jenis" name="jenis" onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-bold bg-[#F8FAFC] text-[#0F172A]">
                    <option value="mahasiswa" {{ $jenis === 'mahasiswa' ? 'selected' : '' }}>Data Mahasiswa dan Pengurus</option>
                    <option value="profil" {{ $jenis === 'profil' ? 'selected' : '' }}>Profil Resmi Kelas</option>
                </select>
            </div>

            <div>
                <label for="laporan-kelas" class="block text-xs font-bold uppercase text-[#0F172A] tracking-wider mb-1.5">
                    Filter Kelas
                </label>
                <select id="laporan-kelas" name="kelas" onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-semibold bg-[#F8FAFC] text-[#0F172A]">
                    <option value="">Semua Kelas</option>
                    @foreach($daftarKelas as $kls)
                        <option value="{{ $kls->ID_Kelas }}" {{ $kelasId == $kls->ID_Kelas ? 'selected' : '' }}>
                            {{ $kls->Nama_Kelas }} ({{ $kls->Angkatan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="laporan-jabatan" class="block text-xs font-bold uppercase text-[#0F172A] tracking-wider mb-1.5">
                    Filter Jabatan
                </label>
                <select id="laporan-jabatan" name="jabatan" {{ $jenis === 'profil' ? 'disabled' : '' }} onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-semibold bg-[#F8FAFC] text-[#0F172A] disabled:bg-slate-100 disabled:text-[#475569]">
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
                        class="w-full min-h-[42px] py-2.5 px-5 rounded-xl bg-[#0369A1] hover:bg-[#075985] text-white font-bold text-xs transition-colors">
                    Terapkan Filter Laporan
                </button>
            </div>
        </form>
    </div>

    {{-- KOP SURAT RESMI CETAK (Hanya Muncul Saat Print) --}}
    <div class="hidden print:block mb-8 border-b-2 border-[#0F172A] pb-4 text-center">
        <p class="text-xs font-bold uppercase tracking-wider text-[#0F172A]">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</p>
        <h2 class="text-xl font-extrabold uppercase tracking-wider text-[#0F172A]">{{ $activeKelas->Institusi ?? 'POLITEKNIK NEGERI SUBANG' }}</h2>
        <h3 class="text-sm font-bold uppercase tracking-wide text-[#0F172A]">{{ $activeKelas->Jurusan ?? 'JURUSAN TEKNOLOGI INFORMASI DAN KOMPUTER' }}</h3>
        <p class="text-xs text-[#475569] mt-0.5">Program Studi {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi' }} &bull; {{ $kelasLabel }}</p>
        <p class="text-xs font-bold italic mt-2 uppercase border-t border-slate-300 pt-1">
            {{ $jenis === 'profil' ? 'Dokumen Resmi Profil & Rekapitulasi Kelas' : 'Laporan Resmi Daftar Mahasiswa dan Struktur Kepengurusan' }}
        </p>
    </div>

    {{-- PRATINJAU LAPORAN --}}
    @if(!$dataFound)
        <div role="status" class="bg-[#FEF3C7] rounded-2xl border border-[#FDE68A] p-6 sm:p-10 text-center">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#92400E] mb-1">Kriteria Kosong</p>
            <h2 class="text-base sm:text-lg font-extrabold text-[#0F172A]">Tidak ada data untuk dilaporkan</h2>
            <p class="text-xs sm:text-sm text-[#92400E] mt-1 max-w-md mx-auto">
                Kriteria filter yang dipilih belum memiliki data di basis data kelas. Ubah filter atau tambahkan data kelas/mahasiswa terlebih dahulu.
            </p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden p-5 sm:p-7 space-y-5">
            <div class="flex flex-wrap items-baseline justify-between pb-4 border-b border-slate-100 gap-2">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#0369A1]">Pratinjau Dokumen Resmi</span>
                    <h2 class="text-base sm:text-lg font-extrabold text-[#0F172A] mt-0.5 leading-snug">
                        {{ $jenis === 'profil' ? 'Laporan Profil dan Rekapitulasi Kelas' : 'Laporan Daftar dan Struktur Mahasiswa' }}
                    </h2>
                    <p class="text-xs text-[#475569] mt-0.5">
                        Cakupan: <strong>{{ $kelasLabel }}</strong> &bull; Filter: <strong>{{ $jenis === 'profil' ? 'Seluruh Kelas' : $jabatanLabel }}</strong>
                    </p>
                </div>
                <span class="text-xs font-mono text-[#475569] shrink-0">Tanggal: {{ $printedDate }}</span>
            </div>

            @if($jenis !== 'profil')
                {{-- Ringkasan Eksekutif Laporan Mahasiswa --}}
                <div class="grid grid-cols-2 sm:grid-cols-5 border border-slate-200 rounded-xl divide-y sm:divide-y-0 sm:divide-x divide-slate-200 bg-[#F8FAFC] text-center">
                    <div class="p-3">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#475569] block">Total Data</span>
                        <span class="text-lg font-extrabold text-[#0F172A] tabular-nums">{{ $ringkasan['total'] }}</span>
                    </div>
                    <div class="p-3">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#475569] block">Pengurus</span>
                        <span class="text-lg font-extrabold text-[#B45309] tabular-nums">{{ $ringkasan['pengurus'] }}</span>
                    </div>
                    <div class="p-3">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#475569] block">Laki-laki</span>
                        <span class="text-lg font-extrabold text-[#0369A1] tabular-nums">{{ $ringkasan['laki_laki'] }}</span>
                    </div>
                    <div class="p-3">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#475569] block">Perempuan</span>
                        <span class="text-lg font-extrabold text-[#1D4ED8] tabular-nums">{{ $ringkasan['perempuan'] }}</span>
                    </div>
                    <div class="p-3 col-span-2 sm:col-span-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#475569] block">Berkas CV</span>
                        <span class="text-lg font-extrabold text-[#0F172A] tabular-nums">{{ $ringkasan['cv'] }}</span>
                    </div>
                </div>
            @endif

            @if($jenis === 'profil')
                <div class="space-y-6">
                    @foreach($filteredKelas as $kls)
                    @php
                        $mhsKelas = $kls->mahasiswa;
                        $pengurus = $mhsKelas->filter(fn ($m) => $m->pengurus !== null);
                        $putra    = $mhsKelas->filter(fn ($m) => ($m->Gender ?? 'Laki-laki') === 'Laki-laki')->count();
                        $putri    = $mhsKelas->filter(fn ($m) => $m->Gender === 'Perempuan')->count();
                    @endphp
                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <tbody class="divide-y divide-slate-200">
                                <tr>
                                    <th class="py-3 px-4 bg-[#F8FAFC] font-bold text-[#475569] w-1/3">Kode / Nama Kelas</th>
                                    <td class="py-3 px-4 font-extrabold text-[#0F172A]">{{ $kls->Nama_Kelas }} ({{ $kls->ID_Kelas }})</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#F8FAFC] font-bold text-[#475569]">Program Studi</th>
                                    <td class="py-3 px-4 text-[#0F172A] font-semibold">{{ $kls->Program_Studi }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#F8FAFC] font-bold text-[#475569]">Jurusan</th>
                                    <td class="py-3 px-4 text-[#0F172A]">{{ $kls->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#F8FAFC] font-bold text-[#475569]">Institusi / Perguruan Tinggi</th>
                                    <td class="py-3 px-4 text-[#0F172A]">{{ $kls->Institusi ?? 'Politeknik Negeri Subang' }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#F8FAFC] font-bold text-[#475569]">Tahun Angkatan</th>
                                    <td class="py-3 px-4 text-[#0F172A] font-mono font-bold tabular-nums">{{ $kls->Angkatan }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#F8FAFC] font-bold text-[#475569]">Wali Dosen</th>
                                    <td class="py-3 px-4 font-bold text-[#1D4ED8]">{{ $kls->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#F8FAFC] font-bold text-[#475569]">Komposisi Mahasiswa</th>
                                    <td class="py-3 px-4 font-bold text-[#0F172A] tabular-nums">
                                        {{ $kls->mahasiswa_count }} Mahasiswa ({{ $putra }} Laki-laki, {{ $putri }} Perempuan, {{ $pengurus->count() }} Pengurus)
                                    </td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#F8FAFC] font-bold text-[#475569]">Deskripsi</th>
                                    <td class="py-3 px-4 text-[#334155] leading-relaxed">{{ $kls->Deskripsi ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-[#F8FAFC] text-[#475569] font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                                <th class="py-3 px-3 text-center w-10">No</th>
                                <th class="py-3 px-3">NIM</th>
                                <th class="py-3 px-3">Nama Mahasiswa</th>
                                <th class="py-3 px-3">Kelas</th>
                                <th class="py-3 px-3">Jabatan</th>
                                <th class="py-3 px-3">Gender</th>
                                <th class="py-3 px-3">Email</th>
                                <th class="py-3 px-3">No HP</th>
                                <th class="py-3 px-3">Domisili</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($dataMahasiswa as $index => $mhs)
                            @php
                                $jabNama = $mhs->pengurus?->jabatan?->Nama_Jabatan ?? 'Anggota';
                                $jabLower = strtolower($jabNama);
                            @endphp
                            <tr class="hover:bg-[#F8FAFC]">
                                <td class="py-3 px-3 text-center text-[#475569] font-mono tabular-nums">{{ $index + 1 }}</td>
                                <td class="py-3 px-3 font-mono font-bold text-[#0F172A] tabular-nums whitespace-nowrap">{{ $mhs->NIM }}</td>
                                <td class="py-3 px-3 font-bold text-[#0F172A]">{{ $mhs->Nama_Mahasiswa }}</td>
                                <td class="py-3 px-3 text-[#475569] whitespace-nowrap">{{ $mhs->kelas?->Nama_Kelas ?? $mhs->ID_Kelas }}</td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold
                                        {{ str_contains($jabLower, 'ketua') && !str_contains($jabLower, 'wakil') ? 'bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A]' : '' }}
                                        {{ str_contains($jabLower, 'wakil') ? 'bg-[#DBEAFE] text-[#1D4ED8] border border-[#BFDBFE]' : '' }}
                                        {{ str_contains($jabLower, 'sekretaris') || str_contains($jabLower, 'bendahara') ? 'bg-[#DBEAFE] text-[#0369A1] border border-[#BFDBFE]' : '' }}
                                        {{ $jabLower === 'anggota' ? 'bg-[#F8FAFC] text-[#475569] border border-slate-200' : '' }}
                                    ">
                                        {{ $jabNama }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-[#475569] whitespace-nowrap">{{ $mhs->Gender ?? 'Laki-laki' }}</td>
                                <td class="py-3 px-3 text-[#475569]">{{ $mhs->pengurus?->Email ?? $mhs->Email ?? '-' }}</td>
                                <td class="py-3 px-3 text-[#475569] font-mono whitespace-nowrap">{{ $mhs->pengurus?->No_WhatsApp ?? $mhs->No_HP ?? '-' }}</td>
                                <td class="py-3 px-3 text-[#475569] max-w-[200px] truncate">{{ $mhs->Alamat_Domisili ?: '-' }}</td>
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
                    <p class="font-bold underline">{{ $ketuaKelas?->Nama_Mahasiswa ?? 'Ketua Kelas' }}</p>
                    <p>NIM. {{ $ketuaKelas?->NIM ?? '-' }}</p>
                </div>
                <div>
                    <p>Subang, {{ $printedDate }}</p>
                    <p class="font-bold">Wali Dosen</p>
                    <div class="h-20"></div>
                    <p class="font-bold underline">{{ $activeKelas->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}</p>
                    <p>{{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi' }} POLSUB</p>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
