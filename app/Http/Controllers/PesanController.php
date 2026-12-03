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
        $me = $request->user();
        $filter = $request->query('filter');

        $pesan = Pesan::query()
            ->visible()
            ->with(['pengirim', 'tertuju'])
            ->when($filter === 'untuk_saya', fn ($q) => $q->where('id_tertuju', $me->id))
            ->orderByDesc('id_pesan')
            ->paginate(20)
            ->withQueryString();

        $taggedCount = Pesan::query()
            ->visible()
            ->where('id_tertuju', $me->id)
            ->count();

        $users = User::query()
            ->active()
            ->where('id', '!=', $me->id)
            ->orderBy('name')
            ->get(['id', 'name']);

        $dilaporkan = Laporan::where('id_pelapor', $me->id)
            ->whereNotNull('id_pesan')
            ->pluck('id_pesan')
            ->all();

        return view('memori.pesan.index', compact('pesan', 'dilaporkan', 'users', 'taggedCount', 'filter'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'isi_pesan'  => ['required', 'string', 'max:500'],
            'id_tertuju' => ['nullable', 'integer', 'exists:users,id'],
            'anonim'     => ['nullable', 'boolean'],
        ]);

        $anonim = $request->boolean('anonim');

        Pesan::forceCreate([
            'isi_pesan'   => $data['isi_pesan'],
            'anonim'      => $anonim,
            // Pesan anonim tidak menyimpan identitas pengirim sama sekali.
            'id_pengguna' => $anonim ? null : $request->user()->id,
            'id_tertuju'  => $data['id_tertuju'] ?? null,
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
