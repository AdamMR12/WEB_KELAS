<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /** Semua user terverifikasi boleh mengunggah foto/video ke album. */
    public function store(Request $request, Album $album)
    {
        $data = $request->validate([
            'foto'     => ['required', 'array', 'max:10'],
            'foto.*'   => ['file', 'mimes:jpg,jpeg,png,webp,mp4,webm,mov', 'max:25600'],
            'caption'  => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($request->file('foto') as $file) {
            Media::forceCreate([
                'id_album'    => $album->getKey(),
                'id_pengguna' => $request->user()->id,
                'file_path'   => $file->store("memori/{$album->getKey()}", 'public'),
                'caption'     => $data['caption'] ?? null,
                'tgl_upload'  => now(),
            ]);
        }

        return redirect()->route('album.show', $album)
            ->with('status', count($request->file('foto')) . ' media berhasil diunggah.');
    }

    /** Ubah caption: pemilik atau admin. */
    public function update(Request $request, Media $media)
    {
        $this->authorizeOwner($request, $media);

        $data = $request->validate(['caption' => ['nullable', 'string', 'max:255']]);
        $media->forceFill(['caption' => $data['caption'] ?? null])->save();

        return back()->with('status', 'Caption diperbarui.');
    }

    /** Hapus: pemilik atau admin. */
    public function destroy(Request $request, Media $media)
    {
        $this->authorizeOwner($request, $media);

        Storage::disk('public')->delete($media->file_path);
        $media->delete();

        return back()->with('status', 'Media dihapus.');
    }

    private function authorizeOwner(Request $request, Media $media): void
    {
        $user = $request->user();

        abort_unless(
            $user->level === User::LEVEL_ADMIN || $media->id_pengguna === $user->id,
            403,
            'Anda hanya dapat mengubah media milik sendiri.'
        );
    }
}
