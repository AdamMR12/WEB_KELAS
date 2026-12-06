<section class="bg-white rounded-lg shadow p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-lg font-bold text-[#0F172A]">Jadwal Piket &amp; Perlengkapan Kelas</h2>
                @if ($hariIniNama)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#DBEAFE] text-[#1E3A8A]">Hari {{ $hariIniNama }}</span>
                @endif
            </div>
            <p class="text-sm text-gray-600">
                @if (auth()->user()->isAdmin())
                    Pantau jadwal piket harian, status perlengkapan, bukti foto pengambilan, dan persetujuan tukar jadwal.
                @else
                    Cek giliran piketmu, unggah foto bukti pengambilan perlengkapan, atau ajukan tukar jadwal sementara.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.pikets.index') }}"
                   class="inline-flex items-center justify-center px-3.5 py-2 bg-[#1D4ED8] text-white text-xs font-semibold rounded-lg hover:bg-[#1E40AF] transition">
                    Kelola Jadwal Piket
                </a>
                <a href="{{ route('admin.swaps.index') }}"
                   class="inline-flex items-center justify-center px-3.5 py-2 bg-[#DBEAFE] text-[#0369A1] text-xs font-semibold rounded-lg hover:bg-[#BFDBFE] transition">
                    Persetujuan Tukar ({{ $piketPendingSwaps ?? 0 }})
                </a>
            @else
                <a href="{{ route('petugas.dashboard') }}"
                   class="inline-flex items-center justify-center px-3.5 py-2 bg-[#1D4ED8] text-white text-xs font-semibold rounded-lg hover:bg-[#1E40AF] transition">
                    Buka Halaman Piket
                </a>
                <a href="{{ route('petugas.swaps.index') }}"
                   class="inline-flex items-center justify-center px-3.5 py-2 bg-[#DBEAFE] text-[#0369A1] text-xs font-semibold rounded-lg hover:bg-[#BFDBFE] transition">
                    Tukar Jadwal
                </a>
            @endif
        </div>
    </div>

    {{-- Status Perlengkapan --}}
    @if (($piketItems ?? collect())->isNotEmpty())
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
            @foreach ($piketItems as $item)
                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-[#0F172A] truncate">{{ $item->nama_item }}</p>
                        <p class="text-[11px] text-slate-500">{{ $item->kode_item }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 {{ $item->status_item === 'sedang_dipegang' ? 'bg-amber-100 text-[#B45309]' : 'bg-emerald-100 text-emerald-700' }}">
                        {{ $item->status_item === 'sedang_dipegang' ? 'Dipakai' : 'Tersedia' }}
                    </span>
                </div>
            @endforeach
        </div>
    @endif

    @if (auth()->user()->isAdmin())
        {{-- Ringkasan Admin: Log Pengambilan & Foto Bukti --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div class="p-3.5 rounded-lg bg-[#DBEAFE]/50 border border-[#BFDBFE]">
                <p class="text-xs text-slate-600">Total Jadwal Piket</p>
                <p class="text-2xl font-bold text-[#0369A1]">{{ $piketTotal ?? 0 }}</p>
            </div>
            <div class="p-3.5 rounded-lg bg-amber-50 border border-amber-200">
                <p class="text-xs text-slate-600">Menunggu Persetujuan Tukar</p>
                <p class="text-2xl font-bold text-[#B45309]">{{ $piketPendingSwaps ?? 0 }}</p>
            </div>
            <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200">
                <p class="text-xs text-slate-600">Petugas Hari {{ $hariIniNama ?? 'Ini' }}</p>
                <p class="text-2xl font-bold text-[#0F172A]">{{ ($piketHariIni ?? collect())->count() }}</p>
            </div>
        </div>

        @if (($pengambilanTerbaru ?? collect())->isNotEmpty())
            <div class="overflow-x-auto border border-slate-200 rounded-lg">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 uppercase">
                        <tr>
                            <th class="px-3 py-2">Petugas</th>
                            <th class="px-3 py-2">Hari &amp; Tugas</th>
                            <th class="px-3 py-2">Status</th>
                            <th class="px-3 py-2">Foto Bukti</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($pengambilanTerbaru as $log)
                            <tr>
                                <td class="px-3 py-2 font-medium text-slate-800">{{ $log->user?->name ?? '—' }}</td>
                                <td class="px-3 py-2 text-slate-600">{{ $log->piket?->hari }} · {{ $log->piket?->tugas }}</td>
                                <td class="px-3 py-2">
                                    <span class="px-2 py-0.5 rounded font-semibold {{ $log->status_pengambilan === 'sudah_kembali' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-[#B45309]' }}">
                                        {{ ['belum_diambil' => 'Belum Diambil', 'sedang_dipegang' => 'Sedang Dipegang', 'sudah_kembali' => 'Sudah Kembali'][$log->status_pengambilan] ?? $log->status_pengambilan }}
                                    </span>
                                </td>
                                <td class="px-3 py-2">
                                    @if ($log->foto_pengambilan)
                                        <a href="{{ asset('storage/'.$log->foto_pengambilan) }}" target="_blank" rel="noopener" class="text-[#1D4ED8] font-semibold hover:underline">Lihat foto</a>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @else
        {{-- Ringkasan Petugas: Giliran Piket Saya --}}
        @if ($piketSaya)
            @php($jadwalAktif = $effectivePiket ?? $piketSaya)
            @php($pengambilan = $piketSaya->latestPengambilan)
            @php($statusPengambilan = $pengambilan?->status_pengambilan ?? 'belum_diambil')
            <div class="p-4 rounded-lg border border-[#BFDBFE] bg-[#DBEAFE]/30">
                @if ($activeSwap)
                    <p class="mb-2 text-xs font-semibold text-[#B45309] bg-amber-50 border border-amber-200 rounded px-3 py-1.5">
                        Tukar sementara minggu ini ({{ $activeSwap->berlaku_mulai->format('d/m') }}–{{ $activeSwap->berlaku_sampai->format('d/m') }}): menggantikan {{ $jadwalAktif->nama }} ({{ $jadwalAktif->hari }}). Minggu depan kembali ke {{ $piketSaya->hari }}.
                    </p>
                @endif
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold text-[#0369A1] uppercase">Giliran Piket Kamu</p>
                        <p class="text-base font-bold text-[#0F172A]">{{ $jadwalAktif->hari }} · {{ $jadwalAktif->tugas }}</p>
                        <p class="text-xs text-slate-600">
                            Waktu: {{ $jadwalAktif->waktu_pengambilan ? substr($jadwalAktif->waktu_pengambilan, 0, 5) : '—' }} – {{ $jadwalAktif->waktu_pengembalian ? substr($jadwalAktif->waktu_pengembalian, 0, 5) : '—' }}
                            · Status: <strong>{{ ['belum_diambil' => 'Belum Diambil', 'sedang_dipegang' => 'Sedang Dipegang', 'sudah_kembali' => 'Sudah Kembali'][$statusPengambilan] ?? $statusPengambilan }}</strong>
                        </p>
                    </div>
                    <a href="{{ route('petugas.dashboard') }}" class="inline-flex items-center justify-center px-3.5 py-2 bg-[#1D4ED8] text-white text-xs font-semibold rounded-lg hover:bg-[#1E40AF] transition shrink-0">
                        Catat Ambil / Kembalikan
                    </a>
                </div>
            </div>
        @elseif (($piketHariIni ?? collect())->isNotEmpty())
            <div class="p-4 rounded-lg border border-slate-200 bg-slate-50">
                <p class="text-xs font-bold text-[#0369A1] uppercase mb-1">Petugas Piket Hari {{ $hariIniNama }}</p>
                <p class="text-xs text-slate-700">{{ $piketHariIni->map(fn ($p) => $p->nama.' ('.$p->tugas.')')->implode(' · ') }}</p>
            </div>
        @else
            <p class="text-sm text-slate-500">Belum ada jadwal piket hari ini.</p>
        @endif
    @endif
</section>
