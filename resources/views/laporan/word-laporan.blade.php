<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40"
      lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $jenis === 'profil' ? 'Laporan Resmi Profil Kelas' : 'Laporan Resmi Data Mahasiswa & Kepengurusan' }}</title>
    <!--[if gte mso 9]>
    <xml>
        <w:WordDocument>
            <w:View>Print</w:View>
            <w:Zoom>100</w:Zoom>
            <w:DoNotOptimizeForBrowser/>
        </w:WordDocument>
    </xml>
    <![endif]-->
    <style>
        @page {
            size: {{ $jenis === 'profil' ? 'A4 portrait' : 'A4 landscape' }};
            margin: 1.8cm 1.8cm 1.8cm 1.8cm;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            color: #0f172a;
            line-height: 1.45;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #0f172a;
            margin-bottom: 14pt;
        }
        .kop-title-top {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5pt;
        }
        .kop-institusi {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 2pt 0;
        }
        .kop-jurusan {
            font-size: 11.5pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .kop-sub {
            font-size: 9.5pt;
            color: #334155;
            padding-bottom: 8pt;
        }
        .doc-heading {
            text-align: center;
            margin: 10pt 0 12pt 0;
        }
        .doc-heading h1 {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0 0 3pt 0;
        }
        .doc-heading p {
            font-size: 10pt;
            margin: 0;
            color: #334155;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12pt;
            font-family: Calibri, Arial, sans-serif;
            font-size: 9.5pt;
        }
        .meta-table td {
            padding: 3pt 6pt;
            vertical-align: top;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14pt;
            font-family: Calibri, Arial, sans-serif;
            font-size: 9.5pt;
        }
        .summary-table th, .summary-table td {
            border: 1px solid #94a3b8;
            padding: 5pt 8pt;
            text-align: center;
        }
        .summary-table th {
            background-color: #dbeafe;
            color: #1e3a8a;
            font-weight: bold;
            font-size: 8.5pt;
            text-transform: uppercase;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6pt;
            font-family: Calibri, Arial, sans-serif;
            font-size: 9.5pt;
        }
        .data-table th, .data-table td {
            border: 1px solid #64748b;
            padding: 5pt 7pt;
            vertical-align: top;
        }
        .data-table thead th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            font-size: 9pt;
            text-transform: uppercase;
        }
        .zebra {
            background-color: #f8fafc;
        }
        .section-label {
            font-family: Calibri, Arial, sans-serif;
            font-size: 10.5pt;
            font-weight: bold;
            color: #1e3a8a;
            margin: 14pt 0 5pt 0;
            text-transform: uppercase;
        }
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 26pt;
            font-size: 10.5pt;
        }
        .ttd-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 0 12pt;
        }
        .ttd-space {
            height: 54pt;
        }
        .footer-note {
            margin-top: 18pt;
            border-top: 1px solid #cbd5e1;
            padding-top: 6pt;
            font-family: Calibri, Arial, sans-serif;
            font-size: 8.5pt;
            color: #475569;
            text-align: right;
        }
    </style>
