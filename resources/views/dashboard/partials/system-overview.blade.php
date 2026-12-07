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
                    'icon'  => 'fa-solid fa-graduation-cap',
                    'tone'  => 'blue',
                    'url'   => route('kelas.index'),
                ],
                [
                    'title' => 'Data Mahasiswa',
                    'desc'  => 'Direktori siswa, foto, CV, dan domisili',
                    'badge' => $totalMahasiswa . ' Terdaftar',
                    'icon'  => 'fa-solid fa-users',
                    'tone'  => 'cerulean',
                    'url'   => route('mahasiswa.index'),
                ],
                [
                    'title' => 'Struktur Kelas',
                    'desc'  => 'Bagan organisasi dan pengurus inti',
                    'badge' => $totalPengurus . ' Pengurus',
                    'icon'  => 'fa-solid fa-sitemap',
                    'tone'  => 'amber',
                    'url'   => route('struktur-kelas.index'),
                ],
                [
                    'title' => 'Laporan Kelas',
                    'desc'  => 'Unduh arsip PDF dan Excel resmi',
                    'badge' => 'PDF dan Excel',
                    'icon'  => 'fa-solid fa-file-export',
                    'tone'  => 'blue',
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
                    'badge' => $todaySchedules->count() . ' Hari Ini',
                    'icon'  => 'fa-solid fa-calendar-days',
                    'tone'  => 'blue',
                    'url'   => route('jadwal.index'),
                ],
                [
                    'title' => 'Agenda Kelas',
                    'desc'  => 'Kegiatan non-akademik mendatang',
                    'badge' => $upcomingAgendas->count() . ' Terdekat',
                    'icon'  => 'fa-solid fa-bullhorn',
                    'tone'  => 'cerulean',
                    'url'   => route('agenda.index'),
                ],
                [
                    'title' => 'Kas Kelas',
                    'desc'  => 'Saldo kas, iuran anggota, dan pengeluaran',
                    'badge' => 'Rp ' . number_format($kasSaldo, 0, ',', '.'),
                    'icon'  => 'fa-solid fa-wallet',
                    'tone'  => 'amber',
                    'url'   => route('kas.dashboard'),
                ],
                [
                    'title' => 'Piket dan Sarpras',
                    'desc'  => 'Petugas piket dan peminjaman alat',
                    'badge' => $todayPikets->count() . ' Petugas (' . $todayDayName . ')',
                    'icon'  => 'fa-solid fa-broom',
                    'tone'  => 'cerulean',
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
                    'badge' => $totalAlbums . ' Album, ' . $totalMedia . ' Media',
                    'icon'  => 'fa-solid fa-images',
                    'tone'  => 'blue',
                    'url'   => route('album.index'),
                ],
                [
                    'title' => 'Papan Pesan',
                    'desc'  => 'Catatan terbuka atau anonim antaranggota',
                    'badge' => $totalPesan . ' Pesan',
                    'icon'  => 'fa-solid fa-comments',
                    'tone'  => 'cerulean',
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
                <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#DBEAFE]">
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
                <p class="text-sm text-[#DBEAFE] leading-relaxed">
                    Kelola profil kelas, data mahasiswa, jadwal kuliah, agenda, kas, piket, dan dokumentasi kelas dari satu halaman.
                </p>

                <div class="pt-1 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('profile.edit') }}"
                       class="min-h-[44px] inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#1E3A8A] hover:bg-[#DBEAFE] font-bold text-xs shadow-xs transition-colors">
                        <i class="fa-solid fa-user-gear" aria-hidden="true"></i>
                        <span>{{ $user->mahasiswa ? 'Kelola Profil (' . $user->mahasiswa->NIM . ')' : 'Lengkapi Profil Mahasiswa' }}</span>
                    </a>
                    @if($isAdmin && $pendingLaporan > 0)
                        <a href="{{ route('laporan.index') }}"
                           class="min-h-[44px] inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] hover:bg-[#FDE68A] font-bold text-xs transition-colors">
                            <i class="fa-solid fa-flag" aria-hidden="true"></i>
                            <span>{{ $pendingLaporan }} Laporan Menunggu Tinjauan</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Identitas Kelas Ringkas --}}
            <div class="bg-[#1E3A8A] border border-white/20 rounded-2xl p-4 sm:p-5 lg:min-w-[265px] shrink-0 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#DBEAFE]">Identitas Kelas</span>
                    <a href="{{ route('kelas.index') }}" class="text-xs font-bold text-white underline hover:text-[#DBEAFE]">Lihat Profil</a>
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
            </div>
        </div>
    </section>

    {{-- 2. RINGKASAN ANGKA UTAMA --}}
    <section aria-label="Ringkasan statistik kelas" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <a href="{{ route('mahasiswa.index') }}" class="surface-card bg-white rounded-2xl border border-slate-200 hover:border-[#1D4ED8] p-3.5 sm:p-5 flex flex-col justify-between gap-2.5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] leading-tight">Mahasiswa</span>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-[#DBEAFE] border border-[#BFDBFE] text-[#1D4ED8] flex items-center justify-center text-sm sm:text-base shrink-0">
                    <i class="fa-solid fa-user-graduate" aria-hidden="true"></i>
                </div>
            </div>
            <div>
                <p class="text-xl sm:text-3xl font-extrabold text-[#0F172A] tabular-nums">{{ number_format($totalMahasiswa) }}</p>
                <span class="text-[11px] sm:text-xs text-[#475569] block leading-snug mt-0.5">{{ $totalKelas }} kelas terdaftar</span>
            </div>
        </a>

        <a href="{{ route('struktur-kelas.index') }}" class="surface-card bg-white rounded-2xl border border-slate-200 hover:border-[#1D4ED8] p-3.5 sm:p-5 flex flex-col justify-between gap-2.5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] leading-tight">Pengurus Inti</span>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-[#FEF3C7] border border-[#FDE68A] text-[#B45309] flex items-center justify-center text-sm sm:text-base shrink-0">
                    <i class="fa-solid fa-crown" aria-hidden="true"></i>
                </div>
            </div>
            <div>
                <p class="text-xl sm:text-3xl font-extrabold text-[#0F172A] tabular-nums">{{ number_format($totalPengurus) }}</p>
                <span class="text-[11px] sm:text-xs text-[#475569] block leading-snug mt-0.5">Dari {{ $totalJabatan }} posisi jabatan</span>
            </div>
        </a>

        <a href="{{ route('kas.dashboard') }}" class="surface-card bg-white rounded-2xl border border-slate-200 hover:border-[#1D4ED8] p-3.5 sm:p-5 flex flex-col justify-between gap-2.5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] leading-tight">Saldo Kas Kelas</span>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-[#DBEAFE] border border-[#BFDBFE] text-[#0369A1] flex items-center justify-center text-sm sm:text-base shrink-0">
                    <i class="fa-solid fa-wallet" aria-hidden="true"></i>
                </div>
            </div>
            <div>
                <p class="text-base sm:text-2xl font-extrabold text-[#0369A1] tabular-nums leading-tight">Rp {{ number_format($kasSaldo, 0, ',', '.') }}</p>
                <span class="text-[11px] sm:text-xs text-[#475569] block leading-snug mt-0.5">Masuk {{ number_format($kasMasuk / 1000, 0) }}rb, keluar {{ number_format($kasKeluar / 1000, 0) }}rb</span>
            </div>
        </a>

        @if($isAdmin)
            <div class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-5 flex flex-col justify-between gap-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] leading-tight">Akun Pengguna</span>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-[#DBEAFE] border border-[#BFDBFE] text-[#1D4ED8] flex items-center justify-center text-sm sm:text-base shrink-0">
                        <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                    </div>
                </div>
                <div>
                    <p class="text-xl sm:text-3xl font-extrabold text-[#0F172A] tabular-nums">{{ number_format($userStats['total']) }}</p>
                    <div class="flex flex-wrap items-center gap-1.5 mt-1 text-[11px] font-bold">
                        <span class="px-2 py-0.5 rounded-full bg-[#DBEAFE] text-[#1E3A8A]">{{ $userStats['active'] }} Aktif</span>
                        @if($userStats['unverified'] > 0)
                            <span class="px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E]">{{ $userStats['unverified'] }} Belum Verifikasi</span>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <a href="{{ route('jadwal.index') }}" class="surface-card bg-white rounded-2xl border border-slate-200 hover:border-[#1D4ED8] p-3.5 sm:p-5 flex flex-col justify-between gap-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] leading-tight">Jadwal &amp; Agenda</span>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-[#DBEAFE] border border-[#BFDBFE] text-[#1D4ED8] flex items-center justify-center text-sm sm:text-base shrink-0">
                        <i class="fa-solid fa-clock" aria-hidden="true"></i>
                    </div>
                </div>
                <div>
                    <p class="text-xl sm:text-3xl font-extrabold text-[#0F172A] tabular-nums">{{ $todaySchedules->count() + $upcomingAgendas->count() }}</p>
                    <span class="text-[11px] sm:text-xs text-[#475569] block leading-snug mt-0.5">{{ $todaySchedules->count() }} kuliah, {{ $upcomingAgendas->count() }} agenda</span>
                </div>
            </a>
        @endif
    </section>

    {{-- 3. PUSAT FITUR SISTEM (DIKELOMPOKKAN BERDASARKAN FUNGSI) --}}
    <section aria-labelledby="feature-hub-heading" class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 pb-3 border-b border-slate-100">
            <div>
                <h2 id="feature-hub-heading" class="text-base sm:text-lg font-extrabold text-[#0F172A]">Semua Fitur Web Kelas</h2>
                <p class="text-xs text-[#475569]">Pilih layanan di bawah untuk membuka halaman terkait.</p>
            </div>
        </div>

        <div class="space-y-5">
            @foreach($featureGroups as $group)
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#475569] mb-2.5">{{ $group['heading'] }}</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 {{ count($group['items']) === 2 ? 'lg:grid-cols-2' : 'lg:grid-cols-4' }} gap-3">
                        @foreach($group['items'] as $feat)
                            @php
                                $iconStyle = match ($feat['tone']) {
                                    'amber'    => 'bg-[#FEF3C7] text-[#B45309] border-[#FDE68A]',
                                    'cerulean' => 'bg-[#DBEAFE] text-[#0369A1] border-[#BFDBFE]',
                                    default    => 'bg-[#DBEAFE] text-[#1D4ED8] border-[#BFDBFE]',
                                };
                                $badgeStyle = match ($feat['tone']) {
                                    'amber'    => 'bg-[#FEF3C7] text-[#92400E]',
                                    default    => 'bg-[#DBEAFE] text-[#1E3A8A]',
                                };
                            @endphp
                            <a href="{{ $feat['url'] }}"
                               class="surface-card group rounded-xl border border-slate-200 bg-[#F8FAFC] hover:bg-white hover:border-[#1D4ED8] p-4 flex flex-col justify-between gap-3">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="w-9 h-9 rounded-xl border {{ $iconStyle }} flex items-center justify-center text-sm shrink-0">
                                        <i class="{{ $feat['icon'] }}" aria-hidden="true"></i>
                                    </div>
                                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $badgeStyle }} shrink-0 tabular-nums">
                                        {{ $feat['badge'] }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-[#0F172A] group-hover:text-[#1D4ED8] transition-colors block leading-snug">
                                        {{ $feat['title'] }}
                                    </span>
                                    <span class="text-xs text-[#475569] block leading-relaxed mt-0.5">{{ $feat['desc'] }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 4. RINGKASAN LIVE MODUL (3 KOLOM) --}}
    <section aria-label="Ringkasan aktivitas kelas" class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Kolom 1: Jadwal Kuliah Hari Ini & Agenda Terdekat --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#DBEAFE] text-[#1D4ED8] flex items-center justify-center text-xs">
                        <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-[#0F172A]">Kuliah dan Agenda</h3>
                        <p class="text-xs text-[#475569]">{{ $todayDayName }}, {{ $today->translatedFormat('d M Y') }}</p>
                    </div>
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
                    <p class="text-xs text-[#475569] py-1.5">Tidak ada jadwal kuliah hari ini ({{ $totalJadwalMk }} total mata kuliah).</p>
                @endforelse
            </div>

            <div class="space-y-2 pt-2 border-t border-slate-100">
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
                    <p class="text-xs text-[#475569] py-1">Belum ada agenda mendatang yang terjadwal.</p>
                @endforelse
            </div>
        </div>

        {{-- Kolom 2: Pengurus Inti & Piket Hari Ini --}}
        <div id="panel-piket" class="bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#FEF3C7] text-[#B45309] flex items-center justify-center text-xs">
                        <i class="fa-solid fa-sitemap" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-[#0F172A]">Pengurus dan Piket</h3>
                        <p class="text-xs text-[#475569]">Struktur aktif dan piket {{ $todayDayName }}</p>
                    </div>
                </div>
                <a href="{{ route('struktur-kelas.index') }}" class="text-xs font-bold text-[#0369A1] hover:text-[#1D4ED8] hover:underline">Buka Bagan</a>
            </div>

            <div class="space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">Pengurus Inti</span>
                @forelse($pengurusInti as $p)
                    @php $namaPengurus = $p->mahasiswa?->Nama_Mahasiswa ?? $p->NIM; @endphp
                    <a href="{{ route('mahasiswa.show', $p->NIM) }}"
                       class="surface-card p-2 rounded-xl bg-[#F8FAFC] hover:bg-[#DBEAFE]/30 border border-slate-200/80 hover:border-[#BFDBFE] flex items-center justify-between gap-2 text-xs">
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
                    <p class="text-xs text-[#475569] py-1">Pengurus inti belum ditetapkan. Atur melalui menu Struktur Kelas.</p>
                @endforelse
            </div>

            <div class="space-y-2 pt-2 border-t border-slate-100">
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
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#DBEAFE] text-[#0369A1] flex items-center justify-center text-xs">
                        <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-[#0F172A]">Memori dan Kas Kelas</h3>
                        <p class="text-xs text-[#475569]">Galeri, papan pesan, dan keuangan</p>
                    </div>
                </div>
                <a href="{{ route('kas.dashboard') }}" class="text-xs font-bold text-[#0369A1] hover:text-[#1D4ED8] hover:underline">Buka Kas</a>
            </div>

            {{-- Ringkasan Kas --}}
            <div class="p-3.5 rounded-xl bg-[#DBEAFE]/50 border border-[#BFDBFE] space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-[#1E3A8A]">Saldo Kas Saat Ini</span>
                    <span class="font-extrabold text-[#1D4ED8] font-mono tabular-nums">Rp {{ number_format($kasSaldo, 0, ',', '.') }}</span>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-1.5 border-t border-[#BFDBFE]/80 text-xs">
                    <div>
                        <span class="text-[#475569] block">Pemasukan</span>
                        <span class="font-bold text-[#0F172A] font-mono tabular-nums">Rp {{ number_format($kasMasuk, 0, ',', '.') }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[#475569] block">Pengeluaran</span>
                        <span class="font-bold text-[#92400E] font-mono tabular-nums">Rp {{ number_format($kasKeluar, 0, ',', '.') }}</span>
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
                       class="surface-card p-2.5 rounded-xl bg-[#F8FAFC] hover:bg-[#DBEAFE]/40 border border-slate-200/80 hover:border-[#BFDBFE] flex items-center justify-between gap-2 text-xs">
                        <span class="font-bold text-[#0F172A] truncate">{{ $alb->nama_album }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#DBEAFE] text-[#1E3A8A] shrink-0">
                            {{ $alb->media_count }} Media
                        </span>
                    </a>
                @empty
                    <p class="text-xs text-[#475569] py-1">Belum ada album foto kenangan yang dibuat.</p>
                @endforelse
            </div>

            {{-- Papan Pesan Terbaru --}}
            <div class="space-y-1.5 pt-2 border-t border-slate-100">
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
                    <p class="text-xs text-[#475569] py-1">Belum ada pesan di papan pesan kelas.</p>
                @endforelse
            </div>
        </div>

    </section>

</div>
