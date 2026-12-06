<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->query('jenis', 'mahasiswa');
        if ($jenis === 'kelas') {
            $jenis = 'profil';
        }
        $kelasId   = $request->query('kelas');
        $jabatanId = $request->query('jabatan', 'semua');

        $daftarKelas   = Kelas::withCount('mahasiswa')->orderByDesc('Angkatan')->orderBy('Nama_Kelas')->get();
        $daftarJabatan = Jabatan::orderBy('ID_Jabatan')->get();
        $activeKelas   = $kelasId ? $daftarKelas->firstWhere('ID_Kelas', $kelasId) : $daftarKelas->first();

        $dataMahasiswa = $this->queryMahasiswa($kelasId, $jabatanId);

        $dataFound = $jenis === 'profil'
            ? $daftarKelas->isNotEmpty()
            : $dataMahasiswa->isNotEmpty();

        return view('laporan.index', [
            'jenis'         => $jenis,
            'kelasId'       => $kelasId,
            'jabatanId'     => $jabatanId,
            'daftarKelas'   => $daftarKelas,
            'daftarJabatan' => $daftarJabatan,
            'activeKelas'   => $activeKelas,
            'dataMahasiswa' => $dataMahasiswa,
            'dataFound'     => $dataFound,
        ]);
    }

    public function mahasiswaPdf(Request $request)
    {
        $kelasId   = $request->query('kelas');
        $jabatanId = $request->query('jabatan', 'semua');

        $dataMahasiswa = $this->queryMahasiswa($kelasId, $jabatanId);
        $kelasDipilih  = $kelasId ? Kelas::find($kelasId) : null;

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.pdf-mahasiswa', [
                'dataMahasiswa' => $dataMahasiswa,
                'kelasDipilih'  => $kelasDipilih,
                'autoPrint'     => false,
            ]);
            return $pdf->download('Laporan_Mahasiswa_' . date('Ymd_His') . '.pdf');
        }

        return view('laporan.pdf-mahasiswa', [
            'dataMahasiswa' => $dataMahasiswa,
            'kelasDipilih'  => $kelasDipilih,
            'autoPrint'     => true,
        ]);
    }

    public function mahasiswaExcel(Request $request)
    {
        $jenis     = $request->query('jenis', 'mahasiswa');
        $kelasId   = $request->query('kelas');
        $jabatanId = $request->query('jabatan', 'semua');

        $filename = 'laporan_' . ($jenis === 'profil' ? 'profil' : 'mahasiswa') . '_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($jenis, $kelasId, $jabatanId) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            if ($jenis === 'profil') {
                $daftarKelas = Kelas::withCount('mahasiswa')
                    ->when($kelasId, fn ($q) => $q->where('ID_Kelas', $kelasId))
                    ->orderByDesc('Angkatan')
                    ->get();

                fputcsv($handle, ['NO', 'ID KELAS', 'NAMA KELAS', 'PROGRAM STUDI', 'JURUSAN', 'INSTITUSI', 'ANGKATAN', 'DOSEN WALI', 'JUMLAH MAHASISWA']);
                $no = 1;
                foreach ($daftarKelas as $k) {
                    fputcsv($handle, [
                        $no++,
                        $k->ID_Kelas,
                        $k->Nama_Kelas,
                        $k->Program_Studi,
                        $k->Jurusan ?? 'Jurusan Teknologi Informasi dan Komputer',
                        $k->Institusi ?? 'Politeknik Negeri Subang',
                        $k->Angkatan,
                        $k->Dosen_Wali ?? '-',
                        $k->mahasiswa_count,
                    ]);
                }
            } else {
                $dataMahasiswa = $this->queryMahasiswa($kelasId, $jabatanId);
                fputcsv($handle, ['NO', 'NIM', 'NAMA MAHASISWA', 'KELAS', 'JABATAN', 'JENIS KELAMIN', 'EMAIL', 'NO HP']);
                $no = 1;
                foreach ($dataMahasiswa as $mhs) {
                    fputcsv($handle, [
                        $no++,
                        $mhs->NIM,
                        $mhs->Nama_Mahasiswa,
                        $mhs->kelas->Nama_Kelas ?? $mhs->ID_Kelas,
                        $mhs->pengurus?->jabatan?->Nama_Jabatan ?? 'Anggota',
                        $mhs->Gender ?? 'Laki-laki',
                        $mhs->pengurus?->Email ?? $mhs->Email ?? '-',
                        $mhs->pengurus?->No_WhatsApp ?? $mhs->No_HP ?? '-',
                    ]);
                }
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function kelasPdf()
    {
        $daftarKelas = Kelas::withCount('mahasiswa')
            ->with(['mahasiswa.pengurus.jabatan'])
            ->orderByDesc('Angkatan')
            ->orderBy('Nama_Kelas')
            ->get();

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.pdf-kelas', [
                'daftarKelas' => $daftarKelas,
                'autoPrint'   => false,
            ]);
            return $pdf->download('Laporan_Profil_Kelas_' . date('Ymd_His') . '.pdf');
        }

        return view('laporan.pdf-kelas', [
            'daftarKelas' => $daftarKelas,
            'autoPrint'   => true,
        ]);
    }

    private function queryMahasiswa(?string $kelasId, ?string $jabatanId)
    {
        return Mahasiswa::with(['kelas', 'pengurus.jabatan'])
            ->when($kelasId, fn ($q) => $q->where('ID_Kelas', $kelasId))
            ->when($jabatanId && $jabatanId !== 'semua', function ($q) use ($jabatanId) {
                if ($jabatanId === 'pengurus') {
                    $q->has('pengurus');
                } elseif ($jabatanId === 'anggota') {
                    $q->doesntHave('pengurus');
                } else {
                    $q->whereHas('pengurus', fn ($sub) => $sub->where('ID_Jabatan', $jabatanId));
                }
            })
            ->orderBy('Nama_Mahasiswa')
            ->get();
    }
}
