<?php

namespace App\Http\Controllers;

use App\Models\Piket;
use App\Models\PiketSwapRequest;
use App\Notifications\SwapRequestReceived;
use App\Support\PiketContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PiketSwapController extends Controller
{
    public function petugasIndex(Request $request): View
    {
        $user = PiketContext::petugas($request);

        return view('petugas.swaps', [
            'piket' => $user?->piket,
            'jadwalLain' => Piket::query()
                ->whereNotNull('user_id')
                ->when($user, fn ($q) => $q->where('user_id', '!=', $user->id))
                ->with('user')
                ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 ELSE 5 END")
                ->orderBy('nama')
                ->get(),
            'permintaan' => $user
                ? PiketSwapRequest::query()
                    ->where('requester_user_id', $user->id)
                    ->with(['requesterPiket', 'targetPiket'])
                    ->latest()
                    ->get()
                : collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'target_piket_id' => ['required', 'integer', 'exists:pikets,id'],
            'note' => ['required', 'string', 'max:500'],
        ], [
            'target_piket_id.required' => 'Pilih salah satu petugas yang ingin diajak bertukar jadwal.',
            'note.required' => 'Alasan tukar jadwal wajib diisi.',
        ]);
        $user = PiketContext::petugas($request);
        $piket = $user?->piket;

        if (! $piket || ! $user) {
            return back()->withErrors(['target_piket_id' => 'Akun ini belum terhubung dengan jadwal piket.'])->withInput();
        }

        $targetPiket = Piket::query()->whereNotNull('user_id')->findOrFail($data['target_piket_id']);
        if ($targetPiket->id === $piket->id || $targetPiket->user_id === $user->id) {
            return back()->withErrors(['target_piket_id' => 'Pilih jadwal petugas lain.'])->withInput();
        }

        $alreadyPending = PiketSwapRequest::query()
            ->where('requester_user_id', $user->id)
            ->where('status', 'pending')
            ->exists();
        if ($alreadyPending) {
            return back()->withErrors(['target_piket_id' => 'Tunggu keputusan ketua kelas sebelum mengajukan permintaan lain.']);
        }

        DB::transaction(function () use ($user, $piket, $targetPiket, $data): void {
            PiketSwapRequest::create([
                'requester_user_id' => $user->id,
                'requester_piket_id' => $piket->id,
                'target_piket_id' => $targetPiket->id,
                'note' => $data['note'] ?? null,
            ]);
        });

        return redirect()->route('petugas.swaps.index')->with('success', 'Permintaan pergantian piket dikirim ke ketua kelas.');
    }

    public function cancel(Request $request, PiketSwapRequest $swapRequest): RedirectResponse
    {
        $user = PiketContext::petugas($request);
        abort_unless($user && $swapRequest->requester_user_id === $user->id, 403);

        if ($swapRequest->status !== 'pending') {
            return back()->withErrors(['swap' => 'Pengajuan yang sudah diputuskan tidak dapat dibatalkan.']);
        }

        $swapRequest->delete();

        return redirect()->route('petugas.swaps.index')->with('success', 'Permintaan tukar jadwal berhasil dibatalkan.');
    }

    public function adminIndex(): View
    {
        return view('admin.swaps', [
            'permintaan' => PiketSwapRequest::query()
                ->with(['requester', 'requesterPiket', 'targetPiket.user', 'reviewer'])
                ->latest()
                ->get(),
        ]);
    }

    public function approve(Request $request, PiketSwapRequest $swapRequest): RedirectResponse
    {
        return $this->review($request, $swapRequest, 'approved');
    }

    public function reject(Request $request, PiketSwapRequest $swapRequest): RedirectResponse
    {
        return $this->review($request, $swapRequest, 'rejected');
    }

    private function review(Request $request, PiketSwapRequest $swapRequest, string $status): RedirectResponse
    {
        $data = $request->validate(['review_note' => ['nullable', 'string', 'max:500']]);
        $admin = PiketContext::admin();

        DB::transaction(function () use ($admin, $swapRequest, $status, $data): void {
            $lockedRequest = PiketSwapRequest::query()->lockForUpdate()->findOrFail($swapRequest->id);
            abort_unless($lockedRequest->status === 'pending', 409, 'Permintaan ini sudah diproses.');

            $second = null;
            if ($status === 'approved') {
                $first = Piket::query()->lockForUpdate()->findOrFail($lockedRequest->requester_piket_id);
                $second = Piket::query()->lockForUpdate()->findOrFail($lockedRequest->target_piket_id);
                abort_unless(
                    $first->user_id === $lockedRequest->requester_user_id && $second->user_id !== null,
                    409,
                    'Kepemilikan jadwal berubah. Permintaan tidak dapat disetujui.'
                );
            }

            $lockedRequest->update([
                'status' => $status,
                'berlaku_mulai' => $status === 'approved' ? now()->startOfWeek()->toDateString() : null,
                'berlaku_sampai' => $status === 'approved' ? now()->endOfWeek()->toDateString() : null,
                'reviewed_by_user_id' => $admin?->id,
                'review_note' => $data['review_note'] ?? null,
            ]);

            if ($status === 'approved' && $second?->user) {
                $second->user->notify(new SwapRequestReceived($lockedRequest));
            }
        });

        $message = $status === 'approved'
            ? 'Pergantian jadwal sementara (minggu ini) disetujui.'
            : 'Permintaan pergantian jadwal ditolak.';

        return redirect()->route('admin.swaps.index')->with('success', $message);
    }
}