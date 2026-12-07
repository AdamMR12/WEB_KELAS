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
                    'tone'  => 'text-[#1D4ED8]',
                    'url'   => route('kelas.index'),
                ],
                [
                    'title' => 'Data Mahasiswa',
                    'desc'  => 'Direktori siswa, foto, CV, dan domisili',
                    'badge' => $totalMahasiswa . ' siswa',
                    'tone'  => 'text-[#0369A1]',
                    'url'   => route('mahasiswa.index'),
                ],
                [
                    'title' => 'Struktur Kelas',
                    'desc'  => 'Bagan organisasi dan pengurus inti',
                    'badge' => $totalPengurus . ' pengurus',
                    'tone'  => 'text-[#B45309]',
                    'url'   => route('struktur-kelas.index'),
                ],
                [
                    'title' => 'Laporan Kelas',
                    'desc'  => 'Ekspor PDF dan Excel data akademik',
                    'badge' => 'PDF / Excel',
                    'tone'  => 'text-[#1D4ED8]',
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
                    'tone'  => 'text-[#1D4ED8]',
                    'url'   => route('jadwal.index'),
                ],
                [
                    'title' => 'Agenda Kelas',
                    'desc'  => 'Kegiatan dan event non-akademik',
                    'badge' => $upcomingAgendas->count() . ' terdekat',
                    'tone'  => 'text-[#0369A1]',
                    'url'   => route('agenda.index'),
                ],
                [
                    'title' => 'Kas Kelas',
                    'desc'  => 'Saldo kas, iuran anggota, dan transaksi',
                    'badge' => 'Rp ' . number_format($kasSaldo, 0, ',', '.'),
                    'tone'  => 'text-[#B45309]',
                    'url'   => route('kas.dashboard'),
                ],
                [
                    'title' => 'Piket dan Sarpras',
                    'desc'  => 'Petugas piket dan peminjaman alat',
                    'badge' => $todayPikets->count() . ' petugas',
                    'tone'  => 'text-[#0369A1]',
                    'url'   => $piketUrl,
                ],
            ],
        ],
        [
            'heading' => 'Arsip dan Interaksi',
            'items'   => [
                [
                    'title' => 'Memori Wall',
                    'desc'  => 'Album foto dan video kenangan kelas',
                    'badge' => $totalAlbums . ' album',
                    'tone'  => 'text-[#1D4ED8]',
                    'url'   => route('album.index'),
                ],
                [
                    'title' => 'Papan Pesan',
                    'desc'  => 'Kirim pesan terbuka atau anonim',
                    'badge' => $totalPesan . ' pesan',
                    'tone'  => 'text-[#0369A1]',
                    'url'   => route('pesan.index'),
                ],
            ],
        ],
    ];
@endphp

