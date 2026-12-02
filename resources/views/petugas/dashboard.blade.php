@extends('layouts.piket')

@section('title', 'Jadwal Petugas')

@section('content')
    <header class="hero">
        <div>
            <div class="eyebrow">Area petugas piket</div>
            <h1>Jadwal saya</h1>
            <p>Kelola giliran, unggah foto bukti pengambilan perlengkapan, dan pantau jadwal kelas.</p>
        </div>
        @if ($daftarPetugas->isNotEmpty())
            <form method="GET" action="{{ route('petugas.dashboard') }}" style="display:flex;gap:8px;align-items:center">
                <label for="petugas_id" class="subtle" style="white-space:nowrap">Tampilkan sebagai:</label>
                <select id="petugas_id" name="petugas_id" onchange="this.form.submit()" style="min-height:38px;border:1px solid var(--border);border-radius:8px;padding:0 10px;background:var(--surface);color:var(--fg)">
                    @foreach ($daftarPetugas as $opsi)
                        <option value="{{ $opsi->id }}" @selected($currentPetugas?->id === $opsi->id)>{{ $opsi->name }}</option>
                    @endforeach
                </select>
            </form>
        @endif
    </header>

    <div class="columns">
        @if ($piket)
            <section class="panel">
                @php($pengambilan = $piket->latestPengambilan)
                @php($statusPengambilan = $pengambilan?->status_pengambilan ?? 'belum_diambil')
                @php($jadwalAktif = $effectivePiket ?? $piket)
                <div class="panel-head">
                    <h2>Giliran piket</h2>
                    <div style="display:flex;gap:8px;align-items:center">
                        <span class="pill">{{ $jadwalAktif->hari }}</span>
                        @if ($activeSwap)
                            <span class="pill pill-pending">Tukar Sementara</span>
                        @endif
                        @if ($jadwalAktif->tugas === 'Menghapus papan tulis')
                            <span class="pill {{ ($jadwalHapus?->status_hapus ?? 'belum') === 'sudah' ? 'pill-approved' : 'pill-pending' }}">
                                {{ ($jadwalHapus?->status_hapus ?? 'belum') === 'sudah' ? 'Papan Tulis Sudah Dihapus' : 'Belum Dihapus' }}
                            </span>
                        @else
                            <span class="pill {{ $statusPengambilan === 'sudah_kembali' ? 'pill-approved' : ($statusPengambilan === 'sedang_dipegang' ? 'pill-pending' : '') }}">
                                {{ ['belum_diambil' => 'Belum Diambil', 'sedang_dipegang' => 'Sedang Dipegang', 'sudah_kembali' => 'Sudah Kembali'][$statusPengambilan] ?? $statusPengambilan }}
                            </span>
                        @endif
                    </div>
                </div>
                <div class="panel-body">
                    @if ($activeSwap)
                        <div class="info" style="margin-bottom:14px">
                            <strong>Tukar jadwal sementara (minggu ini: {{ $activeSwap->berlaku_mulai->format('d/m') }}â€“{{ $activeSwap->berlaku_sampai->format('d/m') }}):</strong>
                            Minggu ini kamu bertugas menggantikan <strong>{{ $jadwalAktif->nama }}</strong> ({{ $jadwalAktif->hari }} Â· {{ $jadwalAktif->tugas }}). Minggu depan jadwalmu otomatis kembali ke hari <strong>{{ $piket->hari }}</strong>.
                        </div>
                    @endif
                    <div class="grid" style="margin-bottom:14px">
                        <div class="stat"><span>Petugas</span><strong style="font-size:18px">{{ $piket->nama }}</strong></div>
                        <div class="stat"><span>Tugas</span><strong style="font-size:16px">{{ $jadwalAktif->tugas }}</strong></div>
                        <div class="stat"><span>Waktu</span><strong style="font-size:17px">{{ $jadwalAktif->waktu_pengambilan ? substr($jadwalAktif->waktu_pengambilan, 0, 5) : 'â€”' }} â€“ {{ $jadwalAktif->waktu_pengembalian ? substr($jadwalAktif->waktu_pengembalian, 0, 5) : 'â€”' }}</strong></div>
                    </div>

                    @if ($jadwalAktif->tugas === 'Menghapus papan tulis')
                        @if (($jadwalHapus?->status_hapus ?? 'belum') !== 'sudah')
                            <form method="POST" action="{{ route('petugas.papan-tulis.selesai') }}">
                                @csrf
                                <button class="btn btn-primary" type="submit">Tandai Papan Tulis Sudah Dihapus</button>
                            </form>
                        @endif
                    @elseif ($statusPengambilan === 'sedang_dipegang')
                        <div class="actions" style="margin-top:0">
                            <form method="POST" action="{{ route('petugas.pengambilan.kembalikan') }}">
                                @csrf
                                <button class="btn btn-secondary" type="submit">Kembalikan Perlengkapan</button>
                            </form>
                            @if ($pengambilan?->foto_pengambilan)
                                <a class="photo-thumb" href="{{ asset('storage/'.$pengambilan->foto_pengambilan) }}" target="_blank" rel="noopener">
                                    <img src="{{ asset('storage/'.$pengambilan->foto_pengambilan) }}" alt="Bukti ambil">Lihat foto bukti
                                </a>
                            @endif
                        </div>
                    @else
                        <form method="POST" action="{{ route('petugas.pengambilan.ambil') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="upload-box">
                                <label for="foto_pengambilan">Foto Bukti Pengambilan Perlengkapan <span class="required-mark">* Wajib</span></label>
                                <input id="foto_pengambilan" name="foto_pengambilan" type="file" accept="image/*" capture="environment" required>
                                <span class="subtle">Wajib ambil atau unggah foto perlengkapan (proyektor, kabel HDMI, atau terminal) saat pengambilan beserta kode/label barang agar tidak tertukar atau hilang dengan kelas lain (format JPG/PNG/WebP, maks. 5 MB).</span>
                            </div>
                            <button class="btn btn-primary" type="submit">Ambil Perlengkapan</button>
                        </form>
                    @endif

                    @if ($pengambilan)
                        <p class="subtle" style="margin:10px 0 0">
                            @if ($pengambilan->waktu_ambil) Ambil: {{ $pengambilan->waktu_ambil->format('d/m H:i') }} @endif
                            @if ($pengambilan->waktu_kembali) Â· Kembali: {{ $pengambilan->waktu_kembali->format('d/m H:i') }} @endif
                        </p>
                    @endif
                    <div class="info" style="margin:14px 0 0"><strong>Kartu lab:</strong> tidak diambil oleh petugas piket. Kartu lab diambil oleh dosen.</div>
                </div>
            </section>
        @else
            <section class="panel"><div class="panel-body"><h2>Jadwal belum ditautkan</h2><p class="subtle">Hubungi ketua kelas untuk menghubungkan akunmu dengan jadwal piket.</p></div></section>
        @endif

        <div class="stack">
            @if ($piket)
                <section class="reminder" style="margin-bottom:0;flex-direction:column;align-items:flex-start" aria-labelledby="reminder-title">
                    <div>
                        <h2 id="reminder-title">Pengingat piket</h2>
                        <p id="reminder-status">{{ $piket->hari }} Â· ambil {{ $piket->waktu_pengambilan ? substr($piket->waktu_pengambilan, 0, 5) : 'belum diatur' }}, kembali {{ $piket->waktu_pengembalian ? substr($piket->waktu_pengembalian, 0, 5) : 'belum diatur' }}.</p>
                    </div>
                    <button class="btn btn-primary btn-small" id="enable-notifications" type="button">Aktifkan notifikasi</button>
                </section>
            @endif
            <section class="panel">
                <div class="panel-head"><h2>Tukar jadwal</h2><span class="pill">{{ $permintaanAktif }} menunggu</span></div>
                <div class="panel-body">
                    <p class="subtle" style="margin-top:0">Berhalangan hadir? Ajukan tukar jadwal dengan anggota lain.</p>
                    <a class="btn btn-quiet" href="{{ route('petugas.swaps.index') }}">Buka permintaan tukar</a>
                </div>
            </section>
        </div>
    </div>

    <section class="panel" style="margin-top:18px">
        <div class="panel-head"><h2>Jadwal Kelas & Status Perlengkapan</h2><span class="pill">{{ $items->count() }} perlengkapan</span></div>
        <div class="panel-body">
            <div class="item-chips">
                @foreach ($items as $item)
                    <div class="item-chip">
                        <div><strong>{{ $item->nama_item }}</strong><small>{{ $item->kode_item }}</small></div>
                        <span class="pill {{ $item->status_item === 'sedang_dipegang' ? 'pill-pending' : 'pill-approved' }}">{{ $item->status_item === 'sedang_dipegang' ? 'Dipakai' : 'Tersedia' }}</span>
                    </div>
                @endforeach
            </div>
            <div class="day-tabs" role="tablist" aria-label="Pilih hari jadwal kelas">
                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $idx => $namaHari)
                    <button class="day-tab {{ ($piket?->hari ?? 'Senin') === $namaHari ? 'is-active' : '' }}" type="button" data-class-day="{{ $namaHari }}">{{ $namaHari }}</button>
                @endforeach
            </div>
            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $namaHari)
                @php($hariList = $jadwalKelas[$namaHari] ?? collect())
                <div class="day-card" data-class-panel="{{ $namaHari }}" @if(($piket?->hari ?? 'Senin') !== $namaHari) hidden @endif>
                    <div class="day-card-head"><h3>{{ $namaHari }}</h3><span class="pill">{{ $hariList->count() }} petugas</span></div>
                    <div class="day-member-list">
                        @forelse ($hariList as $j)
                            <div class="day-member-item">
                                <div class="day-member-info">
                                    <span class="avatar">{{ $j->nomor_absen ?? strtoupper(substr($j->nama, 0, 1)) }}</span>
                                    <div><strong>{{ $j->nama }}</strong><span>{{ $j->tugas }} Â· {{ $j->waktu_pengambilan ? substr($j->waktu_pengambilan, 0, 5) : 'â€”' }}â€“{{ $j->waktu_pengembalian ? substr($j->waktu_pengembalian, 0, 5) : 'â€”' }}</span></div>
                                </div>
                            </div>
                        @empty
                            <p class="selection-empty">Belum ada jadwal untuk hari {{ $namaHari }}.</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <script>
        document.querySelectorAll('[data-class-day]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const day = btn.dataset.classDay;
                document.querySelectorAll('[data-class-day]').forEach((b) => b.classList.toggle('is-active', b === btn));
                document.querySelectorAll('[data-class-panel]').forEach((p) => { p.hidden = p.dataset.classPanel !== day; });
            });
        });

        const notificationButton = document.getElementById('enable-notifications');
        if (notificationButton) {
            notificationButton.addEventListener('click', async () => {
                const status = document.getElementById('reminder-status');
                if (!('Notification' in window)) {
                    status.textContent = 'Browser ini tidak mendukung notifikasi.';
                    return;
                }

                const permission = await Notification.requestPermission();
                if (permission !== 'granted') {
                    status.textContent = permission === 'denied' ? 'Izin notifikasi ditolak di pengaturan browser.' : 'Izin notifikasi belum diberikan.';
                    return;
                }

                notificationButton.disabled = true;
                notificationButton.textContent = 'Notifikasi aktif';
                status.textContent += ' Pengingat lokal aktif selama halaman ini terbuka.';
                const pickup = @json($piket?->waktu_pengambilan ? substr($piket->waktu_pengambilan, 0, 5) : null);
                const scheduleDay = @json($piket?->hari);
                const scheduleName = @json($piket?->nama);
                const scheduleTask = @json($piket?->tugas);
                const returnTime = @json($piket?->waktu_pengembalian ? substr($piket->waktu_pengembalian, 0, 5) : 'belum diatur');
                const weekdays = { Senin: 1, Selasa: 2, Rabu: 3, Kamis: 4, Jumat: 5 };

                function checkReminder() {
                    if (!pickup || weekdays[scheduleDay] === undefined) return;
                    const now = new Date();
                    const date = new Date(now);
                    date.setDate(now.getDate() + ((weekdays[scheduleDay] - now.getDay() + 7) % 7));
                    const [hours, minutes] = pickup.split(':').map(Number);
                    date.setHours(hours, minutes, 0, 0);
                    if (date <= now) date.setDate(date.getDate() + 7);
                    const notifyAt = new Date(date.getTime() - 30 * 60 * 1000);
                    const key = `piketku-petugas-${date.getFullYear()}-${date.getMonth()}-${date.getDate()}`;
                    if (now >= notifyAt && now < date && localStorage.getItem(key) !== 'sent') {
                        new Notification('Pengingat jadwal piket', { body: `${scheduleDay}: ${scheduleName}, ${scheduleTask}. Ambil ${pickup}, kembali ${returnTime}.`, tag: key });
                        localStorage.setItem(key, 'sent');
                    }
                }

                checkReminder();
                window.setInterval(checkReminder, 30_000);
            });
        }
    </script>
@endsection

