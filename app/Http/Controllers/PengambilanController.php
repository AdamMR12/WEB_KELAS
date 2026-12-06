<?php

namespace App\Http\Controllers;

use App\Models\JadwalHapusPapanTulis;
use App\Models\Pengambilan;
use App\Support\PiketContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengambilanController extends Controller
{
    public function ambil(Request $request): RedirectResponse
    {
        $user = PiketContext::petugas($request);
        $piket = $user?->piket;

        if (! $piket) {
            return back()->withErrors(['piket' => 'Akun ini belum terhubung dengan jadwal piket.']);
        }

        $request->validate([
            'foto_pengambilan' => ['required', 'image', 'max:5120'],
        ], [
            'foto_pengambilan.required' => 'Foto bukti pengambilan wajib diunggah sebelum mengambil perlengkapan (proyektor, kabel HDMI, atau terminal).',
            'foto_pengambilan.image' => 'File bukti pengambilan harus berupa foto/gambar (JPG, PNG, atau WebP).',
            'foto_pengambilan.max' => 'Ukuran foto bukti maksimal 5 MB.',
        ]);

        $active = $piket->pengambilans()->where('status_pengambilan', 'sedang_dipegang')->exists();
        if ($active) {
            return back()->withErrors(['piket' => 'Perlengkapan saat ini masih berstatus sedang dipegang.']);
        }

        $fotoPath = $request->file('foto_pengambilan')->store('pengambilan', 'public');

        DB::transaction(function () use ($user, $piket, $fotoPath): void {
            Pengambilan::create([
                'piket_id' => $piket->id,
                'user_id' => $user->id,
                'waktu_ambil' => now(),
                'status_pengambilan' => 'sedang_dipegang',
                'foto_pengambilan' => $fotoPath,
            ]);

            if ($piket->item) {
                $piket->item->update(['status_item' => 'sedang_dipegang']);
            }
        });

        return redirect()->route('petugas.dashboard')->with('success', 'Pengambilan perlengkapan berhasil dicatat (Sedang Dipegang).');
    }

    public function kembalikan(Request $request): RedirectResponse
    {
        $user = PiketContext::petugas($request);
        $piket = $user?->piket;

        if (! $piket) {
            return back()->withErrors(['piket' => 'Akun ini belum terhubung dengan jadwal piket.']);
        }

        $active = $piket->pengambilans()
            ->where('status_pengambilan', 'sedang_dipegang')
            ->latest('id')
            ->first();

        if (! $active) {
            return back()->withErrors(['piket' => 'Belum ada catatan pengambilan yang aktif.']);
        }

        DB::transaction(function () use ($active, $piket): void {
            $active->update([
                'waktu_kembali' => now(),
                'status_pengambilan' => 'sudah_kembali',
            ]);

            if ($piket->item) {
                $piket->item->update(['status_item' => 'tersedia']);
            }
        });

        return redirect()->route('petugas.dashboard')->with('success', 'Pengembalian perlengkapan berhasil dicatat (Sudah Kembali).');
    }

    public function selesaiPapanTulis(Request $request): RedirectResponse
    {
        $user = PiketContext::petugas($request);
        $piket = $user?->piket;

        if (! $piket) {
            return back()->withErrors(['piket' => 'Akun ini belum terhubung dengan jadwal piket.']);
        }

        JadwalHapusPapanTulis::updateOrCreate(
            ['user_id' => $user->id, 'hari' => $piket->hari],
            ['tanggal' => now()->toDateString(), 'status_hapus' => 'sudah']
        );

        return redirect()->route('petugas.dashboard')->with('success', 'Status penghapusan papan tulis diperbarui menjadi Sudah.');
    }
}