<div class="space-y-6">

    {{-- 1. HERO BANNER RINGKAS --}}
    <section class="rounded-2xl bg-[#1D4ED8] text-white border border-[#1E40AF] shadow-sm">
        <div class="p-5 sm:p-7 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div class="space-y-2.5 max-w-2xl">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs font-semibold text-[#DBEAFE]">
                    <span>{{ $isAdmin ? 'Administrator' : 'Mahasiswa' }}</span>
                    @if($primaryKelas)
                        <span aria-hidden="true">&bull;</span>
                        <span>{{ $primaryKelas->Nama_Kelas }} ({{ $primaryKelas->Angkatan }})</span>
                    @endif
                    <span aria-hidden="true">&bull;</span>
                    <span>{{ $today->translatedFormat('l, d F Y') }}</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                    {{ $greeting }}, {{ $user->name }}
                </h1>
                <p class="text-xs sm:text-sm text-[#DBEAFE] leading-relaxed">
                    Semua layanan kelas terintegrasi dalam satu beranda ringkas, mulai dari akademik, kepengurusan, jadwal, memori kelas, kas, hingga piket harian.
                </p>

                <div class="pt-1 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('profile.edit') }}"
                       class="min-h-[42px] inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white text-[#1E3A8A] hover:bg-[#DBEAFE] font-bold text-xs shadow-xs transition-colors">
                        <i class="fa-solid fa-user-gear" aria-hidden="true"></i>
                        <span>{{ $user->mahasiswa ? 'Profil Saya (' . $user->mahasiswa->NIM . ')' : 'Lengkapi Profil Mahasiswa' }}</span>
                    </a>
                    @if($isAdmin && $pendingLaporan > 0)
                        <a href="{{ route('laporan.index') }}"
                           class="min-h-[42px] inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] hover:bg-[#FDE68A] font-bold text-xs transition-colors">
                            <i class="fa-solid fa-flag" aria-hidden="true"></i>
                            <span>{{ $pendingLaporan }} Laporan Menunggu Moderasi</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Identitas Kelas Ringkas --}}
            <aside class="bg-[#1E3A8A] border border-white/20 rounded-xl p-4 sm:p-5 lg:min-w-[265px] shrink-0 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#DBEAFE]">Identitas Kelas</span>
                    <a href="{{ route('kelas.index') }}" class="text-xs font-bold text-white underline underline-offset-4 hover:text-[#DBEAFE]">Lihat Detail</a>
                </div>
                <div>
                    <p class="text-base font-extrabold text-white leading-tight">
                        {{ $primaryKelas?->Nama_Kelas ?? 'Sistem Informasi 2A' }}
                    </p>
                    <p class="text-xs text-[#DBEAFE] mt-0.5">
                        {{ $primaryKelas?->Program_Studi ?? 'D-III Sistem Informasi' }}
                    </p>
                </div>
                <div class="pt-2.5 border-t border-white/15 flex items-center justify-between gap-3 text-xs">
                    <span class="text-[#DBEAFE]">Wali Dosen</span>
                    <span class="font-bold text-white text-right truncate max-w-[165px]">
                        {{ $primaryKelas?->Dosen_Wali ?? 'Agin Sugiwa, M. Ak' }}
                    </span>
                </div>
            </aside>
        </div>
    </section>

    {{-- 2. RINGKASAN STATISTIK UTAMA (LEDGER 4 KOLOM) --}}
    <section aria-label="Ringkasan statistik kelas" class="bg-white rounded-2xl border border-slate-200 grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-slate-200 overflow-hidden">
        <a href="{{ route('mahasiswa.index') }}" class="p-4 sm:p-5 hover:bg-slate-50 transition-colors block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Mahasiswa</span>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] mt-1 tabular-nums">{{ number_format($totalMahasiswa) }}</p>
            <span class="text-xs text-[#475569] block mt-1">{{ $totalKelas }} kelas terdaftar</span>
        </a>

        <a href="{{ route('struktur-kelas.index') }}" class="p-4 sm:p-5 hover:bg-slate-50 transition-colors block border-l border-slate-200 lg:border-l-0">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Pengurus Inti</span>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#B45309] mt-1 tabular-nums">{{ number_format($totalPengurus) }}</p>
            <span class="text-xs text-[#475569] block mt-1">Dari {{ $totalJabatan }} posisi jabatan</span>
        </a>

        <a href="{{ route('kas.dashboard') }}" class="p-4 sm:p-5 hover:bg-slate-50 transition-colors block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Saldo Kas Kelas</span>
            <p class="text-lg sm:text-2xl font-extrabold text-[#0369A1] mt-1.5 tabular-nums leading-tight">Rp {{ number_format($kasSaldo, 0, ',', '.') }}</p>
            <span class="text-xs text-[#475569] block mt-1">Masuk {{ number_format($kasMasuk / 1000, 0) }}rb, keluar {{ number_format($kasKeluar / 1000, 0) }}rb</span>
        </a>

        @if($isAdmin)
            <div class="p-4 sm:p-5 border-l border-slate-200 lg:border-l-0">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Akun Pengguna</span>
                <p class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] mt-1 tabular-nums">{{ number_format($userStats['total']) }}</p>
                <div class="flex flex-wrap items-center gap-1.5 mt-1 text-[11px] font-bold">
                    <span class="px-2 py-0.5 rounded-full bg-[#DBEAFE] text-[#1E3A8A]">{{ $userStats['active'] }} Aktif</span>
                    @if($userStats['unverified'] > 0)
                        <span class="px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E]">{{ $userStats['unverified'] }} Belum Verifikasi</span>
                    @endif
                </div>
            </div>
        @else
            <a href="{{ route('jadwal.index') }}" class="p-4 sm:p-5 hover:bg-slate-50 transition-colors block border-l border-slate-200 lg:border-l-0">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Jadwal &amp; Agenda</span>
                <p class="text-2xl sm:text-3xl font-extrabold text-[#1D4ED8] mt-1 tabular-nums">{{ $todaySchedules->count() + $upcomingAgendas->count() }}</p>
                <span class="text-xs text-[#475569] block mt-1">{{ $todaySchedules->count() }} kuliah, {{ $upcomingAgendas->count() }} agenda</span>
            </a>
        @endif
    </section>

    {{-- 3. SEMUA FITUR WEB KELAS (INDEKS 3 KELOMPOK) --}}
    <section aria-labelledby="feature-hub-heading" class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1 pb-4 border-b border-slate-100">
            <h2 id="feature-hub-heading" class="text-base sm:text-lg font-extrabold text-[#0F172A]">Semua Fitur Web Kelas</h2>
            <p class="text-xs text-[#475569]">Pilih layanan untuk langsung membuka halaman terkait.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pt-5">
            @foreach($featureGroups as $group)
                <div class="{{ !$loop->first ? 'lg:border-l lg:border-slate-200 lg:pl-6' : '' }}">
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-[#475569] pb-2 border-b border-slate-100">
                        {{ $group['heading'] }}
                    </h3>
                    <ul class="divide-y divide-slate-100">
                        @foreach($group['items'] as $feat)
                            <li>
                                <a href="{{ $feat['url'] }}"
                                   class="group py-3 flex items-start justify-between gap-3 hover:bg-slate-50 -mx-2 px-2 rounded-xl transition-colors">
                                    <div class="min-w-0">
                                        <span class="text-sm font-bold text-[#0F172A] group-hover:text-[#1D4ED8] group-hover:underline underline-offset-4 block leading-snug">
                                            {{ $feat['title'] }}
                                        </span>
                                        <span class="text-xs text-[#475569] block leading-relaxed mt-0.5">{{ $feat['desc'] }}</span>
                                    </div>
                                    <span class="text-xs font-bold {{ $feat['tone'] }} shrink-0 tabular-nums pt-0.5">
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
        <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
            <div class="flex items-baseline justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-extrabold text-[#0F172A]">Kuliah dan Agenda</h3>
                    <p class="text-xs text-[#475569]">{{ $todayDayName }}, {{ $today->translatedFormat('d M Y') }}</p>
                </div>
                <a href="{{ route('jadwal.index') }}" class="text-xs font-bold text-[#0369A1] hover:text-[#1D4ED8] hover:underline">Lihat Jadwal</a>
            </div>

            <div class="space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Kuliah Hari Ini</span>
                @forelse($todaySchedules->take(3) as $mk)
                    <div class="p-2.5 rounded-xl bg-[#F8FAFC] border border-slate-200/80 flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <p class="font-bold text-[#0F172A] truncate">{{ $mk->nama_matakuliah }}</p>
                            <p class="text-[#475569] truncate">{{ $mk->jam_mulai }} - {{ $mk->jam_selesai }} WIB &bull; {{ $mk->ruang }}</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#DBEAFE] text-[#1E3A8A] shrink-0">
                            {{ $mk->sks }} SKS
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-[#475569] py-1">Tidak ada jadwal kuliah hari ini ({{ $totalJadwalMk }} total mata kuliah).</p>
                @endforelse
            </div>

            <div class="space-y-2 pt-3 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">Agenda Terdekat</span>
                    <a href="{{ route('agenda.index') }}" class="text-xs font-bold text-[#0369A1] hover:underline">Semua ({{ $totalAgendas }})</a>
                </div>
                @forelse($upcomingAgendas->take(2) as $ag)
                    <div class="p-2.5 rounded-xl bg-[#FEF3C7]/70 border border-[#FDE68A] flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <p class="font-bold text-[#0F172A] truncate">{{ $ag->judul }}</p>
                            <p class="text-[#92400E] truncate">{{ $ag->tanggal_display }} &bull; {{ $ag->waktu }}</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white text-[#92400E] uppercase shrink-0">
                            {{ $ag->kategori }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-[#475569] py-1">Belum ada agenda mendatang.</p>
                @endforelse
            </div>
        </div>

        {{-- Kolom 2: Pengurus Inti & Piket Hari Ini --}}
        <div id="panel-piket" class="bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
            <div class="flex items-baseline justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-extrabold text-[#0F172A]">Pengurus dan Piket</h3>
                    <p class="text-xs text-[#475569]">Struktur aktif dan piket {{ $todayDayName }}</p>
                </div>
                <a href="{{ route('struktur-kelas.index') }}" class="text-xs font-bold text-[#0369A1] hover:text-[#1D4ED8] hover:underline">Buka Bagan</a>
            </div>

            <div class="space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Pengurus Inti</span>
                @forelse($pengurusInti as $p)
                    @php $namaPengurus = $p->mahasiswa?->Nama_Mahasiswa ?? $p->NIM; @endphp
                    <a href="{{ route('mahasiswa.show', $p->NIM) }}"
                       class="p-2 rounded-xl bg-[#F8FAFC] hover:bg-[#DBEAFE]/30 border border-slate-200/80 hover:border-[#BFDBFE] flex items-center justify-between gap-2 text-xs transition-colors">
                        <div class="flex items-center gap-2.5 min-w-0">
                            @if($p->mahasiswa?->foto_url)
                                <img src="{{ $p->mahasiswa->foto_url }}" alt="{{ $namaPengurus }}" width="28" height="28"
                                     class="w-7 h-7 rounded-lg object-cover border border-[#BFDBFE] shrink-0">
                            @else
                                <div class="w-7 h-7 rounded-lg bg-[#DBEAFE] text-[#1E3A8A] flex items-center justify-center font-bold text-[11px] shrink-0 border border-[#BFDBFE]">
                                    {{ strtoupper(substr($namaPengurus, 0, 1)) }}
                                </div>
                            @endif
                            <span class="font-bold text-[#0F172A] truncate">{{ $namaPengurus }}</span>
                        </div>
                        <span class="text-xs font-bold text-[#0369A1] shrink-0">{{ $p->jabatan?->Nama_Jabatan ?? 'Pengurus' }}</span>
                    </a>
                @empty
                    <p class="text-xs text-[#475569] py-1">Pengurus inti belum ditetapkan.</p>
                @endforelse
            </div>

            <div class="space-y-2 pt-3 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">Piket Hari Ini ({{ $todayDayName }})</span>
                    @if(in_array($user->role, ['admin', 'petugas'], true))
                        <a href="{{ $piketUrl }}" class="text-xs font-bold text-[#0369A1] hover:underline">Kelola Piket</a>
                    @else
                        <span class="text-xs font-semibold text-[#475569]">{{ $totalPiket }} Jadwal</span>
                    @endif
                </div>
                @forelse($todayPikets->take(3) as $pkt)
                    <div class="p-2.5 rounded-xl bg-[#DBEAFE]/40 border border-[#BFDBFE] flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <p class="font-bold text-[#0F172A] truncate">{{ $pkt->nama }}</p>
                            <p class="text-[#1E3A8A] truncate">{{ $pkt->tugas }}</p>
                        </div>
                        @if($pkt->nomor_absen)
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#1E3A8A] shrink-0 font-mono">
                                #{{ $pkt->nomor_absen }}
                            </span>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-[#475569] py-1">Tidak ada petugas piket untuk hari {{ $todayDayName }}.</p>
                @endforelse
            </div>
        </div>

        {{-- Kolom 3: Memori Wall, Papan Pesan & Kas Kelas --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
            <div class="flex items-baseline justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-extrabold text-[#0F172A]">Memori dan Kas Kelas</h3>
                    <p class="text-xs text-[#475569]">Ringkasan galeri, pesan, dan keuangan</p>
                </div>
                <a href="{{ route('kas.dashboard') }}" class="text-xs font-bold text-[#0369A1] hover:text-[#1D4ED8] hover:underline">Buka Kas</a>
            </div>

            {{-- Ringkasan Kas --}}
            <div class="p-3.5 rounded-xl bg-[#DBEAFE]/50 border border-[#BFDBFE] space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-[#1E3A8A]">Saldo Kas Saat Ini</span>
                    <span class="font-extrabold text-[#1D4ED8] tabular-nums">Rp {{ number_format($kasSaldo, 0, ',', '.') }}</span>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-1.5 border-t border-[#BFDBFE]/80 text-xs">
                    <div>
                        <span class="text-[#475569] block">Pemasukan</span>
                        <span class="font-bold text-[#0F172A] tabular-nums">Rp {{ number_format($kasMasuk, 0, ',', '.') }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[#475569] block">Pengeluaran</span>
                        <span class="font-bold text-[#92400E] tabular-nums">Rp {{ number_format($kasKeluar, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Album Terbaru --}}
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">Memori Wall ({{ $totalAlbums }} Album)</span>
                    <a href="{{ route('album.index') }}" class="text-xs font-bold text-[#0369A1] hover:underline">Lihat Galeri</a>
                </div>
                @forelse($latestAlbums as $alb)
                    <a href="{{ route('album.show', $alb->id_album) }}"
                       class="p-2.5 rounded-xl bg-[#F8FAFC] hover:bg-[#DBEAFE]/40 border border-slate-200/80 hover:border-[#BFDBFE] flex items-center justify-between gap-2 text-xs transition-colors">
                        <span class="font-bold text-[#0F172A] truncate">{{ $alb->nama_album }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#DBEAFE] text-[#1E3A8A] shrink-0">
                            {{ $alb->media_count }} Media
                        </span>
                    </a>
                @empty
                    <p class="text-xs text-[#475569] py-1">Belum ada album foto kenangan.</p>
                @endforelse
            </div>

            {{-- Papan Pesan Terbaru --}}
            <div class="space-y-1.5 pt-3 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">Papan Pesan ({{ $totalPesan }})</span>
                    <a href="{{ route('pesan.index') }}" class="text-xs font-bold text-[#0369A1] hover:underline">Tulis Pesan</a>
                </div>
                @forelse($latestPesan as $psn)
                    <div class="p-2.5 rounded-xl bg-[#F8FAFC] border border-slate-200/80 text-xs">
                        <p class="text-[#0F172A] line-clamp-1 font-medium">"{{ $psn->isi_pesan }}"</p>
                        <span class="text-[11px] text-[#475569]">
                            Dari: {{ $psn->anonim ? 'Anonim' : ($psn->pengirim?->name ?? 'Anggota') }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-[#475569] py-1">Belum ada pesan di papan pesan.</p>
                @endforelse
            </div>
        </div>

    </section>

</div>
