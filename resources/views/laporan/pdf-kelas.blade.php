<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi Profil Kelas</title>
    <style>
        @page { size: A4 portrait; margin: 1.8cm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #0f172a; margin: 20px; line-height: 1.45; }
        .kop { text-align: center; border-bottom: 3px double #0f172a; padding-bottom: 10px; margin-bottom: 16px; }
        .kop .top { font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.4px; }
        .kop h1 { font-size: 15px; margin: 2px 0; text-transform: uppercase; }
        .kop .jur { font-size: 11.5px; font-weight: bold; text-transform: uppercase; }
        .kop p { font-size: 10px; margin: 2px 0 0; color: #475569; }
        .doc-title { text-align: center; margin: 10px 0 14px; }
        .doc-title h2 { font-size: 13px; text-transform: uppercase; text-decoration: underline; margin: 0 0 2px; }
        .section-title { font-size: 11px; font-weight: bold; color: #1e3a8a; text-transform: uppercase; margin: 16px 0 6px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.data th, table.data td { border: 1px solid #94a3b8; padding: 6px 8px; text-align: left; vertical-align: top; font-size: 10.5px; }
        table.data thead th { background-color: #1e3a8a; color: #ffffff; font-weight: bold; text-transform: uppercase; font-size: 9.5px; }
        table.spec th { background-color: #f8fafc; color: #334155; width: 24%; font-weight: bold; }
        .ttd { width: 100%; border-collapse: collapse; margin-top: 30px; font-size: 11px; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; }
        .ttd-space { height: 52px; }
        .footer { margin-top: 18px; border-top: 1px solid #cbd5e1; padding-top: 6px; text-align: right; font-size: 9.5px; color: #475569; }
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
        <p>Program Studi {{ $activeKelas->Program_Studi ?? 'D-III Sistem Informasi' }} &bull; Dicetak pada {{ $printedAt }}</p>
    </div>

    <div class="doc-title">
        <h2>Laporan Resmi Profil dan Rekapitulasi Kelas</h2>
    </div>

    @forelse($filteredKelas as $kls)
        @php
            $mhsKelas = $kls->mahasiswa;
            $pengurus = $mhsKelas->filter(fn ($m) => $m->pengurus !== null);
            $putra    = $mhsKelas->filter(fn ($m) => ($m->Gender ?? 'Laki-laki') === 'Laki-laki')->count();
            $putri    = $mhsKelas->filter(fn ($m) => $m->Gender === 'Perempuan')->count();
        @endphp

        <div class="section-title">Identitas Kelas: {{ $kls->Nama_Kelas }} ({{ $kls->ID_Kelas }})</div>
        <table class="data spec">
            <tbody>
                <tr>
                    <th>Kode / Nama Kelas</th>
                    <td><strong>{{ $kls->Nama_Kelas }}</strong> ({{ $kls->ID_Kelas }})</td>
                    <th>Tahun Angkatan</th>
                    <td>{{ $kls->Angkatan }}</td>
                </tr>
                <tr>
                    <th>Program Studi</th>
                    <td>{{ $kls->Program_Studi }}</td>
                    <th>Wali Dosen</th>
                    <td>{{ $kls->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}</td>
                </tr>
                <tr>
                    <th>Jurusan</th>
                    <td>{{ $kls->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}</td>
                    <th>Institusi</th>
                    <td>{{ $kls->Institusi ?? 'Politeknik Negeri Subang' }}</td>
                </tr>
                <tr>
                    <th>Komposisi Mahasiswa</th>
                    <td colspan="3">
                        <strong>{{ $kls->mahasiswa_count }} Mahasiswa</strong>
                        ({{ $putra }} Laki-laki, {{ $putri }} Perempuan, {{ $pengurus->count() }} Pengurus Inti)
                    </td>
                </tr>
                <tr>
                    <th>Deskripsi Resmi</th>
                    <td colspan="3">{{ $kls->Deskripsi ?: '-' }}</td>
                </tr>
            </tbody>
        </table>

        @if($pengurus->isNotEmpty())
            <div class="section-title">Pengurus Aktif ({{ $kls->Nama_Kelas }})</div>
            <table class="data">
                <thead>
                    <tr>
                        <th style="width: 30px; text-align: center;">No</th>
                        <th style="width: 90px;">NIM</th>
                        <th>Nama Lengkap</th>
                        <th style="width: 120px;">Jabatan</th>
                        <th style="width: 110px;">No. WhatsApp</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengurus->values() as $idx => $pg)
                        <tr>
                            <td style="text-align: center;">{{ $idx + 1 }}</td>
                            <td style="font-family: monospace;">{{ $pg->NIM }}</td>
                            <td><strong>{{ $pg->Nama_Mahasiswa }}</strong></td>
                            <td>{{ $pg->pengurus?->jabatan?->Nama_Jabatan ?? 'Pengurus' }}</td>
                            <td style="font-family: monospace;">{{ $pg->pengurus?->No_WhatsApp ?? $pg->No_HP ?? '-' }}</td>
                            <td>{{ $pg->pengurus?->Email ?? $pg->Email ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @empty
        <p style="text-align: center; color: #475569;">Belum ada data profil kelas.</p>
    @endforelse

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
