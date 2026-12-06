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
        $emailChanged = array_key_exists('email', $validated)
            && strtolower(trim((string) $validated['email'])) !== strtolower($user->email);

        if ($request->hasFile('foto')) {
            $newFotoPath = $request->file('foto')->store('mahasiswa/foto', 'public');
        }

        try {
            DB::transaction(function () use ($user, $validated, $nim, $newFotoPath, $emailChanged, &$oldFotoToDelete): void {
                $userPayload = [
                    'name'  => trim($validated['name']),
                    'phone' => isset($validated['phone']) && trim((string) $validated['phone']) !== ''
                        ? trim((string) $validated['phone'])
                        : null,
                ];

                if ($emailChanged) {
                    $userPayload['email'] = strtolower(trim((string) $validated['email']));
                    $userPayload['email_verified_at'] = null;
                }

                $user->forceFill($userPayload)->save();

                $mahasiswa = $user->mahasiswa;

                if ($mahasiswa === null) {
                    $mahasiswa = Mahasiswa::where('NIM', $nim)->first();
                }

                $payload = [
                    'NIM'            => $nim,
                    'Nama_Mahasiswa' => trim($validated['nama_mahasiswa']),
                    'Tanggal_Lahir'  => $validated['tanggal_lahir'],
                    'ID_Kelas'       => $validated['id_kelas'],
                    'user_id'        => $user->id,
                ];

                if ($newFotoPath !== null) {
                    if ($mahasiswa !== null && $this->isLocalPhoto($mahasiswa->Foto)) {
                        $oldFotoToDelete = $mahasiswa->Foto;
                    }

                    $payload['Foto'] = $newFotoPath;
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

            throw $e;
        }

        if ($oldFotoToDelete !== null) {
            Storage::disk('public')->delete($oldFotoToDelete);
        }

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();

            return redirect()->route('verification.notice')
                ->with('success', 'Profil & Gmail diperbarui. Link verifikasi telah dikirim ke Gmail baru Anda.');
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Profil dan data mahasiswa berhasil disimpan.');
    }

    public function destroyPhoto(Request $request): RedirectResponse
    {
        $mahasiswa = $request->user()->mahasiswa()->first();

        if ($mahasiswa !== null && ! empty($mahasiswa->Foto)) {
            if ($this->isLocalPhoto($mahasiswa->Foto)) {
                Storage::disk('public')->delete($mahasiswa->Foto);
            }

            $mahasiswa->update(['Foto' => null]);
            $request->user()->unsetRelation('mahasiswa');
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Foto profil berhasil dihapus.');
    }

    private function isLocalPhoto(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        return ! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://');
    }
}
