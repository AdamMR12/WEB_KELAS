<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $payload = $this->buildReportPayload($request);

        return view('laporan.index', $payload);
    }

    public function mahasiswaPdf(Request $request)
    {
        $payload = $this->buildReportPayload($request, 'mahasiswa');

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.pdf-mahasiswa', array_merge($payload, [
                'autoPrint' => false,
            ]))->setPaper('a4', 'landscape');

            return $pdf->download('Laporan_Mahasiswa_' . date('Ymd_His') . '.pdf');
        }

        return view('laporan.pdf-mahasiswa', array_merge($payload, [
            'autoPrint' => true,
        ]));
    }

    public function kelasPdf(Request $request)
    {
        $payload = $this->buildReportPayload($request, 'profil');

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.pdf-kelas', array_merge($payload, [
                'autoPrint' => false,
            ]))->setPaper('a4', 'portrait');

            return $pdf->download('Laporan_Profil_Kelas_' . date('Ymd_His') . '.pdf');
        }

        return view('laporan.pdf-kelas', array_merge($payload, [
            'autoPrint' => true,
        ]));
    }

    public function exportWord(Request $request)
    {
        $payload = $this->buildReportPayload($request);
        $prefix  = $payload['jenis'] === 'profil' ? 'Laporan_Profil_Kelas_' : 'Laporan_Data_Mahasiswa_';
        $filename = $prefix . date('Ymd_His') . '.doc';

        return response()
            ->view('laporan.word-laporan', $payload)
            ->header('Content-Type', 'application/msword; charset=utf-8')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"")
            ->header('Pragma', 'no-cache')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Expires', '0');
    }

    public function mahasiswaExcel(Request $request)
    {
        $payload  = $this->buildReportPayload($request);
        $prefix   = $payload['jenis'] === 'profil' ? 'Laporan_Profil_Kelas_' : 'Laporan_Data_Mahasiswa_';
        $filename = $prefix . date('Ymd_His') . '.xls';

        return response()
            ->view('laporan.excel-laporan', $payload)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"")
            ->header('Pragma', 'no-cache')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Expires', '0');
    }

    private function buildReportPayload(Request $request, ?string $forcedJenis = null): array
    {
        $jenis = $forcedJenis ?? $request->query('jenis', 'mahasiswa');
        if ($jenis === 'kelas') {
            $jenis = 'profil';
        }
        $kelasId   = $request->query('kelas') ?: null;
        $jabatanId = $request->query('jabatan', 'semua');

        $daftarKelas = Kelas::withCount('mahasiswa')
            ->with(['mahasiswa' => fn ($q) => $q->with('pengurus.jabatan')->orderBy('Nama_Mahasiswa')])
            ->orderByDesc('Angkatan')
            ->orderBy('Nama_Kelas')
            ->get();

        $daftarJabatan = Jabatan::orderBy('ID_Jabatan')->get();
        $activeKelas   = $kelasId ? $daftarKelas->firstWhere('ID_Kelas', $kelasId) : $daftarKelas->first();
        $filteredKelas = $kelasId ? $daftarKelas->where('ID_Kelas', $kelasId)->values() : $daftarKelas;
        $dataMahasiswa = $this->queryMahasiswa($kelasId, $jabatanId);

        $ketuaKelas = $this->resolveKetuaKelas($activeKelas?->ID_Kelas);

        $jabatanLabel = match ($jabatanId) {
            'semua'    => 'Semua Mahasiswa',
            'pengurus' => 'Hanya Pengurus Inti',
            'anggota'  => 'Anggota Biasa Saja',
            default    => $daftarJabatan->firstWhere('ID_Jabatan', $jabatanId)?->Nama_Jabatan ?? 'Semua Mahasiswa',
        };

        $kelasLabel = $kelasId
            ? ($activeKelas ? "{$activeKelas->Nama_Kelas} ({$activeKelas->Angkatan})" : $kelasId)
            : 'Semua Kelas Terdaftar';

        $ringkasan = [
            'total'     => $dataMahasiswa->count(),
            'pengurus'  => $dataMahasiswa->filter(fn ($m) => $m->pengurus !== null)->count(),
            'anggota'   => $dataMahasiswa->filter(fn ($m) => $m->pengurus === null)->count(),
            'laki_laki' => $dataMahasiswa->filter(fn ($m) => ($m->Gender ?? 'Laki-laki') === 'Laki-laki')->count(),
            'perempuan' => $dataMahasiswa->filter(fn ($m) => $m->Gender === 'Perempuan')->count(),
            'foto'      => $dataMahasiswa->filter(fn ($m) => ! empty($m->Foto))->count(),
            'cv'        => $dataMahasiswa->filter(fn ($m) => ! empty($m->CV))->count(),
        ];

        $dataFound = $jenis === 'profil'
            ? $filteredKelas->isNotEmpty()
            : $dataMahasiswa->isNotEmpty();

        return [
            'jenis'         => $jenis,
            'kelasId'       => $kelasId,
            'jabatanId'     => $jabatanId,
            'daftarKelas'   => $daftarKelas,
            'filteredKelas' => $filteredKelas,
            'daftarJabatan' => $daftarJabatan,
            'activeKelas'   => $activeKelas,
            'kelasDipilih'  => $kelasId ? $activeKelas : null,
            'dataMahasiswa' => $dataMahasiswa,
            'ketuaKelas'    => $ketuaKelas,
            'ringkasan'     => $ringkasan,
            'kelasLabel'    => $kelasLabel,
            'jabatanLabel'  => $jabatanLabel,
            'printedAt'     => now()->locale('id')->translatedFormat('d F Y, H:i') . ' WIB',
            'printedDate'   => now()->locale('id')->translatedFormat('d F Y'),
            'printedBy'     => auth()->user()?->name ?? 'Administrator Sistem',
            'dataFound'     => $dataFound,
        ];
    }

    private function resolveKetuaKelas(?string $kelasId): ?Mahasiswa
    {
        return Mahasiswa::with('pengurus.jabatan')
            ->when($kelasId, fn ($q) => $q->where('ID_Kelas', $kelasId))
            ->whereHas('pengurus.jabatan', function ($q) {
                $q->where('Nama_Jabatan', 'like', '%Ketua%')
                  ->where('Nama_Jabatan', 'not like', '%Wakil%');
            })
            ->first();
    }

    private function queryMahasiswa(?string $kelasId, ?string $jabatanId): Collection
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
