<?php

namespace App\Http\Controllers;

use App\Models\Piket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PiketController extends Controller
{
    private const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    private const TUGAS = [
        'Mengambil proyektor',
        'Mengambil terminal',
        'Mengambil kabel HDMI',
        'Menghapus papan tulis',
    ];

    public function index(Request $request): View
    {
        return $this->formPage(null, $request);
    }

    public function create(Request $request): View
    {
        return $this->formPage(null, $request);
    }

    public function store(Request $request): RedirectResponse
    {
        Piket::create($this->validatedData($request));

        return redirect()->route('admin.pikets.index')->with('success', 'Jadwal piket berhasil ditambahkan.');
    }

    public function edit(Request $request, Piket $piket): View
    {
        return $this->formPage($piket, $request);
    }

    public function update(Request $request, Piket $piket): RedirectResponse
    {
        $piket->update($this->validatedData($request));

        return redirect()->route('admin.pikets.index')->with('success', 'Jadwal piket berhasil diperbarui.');
    }

    public function destroy(Piket $piket): RedirectResponse
    {
        $piket->delete();

        return redirect()->route('admin.pikets.index')->with('success', 'Jadwal piket berhasil dihapus.');
    }

    private function formPage(?Piket $piket = null, ?Request $request = null): View
    {
        $validated = $request?->validate([
            'hari' => ['sometimes', 'nullable', 'string', 'in:'.implode(',', self::HARI)],
        ]) ?? [];
        $selectedHari = $validated['hari'] ?? null;

        $allPikets = Piket::query()
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 ELSE 5 END")
            ->orderBy('id')
            ->get();

        $schedulesByDay = $allPikets->groupBy('hari');
        $visibleDays = $selectedHari ? [$selectedHari] : self::HARI;

        return view('admin.pikets.index', [
            'pikets' => $allPikets,
            'piket' => $piket ?? new Piket(),
            'editing' => $piket !== null,
            'hari' => self::HARI,
            'tugas' => self::TUGAS,
            'schedulesByDay' => $schedulesByDay,
            'visibleDays' => $visibleDays,
            'selectedHari' => $selectedHari,
        ]);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nomor_absen' => ['nullable', 'integer', 'min:1', 'max:99'],
            'hari' => ['required', 'string', 'in:' . implode(',', self::HARI)],
            'tugas' => ['required', 'string', 'in:' . implode(',', self::TUGAS)],
            'waktu_pengambilan' => ['required', 'date_format:H:i'],
            'waktu_pengembalian' => ['required', 'date_format:H:i', 'after:waktu_pengambilan'],
        ]);
    }
}