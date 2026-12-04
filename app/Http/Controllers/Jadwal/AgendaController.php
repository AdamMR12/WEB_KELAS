<?php

namespace App\Http\Controllers\Jadwal;

use App\Http\Controllers\Controller;
use App\Models\Jadwal\AgendaAkademik;
use App\Models\Jadwal\AgendaCategory;
use App\Models\Jadwal\AgendaNonAkademik;
use App\Models\Jadwal\AgendaStatus;
use App\Models\Jadwal\JadwalAgenda;
use App\Models\Jadwal\Ruangan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $jenis = strtoupper($request->query('jenis', 'SEMUA'));
        if (! in_array($jenis, ['SEMUA', 'AKADEMIK', 'NON_AKADEMIK'], true)) {
            $jenis = 'SEMUA';
        }
        $kategori = strtoupper($request->query('kategori', 'SEMUA'));

        $categories = AgendaCategory::all();

        $query = JadwalAgenda::with(['agendaAkademik.ruanganLokasi', 'agendaNonAkademik']);

        if ($jenis === 'AKADEMIK') {
            $query->whereHas('agendaAkademik');
        } elseif ($jenis === 'NON_AKADEMIK') {
            $query->whereHas('agendaNonAkademik');
        } elseif ($kategori !== 'SEMUA') {
            $query->whereHas('agendaNonAkademik', fn ($q) => $q->where('kategori', $kategori));
        }

        $agendas = $query->orderBy('tanggal')->orderBy('jam_mulai')->get();

        $totalCount = JadwalAgenda::count();
        $akademikCount = JadwalAgenda::whereHas('agendaAkademik')->count();
        $nonAkademikCount = JadwalAgenda::whereHas('agendaNonAkademik')->count();

        $categoryCounts = JadwalAgenda::join('agenda_non_akademik', 'jadwal_agenda.id_non_akademik', '=', 'agenda_non_akademik.id_non_akademik')
            ->selectRaw('agenda_non_akademik.kategori, count(*) as count')
            ->groupBy('agenda_non_akademik.kategori')
            ->pluck('count', 'kategori');

        $nearest = JadwalAgenda::whereDate('tanggal', '>=', Carbon::today())
            ->orderBy('tanggal')
            ->first() ?? JadwalAgenda::orderBy('tanggal')->first();

        $nearestDate = $nearest && $nearest->tanggal
            ? Carbon::parse($nearest->tanggal)->locale('id')->translatedFormat('d M Y')
            : Carbon::today()->locale('id')->translatedFormat('d M Y');

        return view('jadwal.agenda.index', compact(
            'agendas',
            'categories',
            'categoryCounts',
            'jenis',
            'kategori',
            'totalCount',
            'akademikCount',
            'nonAkademikCount',
            'nearestDate'
        ));
    }

    public function create(Request $request)
    {
        $today = Carbon::today();
        $defaultDate = $today->toDateString();
        $defaultDisplay = $today->locale('id')->translatedFormat('l, d M Y');

        $categories = AgendaCategory::all();
        $statuses = $this->getStatuses();
        $ruanganList = Ruangan::orderBy('nama_ruangan')->get();

        $firstCatKode = $categories->first()?->kode ?? 'ORGANISASI';
        $selectedKategori = strtoupper($request->query('kategori', $firstCatKode));

        return view('jadwal.agenda.create', compact(
            'defaultDate',
            'defaultDisplay',
            'selectedKategori',
            'categories',
            'statuses',
            'ruanganList'
        ));
    }

    public function store(Request $request)
    {
        $request->merge([
            'tanggal_mulai' => $this->normalizeDateInput($request->input('tanggal_mulai')),
            'tanggal_selesai' => $this->normalizeDateInput($request->input('tanggal_selesai')),
        ]);

        $jenis = strtoupper($request->input('jenis_agenda', 'NON_AKADEMIK'));
        if (! in_array($jenis, ['AKADEMIK', 'NON_AKADEMIK'], true)) {
            $jenis = 'NON_AKADEMIK';
        }
        $isAkademik = $jenis === 'AKADEMIK';

        $validated = $request->validate([
            'jenis_agenda' => 'nullable|string|in:AKADEMIK,NON_AKADEMIK',
            'judul' => 'required|string|max:150',
            'kategori' => $isAkademik ? 'nullable|string|max:100' : 'required|string|max:100',
            'status' => 'required|string|max:100',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'tanggal_display' => 'nullable|string|max:100',
            'waktu' => $isAkademik ? 'nullable|string|max:100' : 'required|string|max:100',
            'lokasi' => $isAkademik ? 'nullable|string|max:100' : 'required|string|max:100',
            'koordinator' => 'nullable|string|max:150',
            'sumber' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string',
        ]);

        if (empty($validated['tanggal_display'])) {
            $mulai = Carbon::parse($validated['tanggal_mulai'])->locale('id');
            if (! empty($validated['tanggal_selesai'])) {
                $selesai = Carbon::parse($validated['tanggal_selesai'])->locale('id');
                $validated['tanggal_display'] = $mulai->format('d/m/Y').' - '.$selesai->format('d/m/Y');
            } else {
                $validated['tanggal_display'] = $mulai->format('d/m/Y');
            }
        }

        $waktuText = trim($validated['waktu'] ?? '');
        if ($isAkademik && $waktuText === '') {
            $waktuText = '-';
        }

        // Ekstrak jam_mulai & jam_selesai dari teks waktu (misal "15:30 WIB" atau "09:00 - 15:00 WIB")
        preg_match_all('/\b(\d{1,2})[:.](\d{2})\b/', $waktuText, $matches, PREG_SET_ORDER);
        $jamMulai = isset($matches[0])
            ? sprintf('%02d:%02d:00', min(23, (int) $matches[0][1]), min(59, (int) $matches[0][2]))
            : '08:00:00';
        $jamSelesai = isset($matches[1])
            ? sprintf('%02d:%02d:00', min(23, (int) $matches[1][1]), min(59, (int) $matches[1][2]))
            : null;

        $lokasiClean = trim($validated['lokasi'] ?? '');
        if ($isAkademik && $lokasiClean === '') {
            $lokasiClean = 'Kampus / Portal Akademik';
        }
        $isOnline = in_array(strtolower($lokasiClean), ['daring', 'online', 'daring / online', '-'], true);
        $ruangan = $isAkademik && ! $isOnline ? Ruangan::firstOrCreate(['nama_ruangan' => $lokasiClean]) : null;

        $koordinatorValue = $isAkademik
            ? (trim($validated['sumber'] ?? '') ?: 'Kalender Akademik Kampus')
            : ($validated['koordinator'] ?? null);

        $agendaData = [
            'nama_agenda' => trim($validated['judul']),
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status' => $validated['status'],
        ];

        $agendaMaster = $isAkademik
            ? AgendaAkademik::create($agendaData + [
                'sumber' => $koordinatorValue,
                'id_ruangan' => $ruangan?->id_ruangan,
            ])
            : AgendaNonAkademik::create($agendaData + [
                'kategori' => $validated['kategori'],
                'koordinator' => $koordinatorValue,
                'tempat' => $lokasiClean,
            ]);

        JadwalAgenda::create([
            'id_non_akademik' => $isAkademik ? null : $agendaMaster->id_non_akademik,
            'id_akademik' => $isAkademik ? $agendaMaster->id_akademik : null,
            'tanggal' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
            'tanggal_display' => $validated['tanggal_display'],
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'waktu_label' => $waktuText,
        ]);

        return redirect()->route('agenda.index', ['jenis' => $jenis])
            ->with('success', $isAkademik ? 'Agenda akademik berhasil ditambahkan!' : 'Agenda non-akademik berhasil ditambahkan!');
    }

    public function destroy(JadwalAgenda $jadwalAgenda)
    {
        $agendaMaster = $jadwalAgenda->agendaAkademik ?? $jadwalAgenda->agendaNonAkademik;
        $jadwalAgenda->delete();

        if ($agendaMaster && $agendaMaster->jadwalAgenda()->count() === 0) {
            $agendaMaster->delete();
        }

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil dihapus!');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'kode' => 'nullable|string|max:50',
            'warna_bg' => 'nullable|string|in:amber,lime,cyan,rose,purple,emerald,navy',
        ]);

        $rawKode = ! empty($validated['kode']) ? $validated['kode'] : $validated['nama'];
        $cleanKode = strtoupper(preg_replace('/[^a-zA-Z0-9_]/', '', str_replace([' ', '-'], '_', $rawKode)));

        if (empty($cleanKode)) {
            $cleanKode = 'CAT_'.time();
        }

        if (AgendaCategory::where('kode', $cleanKode)->exists()) {
            return back()->with('error', "Kode kategori '{$cleanKode}' sudah digunakan!");
        }

        AgendaCategory::create([
            'nama' => $validated['nama'],
            'kode' => $cleanKode,
            'warna_bg' => $validated['warna_bg'] ?? 'amber',
        ]);

        return back()->with('success', "Kategori '{$validated['nama']}' berhasil ditambahkan!");
    }

    public function destroyCategory(AgendaCategory $category)
    {
        $nama = $category->nama;
        $category->delete();

        return back()->with('success', "Kategori '{$nama}' berhasil dihapus!");
    }

    private function getStatuses()
    {
        $statuses = AgendaStatus::all();

        if ($statuses->isEmpty()) {
            foreach (['Wajib', 'Tidak Wajib'] as $defaultStatus) {
                AgendaStatus::firstOrCreate(['nama' => $defaultStatus]);
            }

            $statuses = AgendaStatus::all();
        }

        return $statuses;
    }

    private function normalizeDateInput(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $value = trim($value);
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $value)) {
            try {
                $parsed = Carbon::createFromFormat('d/m/Y', $value);
                if ($parsed && $parsed->format('d/m/Y') === $value) {
                    return $parsed->toDateString();
                }
            } catch (\Throwable) {
                return $value;
            }
        }

        return $value;
    }
}