</head>
<body>

    {{-- KOP SURAT RESMI --}}
    <table class="kop-table">
        <tr>
            <td style="text-align: center;">
                <div class="kop-title-top">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</div>
                <div class="kop-institusi">{{ $activeKelas->Institusi ?? 'Politeknik Negeri Subang' }}</div>
                <div class="kop-jurusan">{{ $activeKelas->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}</div>
                <div class="kop-sub">
                    Program Studi {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi' }} &bull; Jl. Brigjen Katamso No. 37 Dangdeur, Subang
                </div>
            </td>
        </tr>
    </table>

    {{-- JUDUL DOKUMEN --}}
    <div class="doc-heading">
        <h1>
            {{ $jenis === 'profil' ? 'Laporan Resmi Profil & Rekapitulasi Kelas' : 'Laporan Resmi Daftar Mahasiswa & Kepengurusan Kelas' }}
        </h1>
        <p>Sistem Informasi Akademik Kelas &bull; Arsip Administrasi Kelompok 4</p>
    </div>

    {{-- METADATA DOKUMEN --}}
    <table class="meta-table">
        <tr>
            <td style="width: 18%;"><strong>Jenis Dokumen</strong></td>
            <td style="width: 32%;">: {{ $jenis === 'profil' ? 'Profil Resmi Kelas' : 'Data Mahasiswa dan Pengurus' }}</td>
            <td style="width: 18%;"><strong>Tanggal Cetak</strong></td>
            <td style="width: 32%;">: {{ $printedAt }}</td>
        </tr>
        <tr>
            <td><strong>Cakupan Kelas</strong></td>
            <td>: {{ $kelasLabel }}</td>
            <td><strong>Wali Dosen</strong></td>
            <td>: {{ $activeKelas->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}</td>
        </tr>
        <tr>
            <td><strong>Filter Peran</strong></td>
            <td>: {{ $jenis === 'profil' ? 'Seluruh Kelas Terpilih' : $jabatanLabel }}</td>
            <td><strong>Dicetak Oleh</strong></td>
            <td>: {{ $printedBy }}</td>
        </tr>
    </table>

    @if($jenis === 'profil')
        @foreach($filteredKelas as $kls)
            @php
                $mhsKelas  = $kls->mahasiswa;
                $pengurus  = $mhsKelas->filter(fn ($m) => $m->pengurus !== null);
                $putra     = $mhsKelas->filter(fn ($m) => ($m->Gender ?? 'Laki-laki') === 'Laki-laki')->count();
                $putri     = $mhsKelas->filter(fn ($m) => $m->Gender === 'Perempuan')->count();
            @endphp

            <div class="section-label">Identitas Kelas: {{ $kls->Nama_Kelas }} ({{ $kls->ID_Kelas }})</div>
            <table class="data-table">
                <tbody>
                    <tr>
                        <th style="width: 28%; background-color: #f1f5f9; color: #0f172a; text-align: left;">Kode / Nama Kelas</th>
                        <td><strong>{{ $kls->Nama_Kelas }}</strong> ({{ $kls->ID_Kelas }})</td>
                        <th style="width: 22%; background-color: #f1f5f9; color: #0f172a; text-align: left;">Tahun Angkatan</th>
                        <td>{{ $kls->Angkatan }}</td>
                    </tr>
                    <tr class="zebra">
                        <th style="background-color: #f1f5f9; color: #0f172a; text-align: left;">Program Studi</th>
                        <td>{{ $kls->Program_Studi }}</td>
                        <th style="background-color: #f1f5f9; color: #0f172a; text-align: left;">Wali Dosen</th>
                        <td>{{ $kls->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}</td>
                    </tr>
                    <tr>
                        <th style="background-color: #f1f5f9; color: #0f172a; text-align: left;">Jurusan</th>
                        <td>{{ $kls->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}</td>
                        <th style="background-color: #f1f5f9; color: #0f172a; text-align: left;">Institusi</th>
                        <td>{{ $kls->Institusi ?? 'Politeknik Negeri Subang' }}</td>
                    </tr>
                    <tr class="zebra">
                        <th style="background-color: #f1f5f9; color: #0f172a; text-align: left;">Komposisi Mahasiswa</th>
                        <td colspan="3">
                            <strong>{{ $kls->mahasiswa_count }} Mahasiswa</strong>
                            ({{ $putra }} Laki-laki, {{ $putri }} Perempuan, {{ $pengurus->count() }} Pengurus Inti)
                        </td>
                    </tr>
                    <tr>
                        <th style="background-color: #f1f5f9; color: #0f172a; text-align: left;">Deskripsi Resmi</th>
                        <td colspan="3">{{ $kls->Deskripsi ?: 'Wadah pembelajaran kolaboratif Program Studi ' . $kls->Program_Studi . '.' }}</td>
                    </tr>
                </tbody>
            </table>

            @if($pengurus->isNotEmpty())
                <div class="section-label">Susunan Pengurus Aktif ({{ $kls->Nama_Kelas }})</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 30px; text-align: center;">No</th>
                            <th style="width: 95px;">NIM</th>
                            <th>Nama Lengkap</th>
                            <th style="width: 130px;">Jabatan</th>
                            <th style="width: 115px;">No. WhatsApp</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengurus->values() as $idx => $pg)
                            <tr class="{{ $idx % 2 === 1 ? 'zebra' : '' }}">
                                <td style="text-align: center;">{{ $idx + 1 }}</td>
                                <td>{{ $pg->NIM }}</td>
                                <td><strong>{{ $pg->Nama_Mahasiswa }}</strong></td>
                                <td>{{ $pg->pengurus?->jabatan?->Nama_Jabatan ?? 'Pengurus' }}</td>
                                <td>{{ $pg->pengurus?->No_WhatsApp ?? $pg->No_HP ?? '-' }}</td>
                                <td>{{ $pg->pengurus?->Email ?? $pg->Email ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        @endforeach
    @else
        {{-- RINGKASAN STATISTIK --}}
        <table class="summary-table">
            <thead>
                <tr>
                    <th>Total Mahasiswa</th>
                    <th>Pengurus Kelas</th>
                    <th>Anggota Biasa</th>
                    <th>Laki-laki</th>
                    <th>Perempuan</th>
                    <th>Foto Terunggah</th>
                    <th>Berkas CV Tersedia</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>{{ $ringkasan['total'] }}</strong></td>
                    <td><strong>{{ $ringkasan['pengurus'] }}</strong></td>
                    <td>{{ $ringkasan['anggota'] }}</td>
                    <td>{{ $ringkasan['laki_laki'] }}</td>
                    <td>{{ $ringkasan['perempuan'] }}</td>
                    <td>{{ $ringkasan['foto'] }}</td>
                    <td>{{ $ringkasan['cv'] }}</td>
                </tr>
            </tbody>
        </table>

        <div class="section-label">Daftar Lengkap Mahasiswa</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 28px; text-align: center;">No</th>
                    <th style="width: 78px;">NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th style="width: 80px;">Kelas</th>
                    <th style="width: 90px;">Jabatan</th>
                    <th style="width: 56px;">Gender</th>
                    <th style="width: 76px;">Tgl. Lahir</th>
                    <th>Email</th>
                    <th style="width: 85px;">No. HP / WA</th>
                    <th>Alamat Domisili</th>
                    <th style="width: 48px; text-align: center;">CV</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataMahasiswa as $idx => $mhs)
                    <tr class="{{ $idx % 2 === 1 ? 'zebra' : '' }}">
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td>{{ $mhs->NIM }}</td>
                        <td><strong>{{ $mhs->Nama_Mahasiswa }}</strong></td>
                        <td>{{ $mhs->kelas?->Nama_Kelas ?? $mhs->ID_Kelas }}</td>
                        <td>{{ $mhs->pengurus?->jabatan?->Nama_Jabatan ?? 'Anggota' }}</td>
                        <td>{{ $mhs->Gender ?? 'Laki-laki' }}</td>
                        <td>{{ $mhs->Tanggal_Lahir ? $mhs->Tanggal_Lahir->format('d/m/Y') : '-' }}</td>
                        <td>{{ $mhs->pengurus?->Email ?? $mhs->Email ?? '-' }}</td>
                        <td>{{ $mhs->pengurus?->No_WhatsApp ?? $mhs->No_HP ?? '-' }}</td>
                        <td>{{ $mhs->Alamat_Domisili ?: '-' }}</td>
                        <td style="text-align: center;">{{ $mhs->CV ? 'Ada' : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" style="text-align: center;">Tidak ada data mahasiswa sesuai filter yang dipilih.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    {{-- BLOK PENGESAHAN TANDA TANGAN --}}
    <table class="ttd-table">
        <tr>
            <td>
                <div>Mengetahui,</div>
                <div><strong>Ketua Kelas</strong></div>
                <div class="ttd-space"></div>
                <div><strong><u>{{ $ketuaKelas?->Nama_Mahasiswa ?? 'Ketua Kelas' }}</u></strong></div>
                <div>NIM. {{ $ketuaKelas?->NIM ?? '-' }}</div>
            </td>
            <td>
                <div>Subang, {{ $printedDate }}</div>
                <div><strong>Wali Dosen</strong></div>
                <div class="ttd-space"></div>
                <div><strong><u>{{ $activeKelas->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}</u></strong></div>
                <div>{{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi' }} POLSUB</div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Dokumen resmi dihasilkan oleh Sistem Informasi Web Kelas &bull; {{ $printedAt }}
    </div>
</body>
</html>
