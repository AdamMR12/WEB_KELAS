@php
    $hour = (int) now()->format('H');
    $greeting = match (true) {
        $hour < 11 => 'Selamat Pagi',
        $hour < 15 => 'Selamat Siang',
        $hour < 18 => 'Selamat Sore',
        default    => 'Selamat Malam',
    };

    $piketUrl = match ($user->role) {
        'admin'   => route('admin.dashboard'),
        'petugas' => route('petugas.dashboard'),
        default   => '#panel-piket',
    };

    $featureGroups = [
        [
            'heading' => 'Akademik dan Organisasi',
            'items'   => [
                [
                    'title' => 'Profil Kelas',
                    'desc'  => 'Identitas kelas, prodi, dan wali dosen',
                    'badge' => $primaryKelas?->Nama_Kelas ?? 'SI 2A',
                    'url'   => route('kelas.index'),
                ],
                [
                    'title' => 'Data Mahasiswa',
                    'desc'  => 'Direktori siswa, foto, CV, dan domisili',
                    'badge' => $totalMahasiswa . ' siswa',
                    'url'   => route('mahasiswa.index'),
                ],
                [
                    'title' => 'Struktur Kelas',
                    'desc'  => 'Bagan organisasi dan pengurus inti',
                    'badge' => $totalPengurus . ' pengurus',
                    'url'   => route('struktur-kelas.index'),
                ],
                [
                    'title' => 'Laporan Kelas',
                    'desc'  => 'Unduh arsip PDF dan Excel resmi',
                    'badge' => 'PDF / Excel',
                    'url'   => route('laporan-kelas.index'),
                ],
            ],
        ],
        [
            'heading' => 'Operasional dan Keuangan',
            'items'   => [
                [
                    'title' => 'Jadwal Kuliah',
                    'desc'  => 'Mata kuliah mingguan dan kuliah pengganti',
                    'badge' => $todaySchedules->count() . ' hari ini',
                    'url'   => route('jadwal.index'),
                ],
                [
                    'title' => 'Agenda Kelas',
                    'desc'  => 'Kegiatan non-akademik mendatang',
                    'badge' => $upcomingAgendas->count() . ' terdekat',
                    'url'   => route('agenda.index'),
                ],
                [
                    'title' => 'Kas Kelas',
                    'desc'  => 'Saldo kas, iuran anggota, dan pengeluaran',
                    'badge' => 'Rp ' . number_format($kasSaldo, 0, ',', '.'),
                    'url'   => route('kas.dashboard'),
                ],
                [
                    'title' => 'Piket dan Sarpras',
                    'desc'  => 'Petugas piket dan peminjaman alat',
                    'badge' => $todayPikets->count() . ' petugas',
                    'url'   => $piketUrl,
                ],
            ],
        ],
        [
            'heading' => 'Arsip dan Interaksi',
            'items'   => [
                [
                    'title' => 'Memori Wall',
                    'desc'  => 'Galeri album foto dan video kelas',
                    'badge' => $totalAlbums . ' album',
                    'url'   => route('album.index'),
                ],
                [
                    'title' => 'Papan Pesan',
                    'desc'  => 'Catatan terbuka atau anonim antaranggota',
                    'badge' => $totalPesan . ' pesan',
                    'url'   => route('pesan.index'),
                ],
            ],
        ],
    ];
@endphp

