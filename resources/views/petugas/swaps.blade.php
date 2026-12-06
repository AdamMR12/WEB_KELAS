@extends('layouts.app')

@section('title', 'Tukar Jadwal Piket')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#0369A1]">Area Petugas Piket</p>
            <h1 class="text-2xl font-bold text-[#0F172A]">Pergantian Jadwal</h1>
            <p class="text-sm text-gray-600">Pilih petugas pengganti berdasarkan hari, lalu tuliskan alasan pengajuan untuk ditinjau ketua kelas.</p>
        </div>
        <a href="{{ route('petugas.dashboard') }}" class="px-4 py-2 rounded-lg bg-[#DBEAFE] text-[#0369A1] text-sm font-semibold hover:bg-[#BFDBFE] transition shrink-0">
            Kembali ke Jadwal Piket
        </a>
    </div>

    @if ($piket)
        @php($jadwalPerHari = $jadwalLain->groupBy('hari'))
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <section class="lg:col-span-2 bg-white rounded-lg shadow p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-[#0F172A]">Ajukan Tukar Jadwal</h2>
                    <span class="px-3 py-1 rounded-full bg-[#DBEAFE] text-[#0369A1] text-xs font-bold">{{ $jadwalLain->count() }} petugas tersedia</span>
                </div>
                <div class="p-3 rounded-lg bg-[#DBEAFE] border border-[#BFDBFE] text-xs text-[#0369A1]">
                    <strong class="text-[#0F172A]">Jadwalmu:</strong> {{ $piket->hari }} · {{ $piket->tugas }} · {{ $piket->waktu_pengambilan ? substr($piket->waktu_pengambilan, 0, 5) : 'jam belum diatur' }}
                </div>

                <form method="POST" action="{{ route('petugas.swaps.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="swap-search" class="block text-xs font-bold text-[#0369A1] mb-2">Pilih petugas pengganti <span class="text-[#B45309]">*</span></label>
                        @if ($jadwalLain->isNotEmpty())
                            <input id="swap-search" type="search" placeholder="Cari nama atau tugas petugas..." autocomplete="off"
                                   class="w-full rounded-lg border border-blue-200 px-3 py-2 text-sm mb-3 focus:border-[#1D4ED8] focus:outline-none">
                            <div class="flex flex-wrap gap-2 mb-3">
                                <button type="button" data-swap-day="all" class="px-3 py-1 rounded-full text-xs font-bold border bg-white border-[#1D4ED8] text-[#1D4ED8]">Semua</button>
                                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $namaHari)
                                    @if ($jadwalPerHari->has($namaHari))
                                        <button type="button" data-swap-day="{{ $namaHari }}" class="px-3 py-1 rounded-full text-xs font-bold border bg-[#DBEAFE] border-[#BFDBFE] text-[#0369A1]">{{ $namaHari }}</button>
                                    @endif
                                @endforeach
                            </div>
                            <div class="space-y-3 max-h-80 overflow-y-auto pr-1" id="swap-picker-list">
                                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $namaHari)
                                    @if ($jadwalPerHari->has($namaHari))
                                        <div class="swap-day-group space-y-2" data-group-day="{{ $namaHari }}">
                                            <h3 class="text-xs font-bold uppercase tracking-wider text-[#0369A1]">{{ $namaHari }}</h3>
                                            @foreach ($jadwalPerHari[$namaHari] as $jadwal)
                                                <label class="swap-option flex items-center gap-3 p-3 rounded-lg border border-slate-200 hover:border-[#1D4ED8] cursor-pointer" data-search="{{ strtolower($jadwal->user->name.' '.$jadwal->hari.' '.$jadwal->tugas) }}">
                                                    <input type="radio" name="target_piket_id" value="{{ $jadwal->id }}" @checked((string) old('target_piket_id') === (string) $jadwal->id) required>
                                                    <span class="w-7 h-7 rounded-full bg-[#DBEAFE] text-[#1D4ED8] flex items-center justify-center text-xs font-bold shrink-0">{{ $jadwal->nomor_absen ?? strtoupper(substr($jadwal->user->name, 0, 1)) }}</span>
                                                    <div class="min-w-0 flex-1 text-xs">
                                                        <p class="font-bold text-[#0F172A]">{{ $jadwal->user->name }} <span class="ml-1 px-2 py-0.5 rounded bg-[#DBEAFE] text-[#0369A1]">{{ $jadwal->hari }}</span></p>
                                                        <p class="text-slate-500">{{ $jadwal->tugas }} · {{ $jadwal->waktu_pengambilan ? substr($jadwal->waktu_pengambilan, 0, 5) : '—' }}–{{ $jadwal->waktu_pengembalian ? substr($jadwal->waktu_pengembalian, 0, 5) : '—' }}</p>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-slate-500">Belum ada jadwal petugas lain yang tersedia untuk ditukar.</p>
                        @endif
                    </div>

                    <div>
                        <label for="note" class="block text-xs font-bold text-[#0369A1] mb-1">Alasan tukar jadwal <span class="text-[#B45309]">*</span></label>
                        <textarea id="note" name="note" maxlength="500" rows="3" required placeholder="Tuliskan alasan yang jelas, misalnya ada kegiatan organisasi atau izin berhalangan hadir."
                                  class="w-full rounded-lg border border-blue-200 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none">{{ old('note') }}</textarea>
                    </div>

                    <button type="submit" @disabled($jadwalLain->isEmpty()) class="px-4 py-2 rounded-lg bg-[#1D4ED8] text-white text-sm font-semibold hover:bg-[#1E40AF] disabled:opacity-50">
                        Kirim permintaan
                    </button>
                </form>
            </section>

            <section class="bg-white rounded-lg shadow p-6 space-y-3">
                <h2 class="text-lg font-bold text-[#0F172A]">Alur Keputusan</h2>
                <p class="text-xs text-slate-600 leading-relaxed">Ketua kelas meninjau permintaan dan alasan yang kamu kirim. Jika disetujui, pergantian berlaku <strong>sementara untuk minggu ini saja</strong> (minggu depan jadwal otomatis kembali ke hari asal). Jika ditolak, jadwal tidak berubah.</p>
                <div class="p-3 rounded-lg bg-[#DBEAFE] border border-[#BFDBFE] text-xs text-[#0369A1]">
                    Kartu lab tidak ikut ditukar sebagai perlengkapan petugas. Kartu diambil oleh dosen.
                </div>
            </section>
        </div>
    @else
        <section class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold text-[#0F172A]">Akun belum memiliki jadwal</h2>
            <p class="text-sm text-slate-600">Minta ketua kelas menghubungkan akunmu dengan jadwal piket terlebih dahulu.</p>
        </section>
    @endif

    <section class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-lg font-bold text-[#0F172A]">Riwayat Permintaan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[#0369A1] text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Jadwal Diminta</th>
                        <th class="px-4 py-3">Jadwal Pengganti</th>
                        <th class="px-4 py-3">Alasan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Catatan Ketua</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($permintaan as $item)
                        <tr>
                            <td class="px-4 py-3">{{ $item->requesterPiket->hari }} · {{ $item->requesterPiket->tugas }}</td>
                            <td class="px-4 py-3">{{ $item->targetPiket->user?->name ?? $item->targetPiket->nama }} · {{ $item->targetPiket->hari }} · {{ $item->targetPiket->tugas }}</td>
                            <td class="px-4 py-3">{{ $item->note ?: '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded text-xs font-bold {{ $item->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-[#B45309]') }}">
                                    {{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$item->status] ?? $item->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $item->review_note ?: '—' }}</td>
                            <td class="px-4 py-3">
                                @if ($item->status === 'pending')
                                    <form method="POST" action="{{ route('petugas.swaps.cancel', $item) }}" onsubmit="return confirm('Batalkan pengajuan tukar jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 rounded bg-amber-100 text-[#B45309] text-xs font-semibold hover:bg-amber-200">Batalkan</button>
                                    </form>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada permintaan tukar jadwal.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
