<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\JadwalHapusPapanTulis;
use App\Models\Piket;
use App\Models\PiketSwapRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetugasDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $piket = $user->piket?->load(['item', 'latestPengambilan']);
        $jadwalHapus = $piket
            ? JadwalHapusPapanTulis::query()->where('user_id', $user->id)->where('hari', $piket->hari)->first()
            : null;

        return view('petugas.dashboard', [
            'piket' => $piket,
            'jadwalHapus' => $jadwalHapus,
            'items' => Item::query()->orderBy('kode_item')->get(),
            'jadwalKelas' => Piket::query()
                ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 ELSE 5 END")
                ->orderBy('id')
                ->get()
                ->groupBy('hari'),
            'permintaanAktif' => PiketSwapRequest::query()
                ->where('requester_user_id', $user->id)
                ->where('status', 'pending')
                ->count(),
        ]);
    }
}