<div class="space-y-6">

    {{-- 1. EDITORIAL MASTHEAD --}}
    <section class="border-b border-[#DCD7CE] pb-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
            <div class="lg:col-span-8 flex flex-col justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs font-semibold text-[#0F4C81]">
                        <span>{{ $isAdmin ? 'Administrator Portal' : 'Portal Mahasiswa' }}</span>
                        @if($primaryKelas)
                            <span aria-hidden="true">&bull;</span>
                            <span>{{ $primaryKelas->Nama_Kelas }} ({{ $primaryKelas->Angkatan }})</span>
                        @endif
                        <span aria-hidden="true">&bull;</span>
                        <span class="text-[#52525B]">{{ $today->translatedFormat('l, d F Y') }}</span>
                    </div>

                    <h1 class="font-serif text-3xl sm:text-4xl font-bold tracking-tight text-[#18181B]">
                        {{ $greeting }}, {{ $user->name }}
                    </h1>

                    <p class="text-sm text-[#3F3F46] leading-relaxed max-w-2xl">
                        Pusat administrasi profil kelas, direktori mahasiswa, struktur organisasi, jadwal kuliah, keuangan kas, dan arsip laporan dalam satu beranda terpadu.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('profile.edit') }}"
                       class="min-h-[44px] inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-[#1E3A5F] hover:bg-[#162D4A] text-white font-semibold text-xs transition-colors">
                        <i class="fa-solid fa-user-gear" aria-hidden="true"></i>
                        <span>{{ $user->mahasiswa ? 'Kelola Profil (' . $user->mahasiswa->NIM . ')' : 'Lengkapi Profil Mahasiswa' }}</span>
                    </a>
                    @if($isAdmin && $pendingLaporan > 0)
                        <a href="{{ route('laporan.index') }}"
                           class="min-h-[44px] inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-[#FFF7ED] text-[#9A3412] border border-[#FED7AA] hover:bg-[#FFEDD5] font-semibold text-xs transition-colors">
                            <i class="fa-solid fa-flag" aria-hidden="true"></i>
                            <span>{{ $pendingLaporan }} Laporan Menunggu Tinjauan</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Dossier Identitas Kelas --}}
            <aside class="lg:col-span-4 rounded-lg bg-[#1E3A5F] text-white p-5 flex flex-col justify-between gap-4 border border-[#162D4A]">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-white/15">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#E2E8F0]">Identitas Kelas</span>
                    <a href="{{ route('kelas.index') }}" class="text-xs font-semibold text-white underline underline-offset-4 hover:text-[#E2E8F0]">Buka Profil</a>
                </div>
                <div>
                    <p class="font-serif text-xl font-bold text-white leading-snug">
                        {{ $primaryKelas?->Nama_Kelas ?? 'Sistem Informasi 2A' }}
                    </p>
                    <p class="text-xs text-[#E2E8F0] mt-0.5">
                        {{ $primaryKelas?->Program_Studi ?? 'D-III Sistem Informasi' }}
                    </p>
                </div>
                <div class="pt-3 border-t border-white/15 flex items-center justify-between gap-3 text-xs">
                    <span class="text-[#E2E8F0]">Wali Dosen</span>
                    <span class="font-semibold text-white text-right truncate max-w-[180px]">
                        {{ $primaryKelas?->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}
                    </span>
                </div>
            </aside>
        </div>
    </section>

    {{-- 2. LEDGER ANGKA UTAMA (STRIP HORIZONTAL TERBAGI) --}}
    <section aria-label="Ringkasan statistik kelas" class="bg-white border border-[#DCD7CE] rounded-lg grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[#E6E2D9]">
        <a href="{{ route('mahasiswa.index') }}" class="surface-card p-4 sm:p-5 hover:bg-[#FAF8F4] block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block">Mahasiswa Aktif</span>
            <p class="font-serif text-2xl sm:text-3xl font-bold text-[#18181B] mt-1 tabular-nums">{{ number_format($totalMahasiswa) }}</p>
            <span class="text-xs text-[#52525B] block mt-1">{{ $totalKelas }} kelas terdaftar</span>
        </a>

        <a href="{{ route('struktur-kelas.index') }}" class="surface-card p-4 sm:p-5 hover:bg-[#FAF8F4] block border-l border-[#E6E2D9] lg:border-l-0">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block">Pengurus Inti</span>
            <p class="font-serif text-2xl sm:text-3xl font-bold text-[#9A3412] mt-1 tabular-nums">{{ number_format($totalPengurus) }}</p>
            <span class="text-xs text-[#52525B] block mt-1">Dari {{ $totalJabatan }} posisi jabatan</span>
        </a>

        <a href="{{ route('kas.dashboard') }}" class="surface-card p-4 sm:p-5 hover:bg-[#FAF8F4] block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block">Saldo Kas Kelas</span>
            <p class="font-serif text-xl sm:text-3xl font-bold text-[#0F4C81] mt-1 tabular-nums">Rp {{ number_format($kasSaldo, 0, ',', '.') }}</p>
            <span class="text-xs text-[#52525B] block mt-1">Masuk {{ number_format($kasMasuk / 1000, 0) }}rb, keluar {{ number_format($kasKeluar / 1000, 0) }}rb</span>
        </a>

        @if($isAdmin)
            <div class="p-4 sm:p-5 border-l border-[#E6E2D9] lg:border-l-0">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block">Akun Pengguna</span>
                <p class="font-serif text-2xl sm:text-3xl font-bold text-[#18181B] mt-1 tabular-nums">{{ number_format($userStats['total']) }}</p>
                <div class="flex flex-wrap items-center gap-2 mt-1 text-xs">
                    <span class="font-semibold text-[#1E3A5F]">{{ $userStats['active'] }} aktif</span>
                    @if($userStats['unverified'] > 0)
                        <span class="font-semibold text-[#9A3412]">&bull; {{ $userStats['unverified'] }} belum verifikasi</span>
                    @endif
                </div>
            </div>
        @else
            <a href="{{ route('jadwal.index') }}" class="surface-card p-4 sm:p-5 hover:bg-[#FAF8F4] block border-l border-[#E6E2D9] lg:border-l-0">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block">Jadwal &amp; Agenda</span>
                <p class="font-serif text-2xl sm:text-3xl font-bold text-[#18181B] mt-1 tabular-nums">{{ $todaySchedules->count() + $upcomingAgendas->count() }}</p>
                <span class="text-xs text-[#52525B] block mt-1">{{ $todaySchedules->count() }} kuliah, {{ $upcomingAgendas->count() }} agenda</span>
            </a>
        @endif
    </section>

    {{-- 3. DIREKTORI LAYANAN (INDEKS 3 KOLOM EDITORIAL) --}}
    <section aria-labelledby="feature-hub-heading" class="bg-white border border-[#DCD7CE] rounded-lg p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 pb-4 border-b border-[#E6E2D9]">
            <h2 id="feature-hub-heading" class="font-serif text-xl font-bold text-[#18181B]">Direktori Layanan Kelas</h2>
            <p class="text-xs text-[#52525B]">Seluruh modul terhubung di bawah ini siap diakses langsung sesuai kebutuhan.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pt-5">
            @foreach($featureGroups as $group)
                <div class="{{ !$loop->first ? 'lg:border-l lg:border-[#E6E2D9] lg:pl-6' : '' }}">
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] pb-2 border-b border-[#E6E2D9]">
                        {{ $group['heading'] }}
                    </h3>
                    <ul class="divide-y divide-[#EFECE6]">
                        @foreach($featureGroups[$loop->index]['items'] as $feat)
                            <li>
                                <a href="{{ $feat['url'] }}" class="group py-3 flex items-start justify-between gap-3 hover:bg-[#FAF8F4] -mx-2 px-2 rounded-md transition-colors">
                                    <div class="min-w-0">
                                        <span class="text-sm font-bold text-[#18181B] group-hover:text-[#0F4C81] group-hover:underline underline-offset-4 block leading-snug">
                                            {{ $feat['title'] }}
                                        </span>
                                        <span class="text-xs text-[#52525B] block leading-relaxed mt-0.5">{{ $feat['desc'] }}</span>
                                    </div>
                                    <span class="text-xs font-mono font-semibold text-[#0F4C81] shrink-0 tabular-nums pt-0.5">
                                        {{ $feat['badge'] }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 4. RINGKASAN LIVE MODUL (3 KOLOM) --}}
    <section aria-label="Ringkasan aktivitas kelas" class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Kolom 1: Jadwal Kuliah Hari Ini & Agenda Terdekat --}}
        <div class="bg-white rounded-lg border border-[#DCD7CE] p-5 space-y-4">
            <div class="flex items-baseline justify-between pb-3 border-b border-[#E6E2D9]">
                <div>
                    <h3 class="font-serif text-lg font-bold text-[#18181B]">Kuliah dan Agenda</h3>
                    <p class="text-xs text-[#52525B]">{{ $todayDayName }}, {{ $today->translatedFormat('d M Y') }}</p>
                </div>
                <a href="{{ route('jadwal.index') }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">Lihat Jadwal</a>
            </div>

            <div class="space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block">Kuliah Hari Ini</span>
                @forelse($todaySchedules->take(3) as $mk)
                    <div class="p-2.5 rounded-md bg-[#FAF8F4] border border-[#E6E2D9] flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <p class="font-bold text-[#18181B] truncate">{{ $mk->nama_matakuliah }}</p>
                            <p class="text-[#52525B] truncate">{{ $mk->jam_mulai }} - {{ $mk->jam_selesai }} WIB &bull; {{ $mk->ruang }}</p>
                        </div>
                        <span class="font-mono text-[11px] font-bold text-[#1E3A5F] shrink-0">
                            {{ $mk->sks }} SKS
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-[#52525B] py-1.5">Tidak ada jadwal kuliah hari ini ({{ $totalJadwalMk }} total mata kuliah).</p>
                @endforelse
            </div>

            <div class="space-y-2 pt-3 border-t border-[#E6E2D9]">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B]">Agenda Terdekat</span>
                    <a href="{{ route('agenda.index') }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">Semua ({{ $totalAgendas }})</a>
                </div>
                @forelse($upcomingAgendas->take(2) as $ag)
                    <div class="p-2.5 rounded-md bg-[#FFF7ED] border border-[#FED7AA] flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <p class="font-bold text-[#18181B] truncate">{{ $ag->judul }}</p>
                            <p class="text-[#9A3412] truncate">{{ $ag->tanggal_display }} &bull; {{ $ag->waktu }}</p>
                        </div>
                        <span class="text-[10px] font-bold text-[#9A3412] uppercase shrink-0">
                            {{ $ag->kategori }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-[#52525B] py-1">Belum ada agenda mendatang yang terjadwal.</p>
                @endforelse
            </div>
        </div>

        {{-- Kolom 2: Pengurus Inti & Piket Hari Ini --}}
        <div id="panel-piket" class="bg-white rounded-lg border border-[#DCD7CE] p-5 space-y-4">
            <div class="flex items-baseline justify-between pb-3 border-b border-[#E6E2D9]">
                <div>
                    <h3 class="font-serif text-lg font-bold text-[#18181B]">Pengurus dan Piket</h3>
                    <p class="text-xs text-[#52525B]">Struktur aktif dan piket {{ $todayDayName }}</p>
                </div>
                <a href="{{ route('struktur-kelas.index') }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">Buka Bagan</a>
            </div>

            <div class="space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B] block">Pengurus Inti</span>
                @forelse($pengurusInti as $p)
                    @php $namaPengurus = $p->mahasiswa?->Nama_Mahasiswa ?? $p->NIM; @endphp
                    <a href="{{ route('mahasiswa.show', $p->NIM) }}"
                       class="surface-card p-2 rounded-md bg-[#FAF8F4] hover:bg-[#EDEAE2]/60 border border-[#E6E2D9] flex items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-2.5 min-w-0">
                            @if($p->mahasiswa?->foto_url)
                                <img src="{{ $p->mahasiswa->foto_url }}" alt="{{ $namaPengurus }}" width="28" height="28"
                                     class="w-7 h-7 rounded-md object-cover border border-[#DCD7CE] shrink-0">
                            @else
                                <div class="w-7 h-7 rounded-md bg-[#1E3A5F] text-white flex items-center justify-center font-bold text-[11px] shrink-0">
                                    {{ strtoupper(substr($namaPengurus, 0, 1)) }}
                                </div>
                            @endif
                            <span class="font-bold text-[#18181B] truncate">{{ $namaPengurus }}</span>
                        </div>
                        <span class="text-xs font-semibold text-[#0F4C81] shrink-0">{{ $p->jabatan?->Nama_Jabatan ?? 'Pengurus' }}</span>
                    </a>
                @empty
                    <p class="text-xs text-[#52525B] py-1">Pengurus inti belum ditetapkan. Atur melalui menu Struktur Kelas.</p>
                @endforelse
            </div>

            <div class="space-y-2 pt-3 border-t border-[#E6E2D9]">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B]">Piket Hari Ini ({{ $todayDayName }})</span>
                    @if(in_array($user->role, ['admin', 'petugas'], true))
                        <a href="{{ $piketUrl }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">Kelola Piket</a>
                    @else
                        <span class="text-xs font-semibold text-[#52525B]">{{ $totalPiket }} Jadwal</span>
                    @endif
                </div>
                @forelse($todayPikets->take(3) as $pkt)
                    <div class="p-2.5 rounded-md bg-[#FAF8F4] border border-[#E6E2D9] flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <p class="font-bold text-[#18181B] truncate">{{ $pkt->nama }}</p>
                            <p class="text-[#52525B] truncate">{{ $pkt->tugas }}</p>
                        </div>
                        @if($pkt->nomor_absen)
                            <span class="text-[11px] font-bold text-[#1E3A5F] shrink-0 font-mono">
                                #{{ $pkt->nomor_absen }}
                            </span>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-[#52525B] py-1">Tidak ada petugas piket untuk hari {{ $todayDayName }}.</p>
                @endforelse
            </div>
        </div>

        {{-- Kolom 3: Memori Wall, Papan Pesan & Kas Kelas --}}
        <div class="bg-white rounded-lg border border-[#DCD7CE] p-5 space-y-4">
            <div class="flex items-baseline justify-between pb-3 border-b border-[#E6E2D9]">
                <div>
                    <h3 class="font-serif text-lg font-bold text-[#18181B]">Memori dan Kas Kelas</h3>
                    <p class="text-xs text-[#52525B]">Galeri, papan pesan, dan keuangan</p>
                </div>
                <a href="{{ route('kas.dashboard') }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">Buka Kas</a>
            </div>

            {{-- Ringkasan Kas --}}
            <div class="p-3.5 rounded-md bg-[#FAF8F4] border border-[#DCD7CE] space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-semibold text-[#3F3F46]">Saldo Kas Saat Ini</span>
                    <span class="font-bold text-[#0F4C81] font-mono tabular-nums">Rp {{ number_format($kasSaldo, 0, ',', '.') }}</span>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-2 border-t border-[#E6E2D9] text-xs">
                    <div>
                        <span class="text-[#52525B] block">Pemasukan</span>
                        <span class="font-bold text-[#18181B] font-mono tabular-nums">Rp {{ number_format($kasMasuk, 0, ',', '.') }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[#52525B] block">Pengeluaran</span>
                        <span class="font-bold text-[#9A3412] font-mono tabular-nums">Rp {{ number_format($kasKeluar, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Album Terbaru --}}
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B]">Memori Wall ({{ $totalAlbums }} Album)</span>
                    <a href="{{ route('album.index') }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">Lihat Galeri</a>
                </div>
                @forelse($latestAlbums as $alb)
                    <a href="{{ route('album.show', $alb->id_album) }}"
                       class="surface-card p-2.5 rounded-md bg-[#FAF8F4] hover:bg-[#EDEAE2]/60 border border-[#E6E2D9] flex items-center justify-between gap-2 text-xs">
                        <span class="font-bold text-[#18181B] truncate">{{ $alb->nama_album }}</span>
                        <span class="font-mono text-[11px] font-semibold text-[#0F4C81] shrink-0">
                            {{ $alb->media_count }} media
                        </span>
                    </a>
                @empty
                    <p class="text-xs text-[#52525B] py-1">Belum ada album foto kenangan yang dibuat.</p>
                @endforelse
            </div>

            {{-- Papan Pesan Terbaru --}}
            <div class="space-y-1.5 pt-3 border-t border-[#E6E2D9]">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52525B]">Papan Pesan ({{ $totalPesan }})</span>
                    <a href="{{ route('pesan.index') }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">Tulis Pesan</a>
                </div>
                @forelse($latestPesan as $psn)
                    <div class="p-2.5 rounded-md bg-[#FAF8F4] border border-[#E6E2D9] text-xs">
                        <p class="text-[#18181B] line-clamp-1 font-medium">"{{ $psn->isi_pesan }}"</p>
                        <span class="text-[11px] text-[#52525B]">
                            Dari: {{ $psn->anonim ? 'Anonim' : ($psn->pengirim?->name ?? 'Anggota') }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-[#52525B] py-1">Belum ada pesan di papan pesan kelas.</p>
                @endforelse
            </div>
        </div>

    </section>

</div>
