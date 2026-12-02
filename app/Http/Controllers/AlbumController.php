<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::query()
            ->withCount(['media as media_count' => fn ($q) => $q->where('disembunyikan', false)])
            ->with('cover')
            ->orderByDesc('tgl_acara')
            ->paginate(12);

        return view('memori.album.index', compact('albums'));
    }

    public function show(Request $request, Album $album)
    {
        $media = $album->media()
            ->visible()
            ->with('pengunggah')
            ->orderByDesc('id_media')
            ->paginate(24);

        // id media yang sudah dilaporkan user ini (untuk menonaktifkan tombol lapor)
        $dilaporkan = Laporan::where('id_pelapor', $request->user()->id)
            ->whereNotNull('id_media')
            ->pluck('id_media')
            ->all();

        return view('memori.album.show', compact('album', 'media', 'dilaporkan'));
    }

    // ---- Admin (level:1) ----

    public function create()
    {
        return view('memori.album.form', ['album' => null]);
    }

    public function store(Request $request)
    {
        $album = Album::forceCreate($this->validated($request));

        return redirect()->route('album.show', $album)->with('status', 'Album berhasil dibuat.');
    }

    public function edit(Album $album)
    {
        return view('memori.album.form', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        $album->forceFill($this->validated($request))->save();

        return redirect()->route('album.show', $album)->with('status', 'Album diperbarui.');
    }

    public function destroy(Album $album)
    {
        // Baris media ikut terhapus lewat FK cascade; file fisiknya dibersihkan di sini.
        Storage::disk('public')->delete($album->media()->pluck('file_path')->all());
        $album->delete();

        return redirect()->route('album.index')->with('status', 'Album dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_album' => ['required', 'string', 'max:150'],
            'tgl_acara'  => ['required', 'date'],
        ]);
    }
}
