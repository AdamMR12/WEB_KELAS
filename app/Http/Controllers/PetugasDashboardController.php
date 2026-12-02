<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\JadwalHapusPapanTulis;
use App\Models\Piket;
use App\Models\PiketSwapRequest;
use App\Models\User;
use App\Support\PiketContext;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetugasDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = PiketContext::petugas($request);
        $piket = $user?->piket?->load(['item', 'latestPengambilan']);
        $jadwalHapus = $piket
            ? JadwalHapusPapanTulis::query()->where('user_id', $user->id)->where('hari', $piket->hari)->first()
            : null;

        $activeSwap = $piket
            ? PiketSwapRequest::query()
                ->activeThisWeek()
                ->where(function ($q) use ($piket): void {
                    $q->where('requester_piket_id', $piket->id)
                        ->orWhere('target_piket_id', $piket->id);
                })
                ->with(['requesterPiket', 'targetPiket'])
                ->latest('id')
                ->first()
            : null;

        $effectivePiket = $piket;
        if ($activeSwap && $piket) {
            $effectivePiket = $activeSwap->requester_piket_id === $piket->id
                ? $activeSwap->targetPiket
                : $activeSwap->requesterPiket;
        }

        return view('petugas.dashboard', [
            'currentPetugas' => $user,
            'daftarPetugas' => auth()->check()
                ? collect()
                : User::query()->where('role', 'petugas')->orderBy('name')->get(),
            'piket' => $piket,
            'effectivePiket' => $effectivePiket,
            'activeSwap' => $activeSwap,
            'jadwalHapus' => $jadwalHapus,
            'items' => Item::query()->orderBy('kode_item')->get(),
            'jadwalKelas' => Piket::query()
                ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 ELSE 5 END")
                ->orderBy('id')
                ->get()
                ->groupBy('hari'),
            'permintaanAktif' => $user
                ? PiketSwapRequest::query()
                    ->where('requester_user_id', $user->id)
                    ->where('status', 'pending')
                    ->count()
                : 0,
        ]);
    }
}