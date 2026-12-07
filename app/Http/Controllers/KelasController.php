<?php

namespace App\Http\Controllers;

use App\Models\Jadwal\Dosen;
use App\Models\Jadwal\JadwalMk;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $daftarKelas = Kelas::with(['dosen', 'dosenPengampu'])
            ->withCount('mahasiswa')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('ID_Kelas', 'like', "%{$search}%")
                        ->orWhere('Nama_Kelas', 'like', "%{$search}%")
                        ->orWhere('Program_Studi', 'like', "%{$search}%")
                        ->orWhere('Angkatan', 'like', "%{$search}%")
                        ->orWhereHas('dosen', fn ($d) => $d->where('nama', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('Angkatan')
            ->orderBy('Nama_Kelas')
            ->get();

        return view('kelas.index', [
            'daftarKelas' => $daftarKelas,
            'search'      => $search,
            'isAdmin'     => auth()->user()?->isAdmin() ?? false,
        ]);
    }

    public function create()
    {
        $daftarDosen = Schema::hasTable('dosen')
            ? Dosen::orderBy('nama')->get()
            : collect();

        return view('kelas.create', [
            'daftarDosen' => $daftarDosen,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ID_Kelas'        => ['required', 'string', 'max:10', 'unique:kelas,ID_Kelas'],
            'Nama_Kelas'      => ['required', 'string', 'max:50'],
            'Program_Studi'   => ['required', 'string', 'max:100'],
            'Angkatan'        => ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 2)],
            'id_dosen'        => ['nullable', 'integer', 'exists:dosen,id_dosen'],
            'nama_dosen_baru' => ['nullable', 'string', 'max:100'],
            'nip_dosen_baru'  => ['nullable', 'string', 'max:30'],
        ], [
            'ID_Kelas.required' => 'Kode/ID Kelas wajib diisi.',
            'ID_Kelas.unique'   => 'ID Kelas sudah terdaftar.',
        ]);

        $dosenId = $this->resolveDosenId($request, $validated['id_dosen'] ?? null);

        Kelas::create([
            'ID_Kelas'      => $validated['ID_Kelas'],
            'Nama_Kelas'    => $validated['Nama_Kelas'],
            'Program_Studi' => $validated['Program_Studi'],
            'Angkatan'      => $validated['Angkatan'],
            'id_dosen'      => $dosenId,
        ]);

        return redirect()
            ->route('kelas.index')
            ->with('success', 'Profil kelas berhasil ditambahkan.');
    }

    public function show(Kelas $kela)
    {
        $kela->load(['dosen', 'kelasDosen.dosen', 'mahasiswa.pengurus.jabatan']);

        $jadwalDosen = collect();
        if (Schema::hasTable('jadwal_mk') && Schema::hasTable('dosen')) {
            $jadwalDosen = JadwalMk::with(['dosenPengampu', 'mataKuliah'])
                ->get()
                ->filter(fn ($j) => $j->dosenPengampu !== null)
                ->groupBy('id_dosen')
                ->map(function ($items) {
                    $first = $items->first();
                    return (object) [
                        'dosen' => $first->dosenPengampu,
                        'mata_kuliah' => $items->pluck('mataKuliah.nama_mk')->filter()->unique()->implode(', '),
                    ];
                })
                ->values();
        }

        return view('kelas.show', [
            'kelas'       => $kela,
            'jadwalDosen' => $jadwalDosen,
            'isAdmin'     => auth()->user()?->isAdmin() ?? false,
        ]);
    }

    public function edit(Kelas $kela)
    {
        $kela->load('dosen');

        $daftarDosen = Schema::hasTable('dosen')
            ? Dosen::orderBy('nama')->get()
            : collect();

        return view('kelas.edit', [
            'kelas'       => $kela,
            'daftarDosen' => $daftarDosen,
        ]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $validated = $request->validate([
            'Nama_Kelas'      => ['required', 'string', 'max:50'],
            'Program_Studi'   => ['required', 'string', 'max:100'],
            'Angkatan'        => ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 2)],
            'id_dosen'        => ['nullable', 'integer', 'exists:dosen,id_dosen'],
            'nama_dosen_baru' => ['nullable', 'string', 'max:100'],
            'nip_dosen_baru'  => ['nullable', 'string', 'max:30'],
        ]);

        $dosenId = $this->resolveDosenId($request, $validated['id_dosen'] ?? null);

        $kela->update([
            'Nama_Kelas'    => $validated['Nama_Kelas'],
            'Program_Studi' => $validated['Program_Studi'],
            'Angkatan'      => $validated['Angkatan'],
            'id_dosen'      => $dosenId,
        ]);

        return redirect()
            ->route('kelas.index')
            ->with('success', 'Profil kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();

        return redirect()
            ->route('kelas.index')
            ->with('success', 'Profil kelas berhasil dihapus.');
    }

    private function resolveDosenId(Request $request, mixed $selectedId): ?int
    {
        $namaBaru = trim((string) $request->input('nama_dosen_baru', ''));

        if ($namaBaru !== '' && Schema::hasTable('dosen')) {
            $nipBaru = trim((string) $request->input('nip_dosen_baru', ''));
            $dosen = Dosen::firstOrCreate(
                ['nama' => $namaBaru],
                ['nip' => $nipBaru !== '' ? $nipBaru : null]
            );

            if ($nipBaru !== '' && empty($dosen->nip)) {
                $dosen->update(['nip' => $nipBaru]);
            }

            return (int) $dosen->id_dosen;
        }

        return $selectedId !== null && $selectedId !== '' ? (int) $selectedId : null;
    }
}
