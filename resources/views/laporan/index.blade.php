@extends('layouts.app')

@section('title', 'Generate Laporan - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Section (no-print) --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 no-print">
        <div>
            <div class="flex items-center space-x-2">
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#DBEAFE] text-[#0369A1] border border-[#BFDBFE]">
                    Administrasi Laporan
                </span>
                <span class="text-xs text-[#475569]">Web Kelas • Kelompok 4</span>
            </div>
            <h1 class="text-xl sm:text-3xl font-black text-[#0F172A] mt-1 tracking-tight">
                Generate &amp; Ekspor Laporan
            </h1>
            <p class="text-xs sm:text-sm text-[#475569] mt-0.5">
                Cetak pratinjau dokumen resmi dan unduh arsip data kelas dalam format PDF atau Excel
            </p>
        </div>

        @if($dataFound)
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
            <button type="button" onclick="window.print()"
                    class="px-4 py-2.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:ring-offset-2 text-white text-xs font-extrabold shadow-sm transition flex items-center justify-center space-x-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Dokumen</span>
            </button>

            @if($jenis === 'profil')
                <a href="{{ route('laporan-kelas.kelas.pdf') }}" target="_blank"
                   class="px-4 py-2.5 rounded-xl bg-[#B45309] hover:bg-[#92400E] text-white text-xs font-extrabold shadow-sm transition flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>Export PDF</span>
                </a>
            @else
                <a href="{{ route('laporan-kelas.mahasiswa.pdf', ['kelas' => $kelasId, 'jabatan' => $jabatanId]) }}" target="_blank"
                   class="px-4 py-2.5 rounded-xl bg-[#B45309] hover:bg-[#92400E] text-white text-xs font-extrabold shadow-sm transition flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>Export PDF</span>
                </a>
            @endif

            <a href="{{ route('laporan-kelas.mahasiswa.excel', ['jenis' => $jenis, 'kelas' => $kelasId, 'jabatan' => $jabatanId]) }}"
               class="px-4 py-2.5 rounded-xl bg-[#0369A1] hover:bg-[#075985] text-white text-xs font-extrabold shadow-sm transition flex items-center justify-center space-x-2">
                <i class="fa-solid fa-file-excel"></i>
                <span>Export Excel</span>
            </a>
        </div>
        @endif
    </div>

    {{-- Filter Form Card (no-print) --}}
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm p-4 sm:p-6 no-print">
        <form action="{{ route('laporan-kelas.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 sm:gap-4 items-end">
            <div>
                <label class="block text-xs font-black uppercase text-[#0F172A] tracking-wider mb-1.5">
                    Jenis Laporan
                </label>
                <select name="jenis" onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8] font-bold bg-[#F8FAFC]">
                    <option value="mahasiswa" {{ $jenis === 'mahasiswa' ? 'selected' : '' }}>Data Mahasiswa &amp; Pengurus</option>
                    <option value="profil" {{ $jenis === 'profil' ? 'selected' : '' }}>Profil Resmi Kelas</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-black uppercase text-[#0F172A] tracking-wider mb-1.5">
                    Filter Kelas
                </label>
                <select name="kelas" onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8] font-semibold bg-[#F8FAFC]">
                    <option value="">Semua Kelas</option>
                    @foreach($daftarKelas as $kls)
                        <option value="{{ $kls->ID_Kelas }}" {{ $kelasId == $kls->ID_Kelas ? 'selected' : '' }}>
                            {{ $kls->Nama_Kelas }} ({{ $kls->Angkatan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-black uppercase text-[#0F172A] tracking-wider mb-1.5">
                    Filter Jabatan
                </label>
                <select name="jabatan" {{ $jenis === 'profil' ? 'disabled' : '' }} onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8] font-semibold bg-[#F8FAFC] disabled:bg-slate-100 disabled:text-slate-400">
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
                        class="w-full py-2.5 px-5 rounded-xl bg-[#0369A1] hover:bg-[#075985] text-white font-extrabold text-xs shadow-sm transition">
                    Terapkan Filter Laporan
                </button>
            </div>
        </form>
    </div>

    {{-- KOP SURAT RESMI CETAK (Hanya Muncul Saat Print) --}}
    <div class="hidden print:block mb-8 border-b-2 border-[#0F172A] pb-4 text-center">
        <h2 class="text-xl font-black uppercase tracking-wider text-[#0F172A]">POLITEKNIK NEGERI SUBANG</h2>
        <h3 class="text-sm font-bold uppercase tracking-wide text-[#0F172A]">JURUSAN TEKNOLOGI INFORMASI DAN KOMPUTER</h3>
        <p class="text-xs text-[#475569] mt-0.5">Program Studi D-III Sistem Informasi • {{ $activeKelas->Nama_Kelas ?? 'Sistem Informasi 2A' }}</p>
        <p class="text-xs font-bold italic mt-2 uppercase border-t border-slate-300 pt-1">
            {{ $jenis === 'profil' ? 'Dokumen Profil Kelas' : 'Laporan Daftar Mahasiswa & Struktur Kepengurusan' }}
        </p>
    </div>

    {{-- PRATINJAU LAPORAN --}}
    @if(!$dataFound)
        <div class="bg-[#FEF3C7] rounded-2xl sm:rounded-3xl border border-[#FDE68A] p-6 sm:p-12 text-center shadow-xs">
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-white text-[#B45309] flex items-center justify-center text-xl sm:text-2xl mx-auto mb-3 shadow-xs">
                <i class="fa-solid fa-file-circle-xmark"></i>
            </div>
            <h3 class="text-base sm:text-lg font-black text-[#0F172A]">Tidak ada data untuk dilaporkan</h3>
            <p class="text-xs text-[#B45309] mt-1 max-w-sm mx-auto">
                Kriteria filter yang dipilih belum memiliki data di dalam basis data kelas.
            </p>
        </div>
    @else
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm overflow-hidden p-4 sm:p-8">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-[#0369A1]">Pratinjau Dokumen Cetak:</span>
                    <h2 class="text-sm sm:text-lg font-black text-[#0F172A] mt-0.5 leading-snug">
                        {{ $jenis === 'profil' ? 'Laporan Profil Kelas' : 'Laporan Daftar & Struktur Mahasiswa' }}
                    </h2>
                </div>
                <span class="text-[10px] sm:text-xs font-mono text-[#475569] flex-shrink-0 ml-2">Tanggal: {{ date('d F Y') }}</span>
            </div>

            @if($jenis === 'profil')
                @php $profilList = $kelasId ? $daftarKelas->where('ID_Kelas', $kelasId) : $daftarKelas; @endphp
                <div class="space-y-6">
                    @foreach($profilList as $kls)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <tbody class="divide-y divide-slate-200">
                                <tr>
                                    <th class="py-3 px-4 bg-[#F8FAFC] font-bold text-[#475569] w-1/3">Kode / Nama Kelas</th>
                                    <td class="py-3 px-4 font-black text-[#0F172A]">{{ $kls->ID_Kelas }} — {{ $kls->Nama_Kelas }}</td>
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
                                    <td class="py-3 px-4 text-[#0F172A] font-mono font-bold">{{ $kls->Angkatan }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#F8FAFC] font-bold text-[#475569]">Dosen Pengampu / Wali</th>
                                    <td class="py-3 px-4 font-bold text-[#1D4ED8]">{{ $kls->Dosen_Wali ?? 'Rahmat Irsyada, M.Pd. & Usep Abdul Rosid, M.Kom.' }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#F8FAFC] font-bold text-[#475569]">Jumlah Mahasiswa</th>
                                    <td class="py-3 px-4 font-bold text-[#0F172A]">{{ $kls->mahasiswa_count }} Mahasiswa</td>
                                </tr>
                                <tr>
                                    <th class="py-3 px-4 bg-[#F8FAFC] font-bold text-[#475569]">Deskripsi</th>
                                    <td class="py-3 px-4 text-[#475569] leading-relaxed">{{ $kls->Deskripsi ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-[#F8FAFC] text-[#475569] font-black uppercase tracking-wider text-[11px] border-b border-slate-200">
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
                        <tbody class="divide-y divide-slate-100">
                            @foreach($dataMahasiswa as $index => $mhs)
                            @php
                                $jabNama = $mhs->pengurus?->jabatan?->Nama_Jabatan ?? 'Anggota';
                                $jabLower = strtolower($jabNama);
                            @endphp
                            <tr class="hover:bg-[#F8FAFC]">
                                <td class="py-3 px-4 text-center text-[#475569] font-mono">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 font-mono font-bold text-[#0F172A]">{{ $mhs->NIM }}</td>
                                <td class="py-3 px-4 font-bold text-[#0F172A]">{{ $mhs->Nama_Mahasiswa }}</td>
                                <td class="py-3 px-4 text-[#475569]">{{ $mhs->kelas?->Nama_Kelas ?? $mhs->ID_Kelas }}</td>
                                <td class="py-3 px-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-black
                                        {{ str_contains($jabLower, 'ketua') && !str_contains($jabLower, 'wakil') ? 'bg-[#FEF3C7] text-[#B45309] border border-[#FDE68A]' : '' }}
                                        {{ str_contains($jabLower, 'wakil') ? 'bg-[#DBEAFE] text-[#1D4ED8] border border-[#BFDBFE]' : '' }}
                                        {{ str_contains($jabLower, 'sekretaris') || str_contains($jabLower, 'bendahara') ? 'bg-[#DBEAFE] text-[#0369A1] border border-[#BFDBFE]' : '' }}
                                        {{ $jabLower === 'anggota' ? 'bg-[#F8FAFC] text-[#475569] border border-slate-200' : '' }}
                                    ">
                                        {{ $jabNama }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-[#475569]">{{ $mhs->Gender ?? 'Laki-laki' }}</td>
                                <td class="py-3 px-4 text-[#475569]">{{ $mhs->pengurus?->Email ?? $mhs->Email ?? '-' }}</td>
                                <td class="py-3 px-4 text-[#475569] font-mono">{{ $mhs->pengurus?->No_WhatsApp ?? $mhs->No_HP ?? '-' }}</td>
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
                    <p class="font-bold">Dosen Pembimbing / Wali</p>
                    <div class="h-20"></div>
                    <p class="font-bold underline">{{ $activeKelas->Dosen_Wali ?? 'Rahmat Irsyada, M.Pd. / Usep Abdul Rosid, M.Kom.' }}</p>
                    <p>D-III Sistem Informasi POLSUB</p>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
