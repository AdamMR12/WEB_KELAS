<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    private const SINGLE_ROLES = ['ketua', 'ketua kelas', 'wakil ketua', 'wakil ketua kelas', 'sekretaris', 'bendahara'];

    public function index(Request $request)
    {
        $search    = trim((string) ($request->query('q', $request->query('search', ''))));
        $kelasId   = $request->query('kelas');
        $jabatanId = $request->query('jabatan');

        $daftarMahasiswa = Mahasiswa::with(['kelas', 'pengurus.jabatan'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('NIM', 'like', "%{$search}%")
                      ->orWhere('Nama_Mahasiswa', 'like', "%{$search}%")
                      ->orWhere('Email', 'like', "%{$search}%")
                      ->orWhereHas('pengurus.jabatan', fn ($sub) => $sub->where('Nama_Jabatan', 'like', "%{$search}%"));
                });
            })
            ->when($kelasId, fn ($q) => $q->where('ID_Kelas', $kelasId))
            ->when($jabatanId, function ($q) use ($jabatanId) {
                if ($jabatanId === 'anggota') {
                    $q->doesntHave('pengurus');
                } else {
                    $q->whereHas('pengurus', fn ($sub) => $sub->where('ID_Jabatan', $jabatanId));
                }
            })
            ->orderBy('Nama_Mahasiswa')
            ->paginate(15)
            ->withQueryString();

        $allForStats = Mahasiswa::with('pengurus')
            ->when($kelasId, fn ($q) => $q->where('ID_Kelas', $kelasId))
            ->get();

        $stats = [
            'total'     => $allForStats->count(),
            'pengurus'  => $allForStats->filter(fn ($m) => $m->pengurus !== null)->count(),
            'laki_laki' => $allForStats->filter(fn ($m) => ($m->Gender ?? 'Laki-laki') === 'Laki-laki')->count(),
            'perempuan' => $allForStats->filter(fn ($m) => ($m->Gender ?? '') === 'Perempuan')->count(),
        ];

        $notFound = ($search !== '' || $kelasId || $jabatanId) && $daftarMahasiswa->isEmpty();

        $daftarKelas = Kelas::orderBy('Nama_Kelas')->get();
        $activeKelas = ($kelasId ? Kelas::find($kelasId) : null)
            ?? Kelas::orderByDesc('Angkatan')->orderBy('Nama_Kelas')->first();

        return view('mahasiswa.index', [
            'daftarMahasiswa' => $daftarMahasiswa,
            'daftarKelas'     => $daftarKelas,
            'activeKelas'     => $activeKelas,
            'daftarJabatan'   => Jabatan::orderBy('ID_Jabatan')->get(),
            'stats'           => $stats,
            'search'          => $search,
            'kelasId'         => $kelasId,
            'jabatanId'       => $jabatanId,
            'notFound'        => $notFound,
            'isAdmin'         => auth()->user()?->isAdmin() ?? false,
        ]);
    }

    public function create()
    {
        return view('mahasiswa.create', [
            'daftarKelas'   => Kelas::orderBy('Nama_Kelas')->get(),
            'daftarJabatan' => Jabatan::orderBy('ID_Jabatan')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NIM'             => ['required', 'string', 'max:15', 'unique:mahasiswa,NIM'],
            'Nama_Mahasiswa'  => ['required', 'string', 'max:100'],
            'Gender'          => ['nullable', 'string', 'in:Laki-laki,Perempuan'],
            'Tanggal_Lahir'   => ['nullable', 'date'],
            'ID_Kelas'        => ['required', 'string', 'exists:kelas,ID_Kelas'],
            'Foto'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'CV'              => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'Alamat_Domisili' => ['nullable', 'string', 'max:500'],
            'ID_Jabatan'      => ['nullable', 'integer', 'exists:jabatan,ID_Jabatan'],
            'No_WhatsApp'     => ['nullable', 'string', 'max:20'],
            'Email'           => ['nullable', 'email', 'max:100'],
        ], [
            'NIM.required'            => 'NIM wajib diisi.',
            'NIM.unique'              => 'NIM mahasiswa sudah terdaftar.',
            'Nama_Mahasiswa.required' => 'Nama mahasiswa wajib diisi.',
            'ID_Kelas.required'       => 'Kelas wajib dipilih.',
            'Foto.image'              => 'File foto harus berupa gambar (JPG, PNG, WebP).',
            'Foto.max'                => 'Ukuran foto maksimal 2 MB.',
            'CV.mimes'                => 'File CV harus berformat PDF, DOC, atau DOCX.',
            'CV.max'                  => 'Ukuran file CV maksimal 5 MB.',
        ]);

        if ($conflictMsg = $this->checkRoleConflict($validated['ID_Jabatan'] ?? null, $validated['ID_Kelas'], $validated['NIM'])) {
            return back()->withInput()->with('error', $conflictMsg);
        }

        $fotoPath = null;
        if ($request->hasFile('Foto')) {
            $fotoPath = $request->file('Foto')->store('mahasiswa', 'public');
        }

        $cvPath = null;
        if ($request->hasFile('CV')) {
            $cvPath = $request->file('CV')->store('mahasiswa/cv', 'public');
        }

        $alamat = isset($validated['Alamat_Domisili']) && trim($validated['Alamat_Domisili']) !== ''
            ? trim($validated['Alamat_Domisili'])
            : null;

        $mahasiswa = Mahasiswa::create([
            'NIM'             => trim($validated['NIM']),
            'Nama_Mahasiswa'  => trim($validated['Nama_Mahasiswa']),
            'Gender'          => $validated['Gender'] ?? 'Laki-laki',
            'Email'           => $validated['Email'] ?? null,
            'No_HP'           => $validated['No_WhatsApp'] ?? null,
            'Alamat_Domisili' => $alamat,
            'Tanggal_Lahir'   => $validated['Tanggal_Lahir'] ?? null,
            'ID_Kelas'        => $validated['ID_Kelas'],
            'Foto'            => $fotoPath,
            'CV'              => $cvPath,
        ]);

        if (! empty($validated['ID_Jabatan'])) {
            Pengurus::updateOrCreate(
                ['NIM' => $mahasiswa->NIM],
                [
                    'ID_Jabatan'  => $validated['ID_Jabatan'],
                    'No_WhatsApp' => $validated['No_WhatsApp'] ?? null,
                    'Email'       => $validated['Email'] ?? null,
                ]
            );
        }

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data berhasil disimpan!');
    }

    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load(['kelas', 'pengurus.jabatan']);

        return view('mahasiswa.show', [
            'mahasiswa' => $mahasiswa,
            'isAdmin'   => auth()->user()?->isAdmin() ?? false,
        ]);
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load(['kelas', 'pengurus']);

        return view('mahasiswa.edit', [
            'mahasiswa'     => $mahasiswa,
            'daftarKelas'   => Kelas::orderBy('Nama_Kelas')->get(),
            'daftarJabatan' => Jabatan::orderBy('ID_Jabatan')->get(),
        ]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'Nama_Mahasiswa'  => ['required', 'string', 'max:100'],
            'Gender'          => ['nullable', 'string', 'in:Laki-laki,Perempuan'],
            'Tanggal_Lahir'   => ['nullable', 'date'],
            'ID_Kelas'        => ['required', 'string', 'exists:kelas,ID_Kelas'],
            'Foto'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'CV'              => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'Alamat_Domisili' => ['nullable', 'string', 'max:500'],
            'ID_Jabatan'      => ['nullable', 'integer', 'exists:jabatan,ID_Jabatan'],
            'No_WhatsApp'     => ['nullable', 'string', 'max:20'],
            'Email'           => ['nullable', 'email', 'max:100'],
        ], [
            'Nama_Mahasiswa.required' => 'Nama mahasiswa wajib diisi.',
            'ID_Kelas.required'       => 'Kelas wajib dipilih.',
            'Foto.image'              => 'File foto harus berupa gambar (JPG, PNG, WebP).',
            'Foto.max'                => 'Ukuran foto maksimal 2 MB.',
            'CV.mimes'                => 'File CV harus berformat PDF, DOC, atau DOCX.',
            'CV.max'                  => 'Ukuran file CV maksimal 5 MB.',
        ]);

        if ($conflictMsg = $this->checkRoleConflict($validated['ID_Jabatan'] ?? null, $validated['ID_Kelas'], $mahasiswa->NIM)) {
            return back()->withInput()->with('error', $conflictMsg);
        }

        $fotoPath = $mahasiswa->Foto;
        if ($request->hasFile('Foto')) {
            if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('Foto')->store('mahasiswa', 'public');
        }

        $cvPath = $mahasiswa->CV;
        if ($request->hasFile('CV')) {
            if ($cvPath && Storage::disk('public')->exists($cvPath)) {
                Storage::disk('public')->delete($cvPath);
            }
            $cvPath = $request->file('CV')->store('mahasiswa/cv', 'public');
        }

        $alamat = isset($validated['Alamat_Domisili']) && trim($validated['Alamat_Domisili']) !== ''
            ? trim($validated['Alamat_Domisili'])
            : null;

        $mahasiswa->update([
            'Nama_Mahasiswa'  => trim($validated['Nama_Mahasiswa']),
            'Gender'          => $validated['Gender'] ?? ($mahasiswa->Gender ?? 'Laki-laki'),
            'Email'           => $validated['Email'] ?? null,
            'No_HP'           => $validated['No_WhatsApp'] ?? null,
            'Alamat_Domisili' => $alamat,
            'Tanggal_Lahir'   => $validated['Tanggal_Lahir'] ?? $mahasiswa->Tanggal_Lahir,
            'ID_Kelas'        => $validated['ID_Kelas'],
            'Foto'            => $fotoPath,
            'CV'              => $cvPath,
        ]);

        if (! empty($validated['ID_Jabatan'])) {
            Pengurus::updateOrCreate(
                ['NIM' => $mahasiswa->NIM],
                [
                    'ID_Jabatan'  => $validated['ID_Jabatan'],
                    'No_WhatsApp' => $validated['No_WhatsApp'] ?? null,
                    'Email'       => $validated['Email'] ?? null,
                ]
            );
        } else {
            Pengurus::where('NIM', $mahasiswa->NIM)->delete();
        }

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data berhasil disimpan!');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        if ($mahasiswa->Foto && Storage::disk('public')->exists($mahasiswa->Foto)) {
            Storage::disk('public')->delete($mahasiswa->Foto);
        }

        if ($mahasiswa->CV && Storage::disk('public')->exists($mahasiswa->CV)) {
            Storage::disk('public')->delete($mahasiswa->CV);
        }

        $mahasiswa->delete();

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }

    private function checkRoleConflict($jabatanId, string $kelasId, string $currentNim): ?string
    {
        if (empty($jabatanId)) {
            return null;
        }

        $jabatan = Jabatan::find($jabatanId);
        if (! $jabatan) {
            return null;
        }

        $namaJabatanLower = strtolower(trim($jabatan->Nama_Jabatan));
        if (! in_array($namaJabatanLower, self::SINGLE_ROLES, true)) {
            return null;
        }

        $existing = Pengurus::with('mahasiswa')
            ->where('ID_Jabatan', $jabatan->ID_Jabatan)
            ->where('NIM', '!=', $currentNim)
            ->whereHas('mahasiswa', fn ($q) => $q->where('ID_Kelas', $kelasId))
            ->first();

        if ($existing) {
            $holder = $existing->mahasiswa?->Nama_Mahasiswa ?? $existing->NIM;
            return "Pilih Jabatan Lain! Jabatan '{$jabatan->Nama_Jabatan}' sudah dipegang oleh {$holder}.";
        }

        return null;
    }
}
