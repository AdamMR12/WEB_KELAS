@extends('layouts.piket')

@section('title', 'Tukar Jadwal')

@section('content')
    <header class="hero"><div><div class="eyebrow">Area petugas piket</div><h1>Pergantian jadwal</h1><p>Pilih petugas pengganti berdasarkan hari, lalu tuliskan alasan pengajuan untuk ditinjau ketua kelas.</p></div></header>
    @if ($piket)
        @php($jadwalPerHari = $jadwalLain->groupBy('hari'))
        <div class="columns">
            <section class="panel">
                <div class="panel-head"><h2>Ajukan tukar jadwal</h2><span class="pill">{{ $jadwalLain->count() }} petugas tersedia</span></div>
                <div class="panel-body">
                    <div class="info"><strong>Jadwalmu:</strong> {{ $piket->hari }} Â· {{ $piket->tugas }} Â· {{ $piket->waktu_pengambilan ? substr($piket->waktu_pengambilan, 0, 5) : 'jam belum diatur' }}</div>
                    <form method="POST" action="{{ route('petugas.swaps.store') }}">
                        @csrf
                        <div class="field">
                            <label for="swap-search">Pilih petugas pengganti <span class="required-mark">*</span></label>
                            @if ($jadwalLain->isNotEmpty())
                                <div class="swap-picker-toolbar">
                                    <input id="swap-search" type="search" placeholder="Cari nama atau tugas petugas..." autocomplete="off">
                                    <div class="day-tabs" style="margin-bottom:0" role="group" aria-label="Filter hari petugas pengganti">
                                        <button class="day-tab is-active" type="button" data-swap-day="all">Semua</button>
                                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $namaHari)
                                            @if ($jadwalPerHari->has($namaHari))
                                                <button class="day-tab" type="button" data-swap-day="{{ $namaHari }}">{{ $namaHari }}</button>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                <div class="swap-picker-list" id="swap-picker-list">
                                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $namaHari)
                                        @if ($jadwalPerHari->has($namaHari))
                                            <div class="swap-day-group" data-group-day="{{ $namaHari }}">
                                                <h3>{{ $namaHari }}</h3>
                                                <div class="swap-option-grid">
                                                    @foreach ($jadwalPerHari[$namaHari] as $jadwal)
                                                        <label class="swap-option" data-search="{{ strtolower($jadwal->user->name.' '.$jadwal->hari.' '.$jadwal->tugas) }}">
                                                            <input type="radio" name="target_piket_id" value="{{ $jadwal->id }}" @checked((string) old('target_piket_id') === (string) $jadwal->id) required>
                                                            <span class="avatar">{{ $jadwal->nomor_absen ?? strtoupper(substr($jadwal->user->name, 0, 1)) }}</span>
                                                            <span class="swap-option-body">
                                                                <span class="swap-option-top">
                                                                    <strong>{{ $jadwal->user->name }}</strong>
                                                                    <span class="pill">{{ $jadwal->hari }}</span>
                                                                </span>
                                                                <span class="swap-option-meta">{{ $jadwal->tugas }} Â· {{ $jadwal->waktu_pengambilan ? substr($jadwal->waktu_pengambilan, 0, 5) : 'Jam belum diatur' }}â€“{{ $jadwal->waktu_pengembalian ? substr($jadwal->waktu_pengembalian, 0, 5) : 'â€”' }}</span>
                                                            </span>
                                                            <span class="swap-option-check" aria-hidden="true"></span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                                <p class="selection-empty" id="swap-empty" hidden>Tidak ada petugas yang cocok dengan filter tersebut.</p>
                            @else
                                <p class="selection-empty">Belum ada jadwal petugas lain yang tersedia untuk ditukar.</p>
                            @endif
                        </div>
                        <div class="field">
                            <label for="note">Alasan tukar jadwal <span class="required-mark">*</span></label>
                            <textarea id="note" name="note" maxlength="500" placeholder="Tuliskan alasan yang jelas, misalnya ada kegiatan organisasi atau izin berhalangan hadir." required>{{ old('note') }}</textarea>
                        </div>
                        <button class="btn btn-primary" type="submit" @disabled($jadwalLain->isEmpty())><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h14l-3-3m5 13H6l3 3"/><path d="M18 7a4 4 0 0 1 2 3.5M6 17a4 4 0 0 1-2-3.5"/></svg>Kirim permintaan</button>
                    </form>
                </div>
            </section>
            <section class="panel">
                <div class="panel-head"><h2>Alur keputusan</h2></div>
                <div class="panel-body">
                    <p class="subtle">Ketua kelas meninjau permintaan dan alasan yang kamu kirim. Jika disetujui, pergantian berlaku <strong>sementara untuk minggu ini saja</strong> (minggu depan jadwal otomatis kembali ke hari asal). Jika ditolak, jadwal tidak berubah.</p>
                    <div class="info" style="margin:16px 0 0">Kartu lab tidak ikut ditukar sebagai perlengkapan petugas. Kartu diambil oleh dosen.</div>
                </div>
            </section>
        </div>
    @else
        <section class="panel"><div class="panel-body"><h2>Akun belum memiliki jadwal</h2><p class="subtle">Minta ketua kelas menghubungkan akunmu dengan jadwal piket terlebih dahulu.</p></div></section>
    @endif
    <section class="panel" style="margin-top:18px">
        <div class="panel-head"><h2>Riwayat permintaan</h2></div>
        <div class="table-wrap"><table><thead><tr><th>Jadwal yang diminta</th><th>Jadwal pengganti</th><th>Alasan</th><th>Status</th><th>Catatan ketua kelas</th><th>Aksi</th></tr></thead><tbody>
            @forelse ($permintaan as $item)
                <tr>
                    <td>{{ $item->requesterPiket->hari }} Â· {{ $item->requesterPiket->tugas }}</td>
                    <td>{{ $item->targetPiket->user?->name ?? $item->targetPiket->nama }} Â· {{ $item->targetPiket->hari }} Â· {{ $item->targetPiket->tugas }}</td>
                    <td>{{ $item->note ?: 'â€”' }}</td>
                    <td><span class="pill pill-{{ $item->status }}">{{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$item->status] ?? $item->status }}</span></td>
                    <td>{{ $item->review_note ?: 'â€”' }}</td>
                    <td>
                        @if ($item->status === 'pending')
                            <form method="POST" action="{{ route('petugas.swaps.cancel', $item) }}" onsubmit="return confirm('Batalkan pengajuan tukar jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-small" type="submit">Batalkan</button>
                            </form>
                        @else
                            <span class="subtle">â€”</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td class="empty" colspan="6">Belum ada permintaan tukar jadwal.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>
    <script>
        const swapSearch = document.getElementById('swap-search');
        const swapDayButtons = document.querySelectorAll('[data-swap-day]');
        const swapGroups = document.querySelectorAll('.swap-day-group');
        const swapEmpty = document.getElementById('swap-empty');
        let activeDay = 'all';

        function filterSwapOptions() {
            if (!swapGroups.length) return;
            const query = (swapSearch?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            swapGroups.forEach((group) => {
                const dayMatches = activeDay === 'all' || group.dataset.groupDay === activeDay;
                let groupVisible = 0;

                group.querySelectorAll('.swap-option').forEach((option) => {
                    const textMatches = !query || option.dataset.search.includes(query);
                    const show = dayMatches && textMatches;
                    option.hidden = !show;
                    if (show) {
                        groupVisible++;
                        visibleCount++;
                    }
                });

                group.hidden = groupVisible === 0;
            });

            if (swapEmpty) swapEmpty.hidden = visibleCount > 0;
        }

        swapDayButtons.forEach((button) => {
            button.addEventListener('click', () => {
                activeDay = button.dataset.swapDay;
                swapDayButtons.forEach((btn) => btn.classList.toggle('is-active', btn === button));
                filterSwapOptions();
            });
        });

        swapSearch?.addEventListener('input', filterSwapOptions);
    </script>
@endsection

