<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Pesan;
use App\Models\User;
use Illuminate\Http\Request;

class PesanController extends Controller
{
    public function index(Request $request)
    {
        $pesan = Pesan::query()
            ->visible()
            ->with('pengirim')
            ->orderByDesc('id_pesan')
            ->paginate(20);

        $dilaporkan = Laporan::where('id_pelapor', $request->user()->id)
            ->whereNotNull('id_pesan')
            ->pluck('id_pesan')
            ->all();

        return view('memori.pesan.index', compact('pesan', 'dilaporkan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'isi_pesan' => ['required', 'string', 'max:500'],
            'anonim'    => ['nullable', 'boolean'],
        ]);

        $anonim = $request->boolean('anonim');

        Pesan::forceCreate([
            'isi_pesan'   => $data['isi_pesan'],
            'anonim'      => $anonim,
            // Pesan anonim tidak menyimpan identitas pengirim sama sekali.
            'id_pengguna' => $anonim ? null : $request->user()->id,
            'tgl_buat'    => now(),
        ]);

        return back()->with('status', 'Pesan terkirim.');
    }

    /** Hapus: pengirim (non-anonim) atau admin. */
    public function destroy(Request $request, Pesan $pesan)
    {
        $user = $request->user();

        abort_unless(
            $user->level === User::LEVEL_ADMIN || ($pesan->id_pengguna !== null && $pesan->id_pengguna === $user->id),
            403
        );

        $pesan->delete();

        return back()->with('status', 'Pesan dihapus.');
    }
}
