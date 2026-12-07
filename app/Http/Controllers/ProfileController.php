<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load(['mahasiswa.kelas', 'mahasiswa.pengurus.jabatan']);
        $kelasList = Kelas::orderBy('Nama_Kelas')->get();

        return view('profile.edit', [
            'user'      => $user,
            'mahasiswa' => $user->mahasiswa,
            'kelasList' => $kelasList,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $nim = trim($validated['nim']);
        $oldFotoToDelete = null;
        $newFotoPath = null;
        $oldCvToDelete = null;
        $newCvPath = null;

        if ($request->hasFile('foto')) {
            $newFotoPath = $request->file('foto')->store('mahasiswa/foto', 'public');
        }

        if ($request->hasFile('cv')) {
            $newCvPath = $request->file('cv')->store('mahasiswa/cv', 'public');
        }

        try {
            DB::transaction(function () use (
                $user,
                $validated,
                $nim,
                $newFotoPath,
                $newCvPath,
                &$oldFotoToDelete,
                &$oldCvToDelete
            ): void {
                $user->update([
                    'name'  => trim($validated['name']),
                    'phone' => isset($validated['phone']) && trim((string) $validated['phone']) !== ''
                        ? trim((string) $validated['phone'])
                        : null,
                ]);

                $mahasiswa = $user->mahasiswa;

                if ($mahasiswa === null) {
                    $mahasiswa = Mahasiswa::where('NIM', $nim)->first();
                }

                $alamat = isset($validated['alamat_domisili']) && trim((string) $validated['alamat_domisili']) !== ''
                    ? trim((string) $validated['alamat_domisili'])
                    : null;

                $payload = [
                    'NIM'             => $nim,
                    'Nama_Mahasiswa'  => trim($validated['nama_mahasiswa']),
                    'Tanggal_Lahir'   => $validated['tanggal_lahir'],
                    'Alamat_Domisili' => $alamat,
                    'ID_Kelas'        => $validated['id_kelas'],
                    'user_id'         => $user->id,
                ];

                if ($newFotoPath !== null) {
                    if ($mahasiswa !== null && $this->isLocalStoragePath($mahasiswa->Foto)) {
                        $oldFotoToDelete = $mahasiswa->Foto;
                    }

                    $payload['Foto'] = $newFotoPath;
                }

                if ($newCvPath !== null) {
                    if ($mahasiswa !== null && $this->isLocalStoragePath($mahasiswa->CV)) {
                        $oldCvToDelete = $mahasiswa->CV;
                    }

                    $payload['CV'] = $newCvPath;
                }

                if ($mahasiswa !== null) {
                    $mahasiswa->update($payload);
                } else {
                    Mahasiswa::create($payload);
                }

                $user->unsetRelation('mahasiswa');
            });
        } catch (\Throwable $e) {
            if ($newFotoPath !== null) {
                Storage::disk('public')->delete($newFotoPath);
            }
            if ($newCvPath !== null) {
                Storage::disk('public')->delete($newCvPath);
            }

            throw $e;
        }

        if ($oldFotoToDelete !== null) {
            Storage::disk('public')->delete($oldFotoToDelete);
        }

        if ($oldCvToDelete !== null) {
            Storage::disk('public')->delete($oldCvToDelete);
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Profil dan data mahasiswa berhasil disimpan.');
    }

    public function destroyPhoto(Request $request): RedirectResponse
    {
        $mahasiswa = $request->user()->mahasiswa()->first();

        if ($mahasiswa !== null && ! empty($mahasiswa->Foto)) {
            if ($this->isLocalStoragePath($mahasiswa->Foto)) {
                Storage::disk('public')->delete($mahasiswa->Foto);
            }

            $mahasiswa->update(['Foto' => null]);
            $request->user()->unsetRelation('mahasiswa');
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Foto profil berhasil dihapus.');
    }

    public function destroyCv(Request $request): RedirectResponse
    {
        $mahasiswa = $request->user()->mahasiswa()->first();

        if ($mahasiswa !== null && ! empty($mahasiswa->CV)) {
            if ($this->isLocalStoragePath($mahasiswa->CV)) {
                Storage::disk('public')->delete($mahasiswa->CV);
            }

            $mahasiswa->update(['CV' => null]);
            $request->user()->unsetRelation('mahasiswa');
        }

        return redirect()->route('profile.edit')
            ->with('success', 'File CV berhasil dihapus.');
    }

    private function isLocalStoragePath(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        return ! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://');
    }
}
