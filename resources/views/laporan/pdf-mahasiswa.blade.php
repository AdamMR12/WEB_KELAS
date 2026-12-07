<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Mahasiswa &amp; Kepengurusan Kelas</title>
    <style>
        @page { size: A4 landscape; margin: 1.5cm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #0f172a; margin: 20px; line-height: 1.4; }
        .kop { text-align: center; border-bottom: 3px double #0f172a; padding-bottom: 10px; margin-bottom: 14px; }
        .kop .top { font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.4px; }
        .kop h1 { font-size: 15px; margin: 2px 0; text-transform: uppercase; }
        .kop .jur { font-size: 11.5px; font-weight: bold; text-transform: uppercase; }
        .kop p { font-size: 10px; margin: 2px 0 0; color: #475569; }
        .doc-title { text-align: center; margin: 10px 0 12px; }
        .doc-title h2 { font-size: 13px; text-transform: uppercase; text-decoration: underline; margin: 0 0 2px; }
        .meta { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 10.5px; }
        .meta td { border: none; padding: 2px 4px; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .summary th, .summary td { border: 1px solid #cbd5e1; padding: 5px 6px; text-align: center; font-size: 10px; }
        .summary th { background-color: #dbeafe; color: #1e3a8a; text-transform: uppercase; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.data th, table.data td { border: 1px solid #94a3b8; padding: 6px 7px; text-align: left; vertical-align: top; font-size: 10px; }
        table.data thead th { background-color: #1e3a8a; color: #ffffff; font-weight: bold; text-transform: uppercase; font-size: 9.5px; }
        table.data tbody tr:nth-child(even) { background-color: #f8fafc; }
        .ttd { width: 100%; border-collapse: collapse; margin-top: 28px; font-size: 11px; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; }
        .ttd-space { height: 52px; }
        .footer { margin-top: 16px; border-top: 1px solid #cbd5e1; padding-top: 6px; text-align: right; font-size: 9.5px; color: #475569; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body @if(!empty($autoPrint)) onload="window.print()" @endif>
    @if(!empty($autoPrint))
        <div class="no-print" style="margin-bottom: 14px; text-align: right;">
            <button onclick="window.print()" style="padding: 8px 16px; background: #1d4ed8; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 12px;">
                Simpan / Cetak PDF
            </button>
        </div>
    @endif

    <div class="kop">
        <div class="top">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</div>
        <h1>{{ $activeKelas->Institusi ?? 'Politeknik Negeri Subang' }}</h1>
        <div class="jur">{{ $activeKelas->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}</div>
        <p>Program Studi {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi' }} &bull; Jl. Brigjen Katamso No. 37 Dangdeur, Subang</p>
    </div>

    <div class="doc-title">
        <h2>Laporan Data Mahasiswa dan Kepengurusan Kelas</h2>
    </div>

    <table class="meta">
        <tr>
            <td style="width: 16%;"><strong>Cakupan Kelas</strong></td>
            <td style="width: 34%;">: {{ $kelasLabel }}</td>
            <td style="width: 16%;"><strong>Tanggal Cetak</strong></td>
            <td style="width: 34%;">: {{ $printedAt }}</td>
        </tr>
        <tr>
            <td><strong>Filter Jabatan</strong></td>
            <td>: {{ $jabatanLabel }}</td>
            <td><strong>Wali Dosen</strong></td>
            <td>: {{ $activeKelas->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}</td>
        </tr>
    </table>

    <table class="summary">
        <thead>
            <tr>
                <th>Total Data</th>
                <th>Pengurus Inti</th>
                <th>Anggota Biasa</th>
                <th>Laki-laki</th>
                <th>Perempuan</th>
                <th>Foto Tersedia</th>
                <th>CV Tersedia</th>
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

    <table class="data">
        <thead>
            <tr>
                <th style="width: 28px; text-align: center;">No</th>
                <th style="width: 78px;">NIM</th>
                <th>Nama Mahasiswa</th>
                <th style="width: 82px;">Kelas</th>
                <th style="width: 88px;">Jabatan</th>
                <th style="width: 58px;">Gender</th>
                <th style="width: 72px;">Tgl. Lahir</th>
                <th>Email</th>
                <th style="width: 86px;">No. HP / WA</th>
                <th>Alamat Domisili</th>
                <th style="width: 40px; text-align: center;">CV</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataMahasiswa as $idx => $mhs)
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td style="font-family: monospace; font-weight: bold;">{{ $mhs->NIM }}</td>
                    <td><strong>{{ $mhs->Nama_Mahasiswa }}</strong></td>
                    <td>{{ $mhs->kelas->Nama_Kelas ?? $mhs->ID_Kelas }}</td>
                    <td>{{ $mhs->pengurus?->jabatan?->Nama_Jabatan ?? 'Anggota' }}</td>
                    <td>{{ $mhs->Gender ?? 'Laki-laki' }}</td>
                    <td>{{ $mhs->Tanggal_Lahir ? $mhs->Tanggal_Lahir->format('d/m/Y') : '-' }}</td>
                    <td>{{ $mhs->pengurus?->Email ?? $mhs->Email ?? '-' }}</td>
                    <td style="font-family: monospace;">{{ $mhs->pengurus?->No_WhatsApp ?? $mhs->No_HP ?? '-' }}</td>
                    <td>{{ $mhs->Alamat_Domisili ?: '-' }}</td>
                    <td style="text-align: center;">{{ $mhs->CV ? 'Ada' : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center;">Tidak ada data mahasiswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="ttd">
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

    <div class="footer">
        Dokumen resmi dihasilkan melalui Sistem Informasi Web Kelas &bull; {{ $printedBy }}
    </div>
</body>
</html>
