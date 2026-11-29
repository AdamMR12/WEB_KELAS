<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Media;
use App\Models\Pesan;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemoriLaporanController extends Controller
{
    private const STATUS = ['menunggu', 'ditindak', 'ditolak'];

    // ---- User terverifikasi ----

    public function store(Request $request)
    {
        $data = $request->validate([
            'tipe'   => ['required', 'in:media,pesan'],
            'id'     => ['required', 'integer'],
            'alasan' => ['required', 'string', 'max:500'],
        ]);

        $user   = $request->user();
        $kolom  = $data['tipe'] === 'media' ? 'id_media' : 'id_pesan';
        $target = $data['tipe'] === 'media'
            ? Media::visible()->findOrFail($data['id'])
            : Pesan::visible()->findOrFail($data['id']);

        $duplikat = Laporan::where('id_pelapor', $user->id)->where($kolom, $target->getKey())->exists();

        if ($duplikat) {
            return back()->withErrors(['alasan' => 'Anda sudah melaporkan konten ini.']);
        }

        try {
            Laporan::forceCreate([
                $kolom            => $target->getKey(),
                'id_pelapor'      => $user->id,
                'alasan'          => $data['alasan'],
                'status'          => 'menunggu',
                'tanggal_laporan' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            return back()->withErrors(['alasan' => 'Anda sudah melaporkan konten ini.']);
        }

        return back()->with('status', 'Laporan dikirim. Terima kasih.');
    }

    // ---- Admin (level:1) ----

    public function index(Request $request)
    {
        $status = in_array($request->query('status'), self::STATUS, true) ? $request->query('status') : 'menunggu';

        $laporan = Laporan::query()
            ->with(['media.album', 'pesan', 'pelapor'])
            ->where('status', $status)
            ->orderByDesc('id_laporan')
            ->paginate(20)
            ->withQueryString();

        $jumlah = Laporan::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('memori.laporan.index', compact('laporan', 'status', 'jumlah'));
    }

    /** Ditindak: sembunyikan konten + tandai semua laporan menunggu untuk konten yang sama. */
    public function tindak(Laporan $laporan)
    {
        if ($laporan->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Laporan ini sudah diproses.']);
        }

        DB::transaction(function () use ($laporan) {
            if ($laporan->id_media) {
                DB::table('media')->where('id_media', $laporan->id_media)->update(['disembunyikan' => true]);
                DB::table('laporan')->where('id_media', $laporan->id_media)->where('status', 'menunggu')->update(['status' => 'ditindak']);
            }

            if ($laporan->id_pesan) {
                DB::table('pesan')->where('id_pesan', $laporan->id_pesan)->update(['disembunyikan' => true]);
                DB::table('laporan')->where('id_pesan', $laporan->id_pesan)->where('status', 'menunggu')->update(['status' => 'ditindak']);
            }
        });

        return back()->with('status', 'Konten disembunyikan dan laporan ditandai ditindak.');
    }

    public function tolak(Laporan $laporan)
    {
        if ($laporan->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Laporan ini sudah diproses.']);
        }

        DB::table('laporan')->where('id_laporan', $laporan->getKey())->update(['status' => 'ditolak']);

        return back()->with('status', 'Laporan ditolak.');
    }
}
