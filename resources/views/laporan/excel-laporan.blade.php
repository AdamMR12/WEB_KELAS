@php echo "\xEF\xBB\xBF"; @endphp<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:x="urn:schemas-microsoft-com:office:excel"
      xmlns="http://www.w3.org/TR/REC-html40"
      lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $jenis === 'profil' ? 'Laporan Profil Kelas' : 'Laporan Data Mahasiswa' }}</title>
    @verbatim
    <!--[if gte mso 9]>
    <xml>
        <x:ExcelWorkbook>
            <x:ExcelWorksheets>
                <x:ExcelWorksheet>
                    <x:Name>Laporan Web Kelas</x:Name>
                    <x:WorksheetOptions>
                        <x:DisplayGridlines/>
                        <x:FreezePanes/>
                    </x:WorksheetOptions>
                </x:ExcelWorksheet>
            </x:ExcelWorksheets>
        </x:ExcelWorkbook>
    </xml>
    <![endif]-->
    @endverbatim
    <style>
        body { font-family: Calibri, Arial, sans-serif; font-size: 11pt; color: #0f172a; }
        table { border-collapse: collapse; }
        .kop { font-size: 13pt; font-weight: bold; text-align: center; background-color: #1e3a8a; color: #ffffff; padding: 8px; }
        .subkop { font-size: 10.5pt; font-weight: bold; text-align: center; background-color: #dbeafe; color: #1e3a8a; padding: 6px; }
        .meta-lbl { font-weight: bold; background-color: #f8fafc; color: #334155; border: 1px solid #cbd5e1; padding: 4px 6px; }
        .meta-val { background-color: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; padding: 4px 6px; }
        .th-main { background-color: #1d4ed8; color: #ffffff; font-weight: bold; border: 1px solid #1e3a8a; padding: 6px; text-align: center; }
        .td-cell { border: 1px solid #cbd5e1; padding: 5px 6px; vertical-align: top; }
        .zebra { background-color: #f8fafc; }
        .summary-lbl { background-color: #fef3c7; color: #92400e; font-weight: bold; border: 1px solid #fde68a; padding: 5px 6px; text-align: center; }
        .summary-val { background-color: #ffffff; color: #0f172a; font-weight: bold; border: 1px solid #fde68a; padding: 5px 6px; text-align: center; }
        .text-cell { mso-number-format: '\@'; }
    </style>
</head>
<body>
@if($jenis === 'profil')
    <table>
        <tr>
            <td colspan="10" class="kop">{{ strtoupper($activeKelas->Institusi ?? 'POLITEKNIK NEGERI SUBANG') }} &bull; {{ strtoupper($activeKelas->Jurusan ?? 'JURUSAN TEKNOLOGI INFORMASI DAN KOMPUTER') }}</td>
        </tr>
        <tr>
            <td colspan="10" class="subkop">LAPORAN RESMI PROFIL &amp; REKAPITULASI KELAS ({{ strtoupper($kelasLabel) }})</td>
        </tr>
        <tr>
            <td colspan="2" class="meta-lbl">Tanggal Ekspor</td>
            <td colspan="3" class="meta-val">{{ $printedAt }}</td>
            <td colspan="2" class="meta-lbl">Diekspor Oleh</td>
            <td colspan="3" class="meta-val">{{ $printedBy }}</td>
        </tr>
        <tr><td colspan="10">&nbsp;</td></tr>
        <thead>
            <tr>
                <th class="th-main">No</th>
                <th class="th-main">ID Kelas</th>
                <th class="th-main">Nama Kelas</th>
                <th class="th-main">Program Studi</th>
                <th class="th-main">Jurusan</th>
                <th class="th-main">Institusi</th>
                <th class="th-main">Angkatan</th>
                <th class="th-main">Wali Dosen</th>
                <th class="th-main">Total Mahasiswa</th>
                <th class="th-main">Deskripsi Kelas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($filteredKelas as $idx => $k)
                <tr class="{{ $idx % 2 === 1 ? 'zebra' : '' }}">
                    <td class="td-cell" style="text-align: center;">{{ $idx + 1 }}</td>
                    <td class="td-cell text-cell">{{ $k->ID_Kelas }}</td>
                    <td class="td-cell"><strong>{{ $k->Nama_Kelas }}</strong></td>
                    <td class="td-cell">{{ $k->Program_Studi }}</td>
                    <td class="td-cell">{{ $k->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer' }}</td>
                    <td class="td-cell">{{ $k->Institusi ?? 'Politeknik Negeri Subang' }}</td>
                    <td class="td-cell" style="text-align: center;">{{ $k->Angkatan }}</td>
                    <td class="td-cell">{{ $k->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}</td>
                    <td class="td-cell" style="text-align: center;">{{ $k->mahasiswa_count }}</td>
                    <td class="td-cell">{{ $k->Deskripsi ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <table>
        <tr>
            <td colspan="12" class="kop">{{ strtoupper($activeKelas->Institusi ?? 'POLITEKNIK NEGERI SUBANG') }} &bull; {{ strtoupper($activeKelas->Jurusan ?? 'JURUSAN TEKNOLOGI INFORMASI DAN KOMPUTER') }}</td>
        </tr>
        <tr>
            <td colspan="12" class="subkop">LAPORAN RESMI DATA MAHASISWA &amp; STRUKTUR KEPENGURUSAN KELAS</td>
        </tr>
        <tr>
            <td colspan="2" class="meta-lbl">Cakupan Kelas</td>
            <td colspan="4" class="meta-val">{{ $kelasLabel }}</td>
            <td colspan="2" class="meta-lbl">Tanggal Ekspor</td>
            <td colspan="4" class="meta-val">{{ $printedAt }}</td>
        </tr>
        <tr>
            <td colspan="2" class="meta-lbl">Filter Jabatan</td>
            <td colspan="4" class="meta-val">{{ $jabatanLabel }}</td>
            <td colspan="2" class="meta-lbl">Wali Dosen</td>
            <td colspan="4" class="meta-val">{{ $activeKelas->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}</td>
        </tr>
        <tr><td colspan="12">&nbsp;</td></tr>
        <tr>
            <td colspan="2" class="summary-lbl">Total Mahasiswa</td>
            <td colspan="2" class="summary-lbl">Pengurus Inti</td>
            <td colspan="2" class="summary-lbl">Anggota Biasa</td>
            <td colspan="2" class="summary-lbl">Laki-laki</td>
            <td colspan="2" class="summary-lbl">Perempuan</td>
            <td colspan="2" class="summary-lbl">CV Tersedia</td>
        </tr>
        <tr>
            <td colspan="2" class="summary-val">{{ $ringkasan['total'] }}</td>
            <td colspan="2" class="summary-val">{{ $ringkasan['pengurus'] }}</td>
            <td colspan="2" class="summary-val">{{ $ringkasan['anggota'] }}</td>
            <td colspan="2" class="summary-val">{{ $ringkasan['laki_laki'] }}</td>
            <td colspan="2" class="summary-val">{{ $ringkasan['perempuan'] }}</td>
            <td colspan="2" class="summary-val">{{ $ringkasan['cv'] }}</td>
        </tr>
        <tr><td colspan="12">&nbsp;</td></tr>
        <thead>
            <tr>
                <th class="th-main">No</th>
                <th class="th-main">NIM</th>
                <th class="th-main">Nama Mahasiswa</th>
                <th class="th-main">Kelas</th>
                <th class="th-main">Angkatan</th>
                <th class="th-main">Jabatan</th>
                <th class="th-main">Jenis Kelamin</th>
                <th class="th-main">Tanggal Lahir</th>
                <th class="th-main">Email</th>
                <th class="th-main">No. WhatsApp / HP</th>
                <th class="th-main">Alamat Domisili</th>
                <th class="th-main">Status Berkas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataMahasiswa as $idx => $mhs)
                @php
                    $berkas = [];
                    if (!empty($mhs->Foto)) $berkas[] = 'Foto';
                    if (!empty($mhs->CV)) $berkas[] = 'CV';
                    $berkasStr = !empty($berkas) ? implode(' + ', $berkas) : 'Belum Lengkap';
                @endphp
                <tr class="{{ $idx % 2 === 1 ? 'zebra' : '' }}">
                    <td class="td-cell" style="text-align: center;">{{ $idx + 1 }}</td>
                    <td class="td-cell text-cell"><strong>{{ $mhs->NIM }}</strong></td>
                    <td class="td-cell">{{ $mhs->Nama_Mahasiswa }}</td>
                    <td class="td-cell">{{ $mhs->kelas?->Nama_Kelas ?? $mhs->ID_Kelas }}</td>
                    <td class="td-cell" style="text-align: center;">{{ $mhs->kelas?->Angkatan ?? '-' }}</td>
                    <td class="td-cell">{{ $mhs->pengurus?->jabatan?->Nama_Jabatan ?? 'Anggota' }}</td>
                    <td class="td-cell">{{ $mhs->Gender ?? 'Laki-laki' }}</td>
                    <td class="td-cell">{{ $mhs->Tanggal_Lahir ? $mhs->Tanggal_Lahir->format('d/m/Y') : '-' }}</td>
                    <td class="td-cell">{{ $mhs->pengurus?->Email ?? $mhs->Email ?? '-' }}</td>
                    <td class="td-cell text-cell">{{ $mhs->pengurus?->No_WhatsApp ?? $mhs->No_HP ?? '-' }}</td>
                    <td class="td-cell">{{ $mhs->Alamat_Domisili ?: '-' }}</td>
                    <td class="td-cell">{{ $berkasStr }}</td>
                </tr>
            @endforeach
        </tbody>
        <tr><td colspan="12">&nbsp;</td></tr>
        <tr>
            <td colspan="6" style="text-align: center;">
                Mengetahui, <strong>Ketua Kelas</strong><br><br><br>
                <strong>{{ $ketuaKelas?->Nama_Mahasiswa ?? 'Ketua Kelas' }}</strong> (NIM. {{ $ketuaKelas?->NIM ?? '-' }})
            </td>
            <td colspan="6" style="text-align: center;">
                Subang, {{ $printedDate }} &bull; <strong>Wali Dosen</strong><br><br><br>
                <strong>{{ $activeKelas->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}</strong>
            </td>
        </tr>
    </table>
@endif
</body>
</html>
