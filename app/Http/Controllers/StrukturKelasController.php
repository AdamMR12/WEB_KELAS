<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class StrukturKelasController extends Controller
{
    private const SINGLE_ROLES = ['ketua', 'ketua kelas', 'wakil ketua', 'wakil ketua kelas', 'sekretaris', 'bendahara'];

    /**
     * Menampilkan bagan hierarkis Struktur Kelas & Kepengurusan (untuk Admin & User).
     */
    public function index(Request $request)
    {
        $selectedKelasId = $request->query('kelas');

        $daftarKelas = Schema::hasTable('kelas')
            ? Kelas::withCount('mahasiswa')
                ->orderByDesc('Angkatan')
                ->orderBy('Nama_Kelas')
                ->get()
            : collect();

        $activeKelas = $selectedKelasId
            ? $daftarKelas->firstWhere('ID_Kelas', $selectedKelasId)
            : $daftarKelas->first();

        $effectiveKelasId = $activeKelas?->ID_Kelas;

        $daftarMahasiswa = Schema::hasTable('mahasiswa')
            ? Mahasiswa::with(['kelas', 'pengurus.jabatan'])
                ->when($effectiveKelasId, fn ($q) => $q->where('ID_Kelas', $effectiveKelasId))
                ->orderBy('Nama_Mahasiswa')
                ->get()
            : collect();

        $structure = [
            'Dosen Wali'  => $activeKelas?->Dosen_Wali ?: 'Rahmat Irsyada, M.Pd. & Usep Abdul Rosid, M.Kom.',
            'Ketua'       => null,
            'Wakil Ketua' => null,
            'Sekretaris'  => null,
            'Bendahara'   => null,
            'Lainnya'     => collect(),
            'Anggota'     => collect(),
        ];

        foreach ($daftarMahasiswa as $mhs) {
            $jabatanName = strtolower(trim($mhs->pengurus?->jabatan?->Nama_Jabatan ?? ''));

            if ($jabatanName !== '' && str_contains($jabatanName, 'wakil') && ! $structure['Wakil Ketua']) {
                $structure['Wakil Ketua'] = $mhs;
            } elseif ($jabatanName !== '' && str_contains($jabatanName, 'ketua') && ! str_contains($jabatanName, 'wakil') && ! $structure['Ketua']) {
                $structure['Ketua'] = $mhs;
            } elseif ($jabatanName !== '' && str_contains($jabatanName, 'sekretaris') && ! $structure['Sekretaris']) {
                $structure['Sekretaris'] = $mhs;
            } elseif ($jabatanName !== '' && str_contains($jabatanName, 'bendahara') && ! $structure['Bendahara']) {
                $structure['Bendahara'] = $mhs;
            } elseif ($jabatanName !== '') {
                $structure['Lainnya']->push($mhs);
            } else {
                $structure['Anggota']->push($mhs);
            }
        }

        $isComplete = $structure['Ketua'] !== null
            && $structure['Wakil Ketua'] !== null
            && $structure['Sekretaris'] !== null
            && $structure['Bendahara'] !== null;

        $isAdmin = auth()->user()?->isAdmin() ?? false;
        $daftarJabatan = ($isAdmin && Schema::hasTable('jabatan'))
            ? Jabatan::orderBy('ID_Jabatan')->get()
            : collect();

        $kandidatMahasiswa = ($isAdmin && Schema::hasTable('mahasiswa'))
            ? Mahasiswa::with(['kelas', 'pengurus.jabatan'])
                ->when($effectiveKelasId, fn ($q) => $q->where('ID_Kelas', $effectiveKelasId))
                ->orderBy('Nama_Mahasiswa')
                ->get()
            : collect();

        return view('struktur-kelas.index', [
            'isAdmin'           => $isAdmin,
            'daftarKelas'       => $daftarKelas,
            'activeKelas'       => $activeKelas,
            'selectedKelasId'   => $effectiveKelasId,
            'structure'         => $structure,
            'isComplete'        => $isComplete,
            'daftarJabatan'     => $daftarJabatan,
            'kandidatMahasiswa' => $kandidatMahasiswa,
        ]);
    }

    /**
     * Menambahkan, menetapkan, atau mencabut jabatan pengurus kelas (khusus Admin).
     */
    public function storePengurus(Request $request)
    {
        $validated = $request->validate([
            'NIM'         => ['required', 'string', 'max:15', 'exists:mahasiswa,NIM'],
            'ID_Jabatan'  => ['required', 'string'],
            'No_WhatsApp' => ['nullable', 'string', 'max:20'],
            'Email'       => ['nullable', 'email', 'max:100'],
        ], [
            'NIM.required'        => 'Silakan pilih mahasiswa terlebih dahulu.',
            'NIM.exists'          => 'NIM mahasiswa tidak ditemukan.',
            'ID_Jabatan.required' => 'Silakan pilih jabatan kepengurusan.',
            'Email.email'         => 'Format alamat email tidak valid.',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($validated['NIM']);

        if ($validated['ID_Jabatan'] === 'anggota') {
            Pengurus::where('NIM', $mahasiswa->NIM)->delete();

            return redirect()
                ->route('struktur-kelas.index', ['kelas' => $mahasiswa->ID_Kelas])
                ->with('success', "{$mahasiswa->Nama_Mahasiswa} dikembalikan menjadi Anggota Biasa.");
        }

        $jabatan = Jabatan::find($validated['ID_Jabatan']);
        if (! $jabatan) {
            return redirect()
                ->route('struktur-kelas.index', ['kelas' => $mahasiswa->ID_Kelas])
                ->with('error', 'Jabatan yang dipilih tidak valid.');
        }

        $namaJabatanLower = strtolower(trim($jabatan->Nama_Jabatan));
        if (in_array($namaJabatanLower, self::SINGLE_ROLES, true)) {
            $conflict = Pengurus::with('mahasiswa')
                ->where('ID_Jabatan', $jabatan->ID_Jabatan)
                ->where('NIM', '!=', $mahasiswa->NIM)
                ->whereHas('mahasiswa', fn ($q) => $q->where('ID_Kelas', $mahasiswa->ID_Kelas))
                ->first();

            if ($conflict) {
                $holder = $conflict->mahasiswa?->Nama_Mahasiswa ?? $conflict->NIM;
                return redirect()
                    ->route('struktur-kelas.index', ['kelas' => $mahasiswa->ID_Kelas])
                    ->with('error', "Pilih Jabatan Lain! Jabatan '{$jabatan->Nama_Jabatan}' sudah dipegang oleh {$holder}.");
            }
        }

        Pengurus::updateOrCreate(
            ['NIM' => $mahasiswa->NIM],
            [
                'ID_Jabatan'  => $jabatan->ID_Jabatan,
                'No_WhatsApp' => $validated['No_WhatsApp'] ?: ($mahasiswa->No_HP ?? null),
                'Email'       => $validated['Email'] ?: ($mahasiswa->Email ?? null),
            ]
        );

        return redirect()
            ->route('struktur-kelas.index', ['kelas' => $mahasiswa->ID_Kelas])
            ->with('success', "Jabatan {$jabatan->Nama_Jabatan} berhasil diberikan kepada {$mahasiswa->Nama_Mahasiswa}.");
    }

    /**
     * Memperbarui jabatan atau kontak pengurus (khusus Admin).
     */
    public function updatePengurus(Request $request, string $nim)
    {
        $pengurus = Pengurus::with('mahasiswa')->findOrFail($nim);

        $validated = $request->validate([
            'ID_Jabatan'  => ['required', 'integer', 'exists:jabatan,ID_Jabatan'],
            'No_WhatsApp' => ['nullable', 'string', 'max:20'],
            'Email'       => ['nullable', 'email', 'max:100'],
        ]);

        $jabatan = Jabatan::findOrFail($validated['ID_Jabatan']);
        $namaJabatanLower = strtolower(trim($jabatan->Nama_Jabatan));

        if (in_array($namaJabatanLower, self::SINGLE_ROLES, true)) {
            $conflict = Pengurus::with('mahasiswa')
                ->where('ID_Jabatan', $jabatan->ID_Jabatan)
                ->where('NIM', '!=', $nim)
                ->whereHas('mahasiswa', fn ($q) => $q->where('ID_Kelas', $pengurus->mahasiswa?->ID_Kelas))
                ->first();

            if ($conflict) {
                $holder = $conflict->mahasiswa?->Nama_Mahasiswa ?? $conflict->NIM;
                return redirect()
                    ->route('struktur-kelas.index')
                    ->with('error', "Pilih Jabatan Lain! Jabatan '{$jabatan->Nama_Jabatan}' sudah dipegang oleh {$holder}.");
            }
        }

        $pengurus->update([
            'ID_Jabatan'  => $validated['ID_Jabatan'],
            'No_WhatsApp' => $validated['No_WhatsApp'] ?? null,
            'Email'       => $validated['Email'] ?? null,
        ]);

        return redirect()
            ->route('struktur-kelas.index')
            ->with('success', 'Data pengurus berhasil diperbarui.');
    }

    /**
     * Menghapus status pengurus mahasiswa (khusus Admin).
     */
    public function destroyPengurus(string $nim)
    {
        $pengurus = Pengurus::findOrFail($nim);
        $pengurus->delete();

        return redirect()
            ->route('struktur-kelas.index')
            ->with('success', 'Mahasiswa telah dihapus dari daftar pengurus.');
    }
}
