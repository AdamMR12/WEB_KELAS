<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $selectedId = $request->query('kelas');
        $search = trim((string) $request->query('q', ''));

        $daftarKelas = Kelas::withCount('mahasiswa')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('ID_Kelas', 'like', "%{$search}%")
                      ->orWhere('Nama_Kelas', 'like', "%{$search}%")
                      ->orWhere('Program_Studi', 'like', "%{$search}%")
                      ->orWhere('Angkatan', 'like', "%{$search}%");
            })
            ->orderByDesc('Angkatan')
            ->orderBy('Nama_Kelas')
            ->get();

        $activeKelas = $selectedId
            ? $daftarKelas->firstWhere('ID_Kelas', $selectedId)
            : $daftarKelas->first();

        $activeStats = [
            'total'     => 0,
            'pengurus'  => 0,
            'laki_laki' => 0,
            'perempuan' => 0,
        ];
        if ($activeKelas) {
            $mhsQuery = Mahasiswa::where('ID_Kelas', $activeKelas->ID_Kelas);
            $activeStats = [
                'total'     => (clone $mhsQuery)->count(),
                'pengurus'  => (clone $mhsQuery)->has('pengurus')->count(),
                'laki_laki' => (clone $mhsQuery)->where('Gender', 'Laki-laki')->count(),
                'perempuan' => (clone $mhsQuery)->where('Gender', 'Perempuan')->count(),
            ];
        }

        return view('kelas.index', [
            'daftarKelas' => $daftarKelas,
            'activeKelas' => $activeKelas,
            'activeStats' => $activeStats,
            'hasProfile'  => $activeKelas !== null,
            'search'      => $search,
            'isAdmin'     => auth()->user()?->isAdmin() ?? false,
        ]);
    }

    public function create()
    {
        return view('kelas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ID_Kelas'      => ['nullable', 'string', 'max:10', 'unique:kelas,ID_Kelas'],
            'Nama_Kelas'    => ['required', 'string', 'max:50'],
            'Program_Studi' => ['required', 'string', 'max:100'],
            'Jurusan'       => ['nullable', 'string', 'max:100'],
            'Institusi'     => ['nullable', 'string', 'max:150'],
            'Dosen_Wali'    => ['nullable', 'string', 'max:150'],
            'Mata_Kuliah'   => ['nullable', 'string', 'max:150'],
            'Deskripsi'     => ['nullable', 'string'],
            'Angkatan'      => ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 2)],
        ], [
            'ID_Kelas.unique'       => 'ID Kelas sudah terdaftar.',
            'Nama_Kelas.required'   => 'Nama kelas wajib diisi.',
            'Program_Studi.required'=> 'Program studi wajib diisi.',
            'Angkatan.required'     => 'Tahun angkatan wajib diisi.',
        ]);

        if (empty($validated['ID_Kelas'])) {
            $nextNumber = Kelas::count() + 1;
            do {
                $candidate = 'K' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
                $nextNumber++;
            } while (Kelas::where('ID_Kelas', $candidate)->exists());
            $validated['ID_Kelas'] = $candidate;
        }

        $kelas = Kelas::create($validated);

        return redirect()
            ->route('kelas.index', ['kelas' => $kelas->ID_Kelas])
            ->with('success', 'Data profil kelas berhasil disimpan!');
    }

    public function show(Kelas $kela)
    {
        $kela->load(['mahasiswa.pengurus.jabatan']);

        return view('kelas.show', [
            'kelas'   => $kela,
            'isAdmin' => auth()->user()?->isAdmin() ?? false,
        ]);
    }

    public function edit(Kelas $kela)
    {
        return view('kelas.edit', [
            'kelas' => $kela,
        ]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $validated = $request->validate([
            'Nama_Kelas'    => ['required', 'string', 'max:50'],
            'Program_Studi' => ['required', 'string', 'max:100'],
            'Jurusan'       => ['nullable', 'string', 'max:100'],
            'Institusi'     => ['nullable', 'string', 'max:150'],
            'Dosen_Wali'    => ['nullable', 'string', 'max:150'],
            'Mata_Kuliah'   => ['nullable', 'string', 'max:150'],
            'Deskripsi'     => ['nullable', 'string'],
            'Angkatan'      => ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 2)],
        ], [
            'Nama_Kelas.required'    => 'Nama kelas wajib diisi.',
            'Program_Studi.required' => 'Program studi wajib diisi.',
            'Angkatan.required'      => 'Tahun angkatan wajib diisi.',
        ]);

        $kela->update($validated);

        return redirect()
            ->route('kelas.index', ['kelas' => $kela->ID_Kelas])
            ->with('success', 'Data profil kelas berhasil diperbarui!');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();

        return redirect()
            ->route('kelas.index')
            ->with('success', 'Profil kelas berhasil dihapus.');
    }
}
