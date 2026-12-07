<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Jadwal\Dosen;
use App\Models\Jadwal\JadwalMk;
use App\Models\Kelas;
use App\Models\KelasDosen;
use App\Models\Mahasiswa;
use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class StrukturKelasController extends Controller
{
    /**
     * Menampilkan halaman Struktur Kelas, Dosen Pengampu & Kepengurusan (untuk Admin & User).
     */
    public function index(Request $request)
    {
        $selectedKelasId = $request->query('kelas');
        $search          = trim((string) $request->query('q', ''));

        $daftarKelas = Schema::hasTable('kelas')
            ? Kelas::with(Schema::hasTable('dosen') ? ['dosen'] : [])
                ->withCount('mahasiswa')
                ->orderByDesc('Angkatan')
                ->orderBy('Nama_Kelas')
                ->get()
            : collect();

        $activeKelas = $selectedKelasId
            ? $daftarKelas->firstWhere('ID_Kelas', $selectedKelasId)
            : $daftarKelas->first();

        $prioritasJabatan = [
            'ketua'       => 1,
            'wakil ketua' => 2,
            'sekretaris'  => 3,
            'bendahara'   => 4,
        ];

        $pengurusQuery = Schema::hasTable('pengurus')
            ? Pengurus::with(['mahasiswa.kelas', 'jabatan'])
            : null;

        if ($pengurusQuery && $selectedKelasId) {
            $pengurusQuery->whereHas('mahasiswa', function ($q) use ($selectedKelasId) {
                $q->where('ID_Kelas', $selectedKelasId);
            });
        }

        $daftarPengurus = $pengurusQuery
            ? $pengurusQuery->get()
                ->sortBy(function ($item) use ($prioritasJabatan) {
                    $nama = strtolower(trim($item->jabatan->Nama_Jabatan ?? ''));
                    return $prioritasJabatan[$nama] ?? 99;
                })
                ->values()
            : collect();

        $daftarDosenKelas = (Schema::hasTable('kelas_dosen') && Schema::hasTable('dosen'))
            ? KelasDosen::with(['kelas', 'dosen'])
                ->when($selectedKelasId, fn ($q) => $q->where('ID_Kelas', $selectedKelasId))
                ->get()
                ->sortBy(fn ($item) => $item->dosen->nama ?? '')
                ->values()
            : collect();

        $daftarDosenJadwal = collect();
        if (Schema::hasTable('jadwal_mk') && Schema::hasTable('dosen')) {
            $assignedDosenIds = $daftarDosenKelas->pluck('id_dosen')->unique()->all();

            $daftarDosenJadwal = JadwalMk::with(['dosenPengampu', 'mataKuliah'])
                ->get()
                ->filter(fn ($j) => $j->dosenPengampu !== null && ! in_array($j->id_dosen, $assignedDosenIds, true))
                ->groupBy('id_dosen')
                ->map(function ($items) {
                    $first = $items->first();
                    return (object) [
                        'dosen'       => $first->dosenPengampu,
                        'mata_kuliah' => $items->pluck('mataKuliah.nama_mk')->filter()->unique()->implode(', '),
                    ];
                })
                ->sortBy(fn ($item) => $item->dosen->nama ?? '')
                ->values();
        }

        $mahasiswaQuery = Schema::hasTable('mahasiswa')
            ? Mahasiswa::with(['kelas', 'pengurus.jabatan'])
                ->orderBy('Nama_Mahasiswa')
            : null;

        if ($mahasiswaQuery && $selectedKelasId) {
            $mahasiswaQuery->where('ID_Kelas', $selectedKelasId);
        }

        if ($mahasiswaQuery && $search !== '') {
            $mahasiswaQuery->where(function ($q) use ($search) {
                $q->where('Nama_Mahasiswa', 'like', "%{$search}%")
                    ->orWhere('NIM', 'like', "%{$search}%")
                    ->orWhere('Alamat_Domisili', 'like', "%{$search}%");
            });
        }

        $daftarMahasiswa = $mahasiswaQuery ? $mahasiswaQuery->get() : collect();

        $isAdmin = auth()->user()?->isAdmin() ?? false;
        $daftarJabatan = ($isAdmin && Schema::hasTable('jabatan'))
            ? Jabatan::orderBy('ID_Jabatan')->get()
            : collect();

        $kandidatMahasiswa = ($isAdmin && Schema::hasTable('mahasiswa'))
            ? Mahasiswa::with('kelas')->orderBy('Nama_Mahasiswa')->get()
            : collect();

        $masterDosen = ($isAdmin && Schema::hasTable('dosen'))
            ? Dosen::orderBy('nama')->get()
            : collect();

        return view('struktur-kelas.index', [
            'isAdmin'           => $isAdmin,
            'daftarKelas'       => $daftarKelas,
            'activeKelas'       => $activeKelas,
            'selectedKelasId'   => $selectedKelasId,
            'search'            => $search,
            'daftarPengurus'    => $daftarPengurus,
            'daftarDosenKelas'  => $daftarDosenKelas,
            'daftarDosenJadwal' => $daftarDosenJadwal,
            'daftarMahasiswa'   => $daftarMahasiswa,
            'daftarJabatan'     => $daftarJabatan,
            'kandidatMahasiswa' => $kandidatMahasiswa,
            'masterDosen'       => $masterDosen,
        ]);
    }

    /**
     * Menambahkan atau menetapkan pengurus kelas (khusus Admin).
     */
    public function storePengurus(Request $request)
    {
        $validated = $request->validate([
            'NIM'         => ['required', 'string', 'max:15', 'exists:mahasiswa,NIM'],
            'ID_Jabatan'  => ['required', 'integer', 'exists:jabatan,ID_Jabatan'],
            'No_WhatsApp' => ['nullable', 'string', 'max:15'],
            'Email'       => ['nullable', 'email', 'max:100'],
        ], [
            'NIM.required'        => 'Silakan pilih mahasiswa terlebih dahulu.',
            'NIM.exists'          => 'NIM mahasiswa tidak ditemukan.',
            'ID_Jabatan.required' => 'Silakan pilih jabatan kepengurusan.',
            'ID_Jabatan.exists'   => 'Jabatan yang dipilih tidak valid.',
            'Email.email'         => 'Format alamat email tidak valid.',
        ]);

        Pengurus::updateOrCreate(
            ['NIM' => $validated['NIM']],
            [
                'ID_Jabatan'  => $validated['ID_Jabatan'],
                'No_WhatsApp' => $validated['No_WhatsApp'] ?? null,
                'Email'       => $validated['Email'] ?? null,
            ]
        );

        return redirect()
            ->route('struktur-kelas.index')
            ->with('success', 'Data pengurus kelas berhasil disimpan.');
    }

    /**
     * Memperbarui jabatan atau kontak pengurus (khusus Admin).
     */
    public function updatePengurus(Request $request, string $nim)
    {
        $pengurus = Pengurus::findOrFail($nim);

        $validated = $request->validate([
            'ID_Jabatan'  => ['required', 'integer', 'exists:jabatan,ID_Jabatan'],
            'No_WhatsApp' => ['nullable', 'string', 'max:15'],
            'Email'       => ['nullable', 'email', 'max:100'],
        ]);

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

    /**
     * Menambahkan dosen pengampu ke struktur kelas (khusus Admin).
     */
    public function storeDosen(Request $request)
    {
        $validated = $request->validate([
            'ID_Kelas'    => ['required', 'string', 'exists:kelas,ID_Kelas'],
            'id_dosen'    => ['nullable', 'integer', 'exists:dosen,id_dosen'],
            'nama_dosen'  => ['nullable', 'string', 'max:100'],
            'nip_dosen'   => ['nullable', 'string', 'max:30'],
            'peran'       => ['nullable', 'string', 'max:100'],
            'mata_kuliah' => ['nullable', 'string', 'max:100'],
            'set_as_wali' => ['nullable', 'boolean'],
        ], [
            'ID_Kelas.required' => 'Kelas wajib dipilih.',
            'ID_Kelas.exists'   => 'Kelas yang dipilih tidak valid.',
        ]);

        $namaBaru = trim((string) ($validated['nama_dosen'] ?? ''));
        $nipBaru  = trim((string) ($validated['nip_dosen'] ?? ''));

        if ($namaBaru !== '') {
            $dosen = Dosen::firstOrCreate(
                ['nama' => $namaBaru],
                ['nip' => $nipBaru !== '' ? $nipBaru : null]
            );
            if ($nipBaru !== '' && empty($dosen->nip)) {
                $dosen->update(['nip' => $nipBaru]);
            }
            $dosenId = (int) $dosen->id_dosen;
        } elseif (! empty($validated['id_dosen'])) {
            $dosenId = (int) $validated['id_dosen'];
        } else {
            return back()
                ->withErrors(['id_dosen' => 'Pilih dosen dari daftar atau masukkan nama dosen baru.'])
                ->withInput();
        }

        $peran = trim((string) ($validated['peran'] ?? ''));
        $mk    = trim((string) ($validated['mata_kuliah'] ?? ''));

        KelasDosen::updateOrCreate(
            [
                'ID_Kelas' => $validated['ID_Kelas'],
                'id_dosen' => $dosenId,
            ],
            [
                'peran'       => $peran !== '' ? $peran : 'Dosen Pengampu',
                'mata_kuliah' => $mk !== '' ? $mk : null,
            ]
        );

        if ($request->boolean('set_as_wali')) {
            Kelas::where('ID_Kelas', $validated['ID_Kelas'])->update(['id_dosen' => $dosenId]);
        }

        return redirect()
            ->route('struktur-kelas.index', ['kelas' => $validated['ID_Kelas']])
            ->with('success', 'Dosen pengampu kelas berhasil disimpan.');
    }

    /**
     * Memperbarui peran/mata kuliah dosen pengampu pada struktur kelas (khusus Admin).
     */
    public function updateDosen(Request $request, KelasDosen $kelasDosen)
    {
        $validated = $request->validate([
            'peran'       => ['nullable', 'string', 'max:100'],
            'mata_kuliah' => ['nullable', 'string', 'max:100'],
            'set_as_wali' => ['nullable', 'boolean'],
        ]);

        $peran = trim((string) ($validated['peran'] ?? ''));
        $mk    = trim((string) ($validated['mata_kuliah'] ?? ''));

        $kelasDosen->update([
            'peran'       => $peran !== '' ? $peran : 'Dosen Pengampu',
            'mata_kuliah' => $mk !== '' ? $mk : null,
        ]);

        if ($request->boolean('set_as_wali')) {
            Kelas::where('ID_Kelas', $kelasDosen->ID_Kelas)->update(['id_dosen' => $kelasDosen->id_dosen]);
        }

        return redirect()
            ->route('struktur-kelas.index', ['kelas' => $kelasDosen->ID_Kelas])
            ->with('success', 'Data dosen pengampu berhasil diperbarui.');
    }

    /**
     * Menghapus dosen pengampu dari struktur kelas (khusus Admin).
     */
    public function destroyDosen(KelasDosen $kelasDosen)
    {
        $kelasId = $kelasDosen->ID_Kelas;
        $kelasDosen->delete();

        return redirect()
            ->route('struktur-kelas.index', ['kelas' => $kelasId])
            ->with('success', 'Dosen pengampu telah dihapus dari struktur kelas.');
    }
}