<script>
    const swapSearch = document.getElementById('swap-search');
    const swapDayButtons = document.querySelectorAll('[data-swap-day]');
    const swapGroups = document.querySelectorAll('.swap-day-group');
    let activeDay = 'all';

    function filterSwapOptions() {
        const query = (swapSearch?.value || '').trim().toLowerCase();
        swapGroups.forEach((group) => {
            const dayMatches = activeDay === 'all' || group.dataset.groupDay === activeDay;
            let groupVisible = 0;
            group.querySelectorAll('.swap-option').forEach((option) => {
                const show = dayMatches && (!query || option.dataset.search.includes(query));
                option.style.display = show ? 'flex' : 'none';
                if (show) groupVisible++;
            });
            group.style.display = groupVisible > 0 ? 'block' : 'none';
        });
    }

    swapDayButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeDay = button.dataset.swapDay;
            swapDayButtons.forEach((btn) => {
                const active = btn === button;
                btn.className = `px-3 py-1 rounded-full text-xs font-bold border ${active ? 'bg-white border-[#1D4ED8] text-[#1D4ED8]' : 'bg-[#DBEAFE] border-[#BFDBFE] text-[#0369A1]'}`;
            });
            filterSwapOptions();
        });
    });
    swapSearch?.addEventListener('input', filterSwapOptions);
</script>
@endsection
