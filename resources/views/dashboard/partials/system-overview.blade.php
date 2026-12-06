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

    $features = [
        [
            'title' => 'Profil Kelas',
            'desc'  => 'Identitas kelas, prodi & wali dosen',
            'badge' => $primaryKelas?->Nama_Kelas ?? 'SI 2A',
            'icon'  => 'fa-solid fa-graduation-cap',
            'tone'  => 'blue',
            'url'   => route('kelas.index'),
        ],
        [
            'title' => 'Data Mahasiswa',
            'desc'  => 'Direktori siswa, foto, CV & domisili',
            'badge' => $totalMahasiswa . ' Mahasiswa',
            'icon'  => 'fa-solid fa-users',
            'tone'  => 'cerulean',
            'url'   => route('mahasiswa.index'),
        ],
        [
            'title' => 'Struktur Kelas',
            'desc'  => 'Bagan organisasi & pengurus inti',
            'badge' => $totalPengurus . ' Pengurus',
            'icon'  => 'fa-solid fa-sitemap',
            'tone'  => 'amber',
            'url'   => route('struktur-kelas.index'),
        ],
        [
            'title' => 'Jadwal Kuliah',
            'desc'  => 'Mata kuliah mingguan & kuliah pengganti',
            'badge' => $todaySchedules->count() . ' Hari Ini',
            'icon'  => 'fa-solid fa-calendar-days',
            'tone'  => 'blue',
            'url'   => route('jadwal.index'),
        ],
        [
            'title' => 'Agenda Kelas',
            'desc'  => 'Kegiatan & event non-akademik',
            'badge' => $upcomingAgendas->count() . ' Terdekat',
            'icon'  => 'fa-solid fa-bullhorn',
            'tone'  => 'cerulean',
            'url'   => route('agenda.index'),
        ],
        [
            'title' => 'Memori Wall',
            'desc'  => 'Album foto & video kenangan kelas',
            'badge' => $totalAlbums . ' Album • ' . $totalMedia . ' Media',
            'icon'  => 'fa-solid fa-images',
            'tone'  => 'blue',
            'url'   => route('album.index'),
        ],
        [
            'title' => 'Papan Pesan',
            'desc'  => 'Kirim pesan terbuka atau anonim',
            'badge' => $totalPesan . ' Pesan',
            'icon'  => 'fa-solid fa-comments',
            'tone'  => 'cerulean',
            'url'   => route('pesan.index'),
        ],
        [
            'title' => 'Kas Kelas',
            'desc'  => 'Saldo kas, iuran & catatan transaksi',
            'badge' => 'Rp ' . number_format($kasSaldo, 0, ',', '.'),
            'icon'  => 'fa-solid fa-wallet',
            'tone'  => 'amber',
            'url'   => route('kas.dashboard'),
        ],
        [
            'title' => 'Piket & Sarpras',
            'desc'  => 'Petugas piket & peminjaman alat',
            'badge' => $todayPikets->count() . ' Petugas (' . $todayDayName . ')',
            'icon'  => 'fa-solid fa-broom',
            'tone'  => 'cerulean',
            'url'   => $piketUrl,
        ],
        [
            'title' => 'Laporan Kelas',
            'desc'  => 'Ekspor PDF & Excel data akademik',
            'badge' => 'PDF & Excel',
            'icon'  => 'fa-solid fa-file-export',
            'tone'  => 'blue',
            'url'   => route('laporan-kelas.index'),
        ],
    ];
@endphp

<div class="space-y-6">

    {{-- 1. HERO BANNER RINGKAS (Cobalt -> Cerulean) --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#1D4ED8] via-[#1E40AF] to-[#0369A1] text-white shadow-lg">
        <div class="absolute -right-12 -top-12 h-56 w-56 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
        <div class="absolute -bottom-16 left-1/3 h-48 w-48 rounded-full bg-[#DBEAFE]/15 blur-2xl pointer-events-none"></div>

        <div class="relative p-5 sm:p-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div class="space-y-2.5 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-white">
                        <span class="h-2 w-2 rounded-full {{ $isAdmin ? 'bg-[#FDE68A]' : 'bg-[#DBEAFE]' }}"></span>
                        {{ $isAdmin ? 'Administrator' : 'Mahasiswa / Anggota' }}
                    </span>
                    @if($primaryKelas)
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[#DBEAFE]">
                            {{ $primaryKelas->Nama_Kelas }} &bull; {{ $primaryKelas->Angkatan }}
                        </span>
                    @endif
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#0F172A]/25 text-[#DBEAFE]">
                        <i class="fa-regular fa-calendar mr-1.5"></i>{{ $today->translatedFormat('l, d F Y') }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    {{ $greeting }}, {{ $user->name }}!
                </h1>
                <p class="text-xs sm:text-sm text-[#DBEAFE] leading-relaxed">
                    Semua layanan kelas terintegrasi dalam satu dashboard ringkas — mulai dari akademik, kepengurusan, jadwal, memori kelas, kas, hingga piket harian.
                </p>

                <div class="pt-1 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white text-[#1D4ED8] hover:bg-[#DBEAFE] font-extrabold text-xs shadow-sm transition">
                        <i class="fa-solid fa-user-gear"></i>
                        <span>{{ $user->mahasiswa ? 'Profil Saya (' . $user->mahasiswa->NIM . ')' : 'Lengkapi Profil Mahasiswa' }}</span>
                    </a>
                    @if($isAdmin && $pendingLaporan > 0)
                        <a href="{{ route('laporan.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#FEF3C7] text-[#B45309] border border-[#FDE68A] hover:bg-[#FDE68A] font-extrabold text-xs shadow-sm transition">
                            <i class="fa-solid fa-flag"></i>
                            <span>{{ $pendingLaporan }} Laporan Menunggu Moderasi</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Kartu Info Kelas Cepat --}}
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4 sm:p-5 lg:min-w-[260px] shrink-0 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-black uppercase tracking-widest text-[#DBEAFE]">Identitas Kelas</span>
                    <a href="{{ route('kelas.index') }}" class="text-[11px] font-bold text-white hover:underline">Detail &rarr;</a>
                </div>
                <div>
                    <p class="text-sm sm:text-base font-black text-white leading-tight">
                        {{ $primaryKelas?->Nama_Kelas ?? 'Sistem Informasi 2A' }}
                    </p>
                    <p class="text-[11px] text-[#DBEAFE] mt-0.5">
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

    {{-- 2. KARTU STATISTIK RINGKAS (4 KOLOM) --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <a href="{{ route('mahasiswa.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-xs glow-card flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-black uppercase tracking-wider text-[#475569] block truncate">Mahasiswa</span>
                <p class="text-2xl sm:text-3xl font-black text-[#0F172A] mt-0.5">{{ number_format($totalMahasiswa) }}</p>
                <span class="text-[11px] text-[#475569] block truncate">{{ $totalKelas }} kelas terdaftar</span>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#DBEAFE] border border-[#BFDBFE] text-[#1D4ED8] flex items-center justify-center text-base sm:text-lg shrink-0">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
        </a>

        <a href="{{ route('struktur-kelas.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-xs glow-card flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-black uppercase tracking-wider text-[#475569] block truncate">Pengurus Inti</span>
                <p class="text-2xl sm:text-3xl font-black text-[#0F172A] mt-0.5">{{ number_format($totalPengurus) }}</p>
                <span class="text-[11px] text-[#475569] block truncate">Dari {{ $totalJabatan }} posisi jabatan</span>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#FEF3C7] border border-[#FDE68A] text-[#B45309] flex items-center justify-center text-base sm:text-lg shrink-0">
                <i class="fa-solid fa-crown"></i>
            </div>
        </a>

        <a href="{{ route('kas.dashboard') }}" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-xs glow-card flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-black uppercase tracking-wider text-[#475569] block truncate">Saldo Kas Kelas</span>
                <p class="text-lg sm:text-2xl font-black text-[#0369A1] mt-1 truncate">Rp {{ number_format($kasSaldo, 0, ',', '.') }}</p>
                <span class="text-[11px] text-[#475569] block truncate">Masuk {{ number_format($kasMasuk / 1000, 0) }}rb &bull; Keluar {{ number_format($kasKeluar / 1000, 0) }}rb</span>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#DBEAFE] border border-[#BFDBFE] text-[#0369A1] flex items-center justify-center text-base sm:text-lg shrink-0">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </a>

        @if($isAdmin)
            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-xs glow-card flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="text-[10px] sm:text-[11px] font-black uppercase tracking-wider text-[#475569] block truncate">Akun Pengguna</span>
                    <p class="text-2xl sm:text-3xl font-black text-[#0F172A] mt-0.5">{{ number_format($userStats['total']) }}</p>
                    <div class="flex flex-wrap items-center gap-1 mt-0.5 text-[10px] font-bold">
                        <span class="px-1.5 py-0.5 rounded bg-[#DBEAFE] text-[#1D4ED8]">{{ $userStats['active'] }} Aktif</span>
                        @if($userStats['unverified'] > 0)
                            <span class="px-1.5 py-0.5 rounded bg-[#FEF3C7] text-[#B45309]">{{ $userStats['unverified'] }} Unverified</span>
                        @endif
                    </div>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#DBEAFE] border border-[#BFDBFE] text-[#1D4ED8] flex items-center justify-center text-base sm:text-lg shrink-0">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
            </div>
        @else
            <a href="{{ route('jadwal.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-xs glow-card flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="text-[10px] sm:text-[11px] font-black uppercase tracking-wider text-[#475569] block truncate">Jadwal &amp; Agenda</span>
                    <p class="text-2xl sm:text-3xl font-black text-[#0F172A] mt-0.5">{{ $todaySchedules->count() + $upcomingAgendas->count() }}</p>
                    <span class="text-[11px] text-[#475569] block truncate">{{ $todaySchedules->count() }} kuliah &bull; {{ $upcomingAgendas->count() }} agenda</span>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#DBEAFE] border border-[#BFDBFE] text-[#1D4ED8] flex items-center justify-center text-base sm:text-lg shrink-0">
                    <i class="fa-solid fa-clock"></i>
                </div>
            </a>
        @endif
    </section>

    {{-- 3. PUSAT SEMUA FITUR SISTEM (RINGKAS & INTERAKTIF) --}}
    <section class="bg-white rounded-3xl border border-slate-200 shadow-xs p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100 mb-5">
            <div>
                <span class="text-[10px] font-black uppercase tracking-widest text-[#0369A1]">Navigasi Cepat</span>
                <h2 class="text-base sm:text-lg font-black text-[#0F172A]">Semua Fitur Web Kelas</h2>
            </div>
            <span class="text-xs text-[#475569]">Klik kartu untuk langsung membuka modul</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            @foreach($features as $feat)
                @php
                    $iconStyle = match ($feat['tone']) {
                        'amber'    => 'bg-[#FEF3C7] text-[#B45309] border-[#FDE68A]',
                        'cerulean' => 'bg-[#DBEAFE] text-[#0369A1] border-[#BFDBFE]',
                        default    => 'bg-[#DBEAFE] text-[#1D4ED8] border-[#BFDBFE]',
                    };
                    $badgeStyle = match ($feat['tone']) {
                        'amber'    => 'bg-[#FEF3C7] text-[#B45309]',
                        'cerulean' => 'bg-[#DBEAFE] text-[#0369A1]',
                        default    => 'bg-[#DBEAFE] text-[#1D4ED8]',
                    };
                @endphp
                <a href="{{ $feat['url'] }}"
                   class="group rounded-2xl border border-slate-200 bg-[#F8FAFC]/60 hover:bg-white hover:border-[#1D4ED8]/40 p-3.5 sm:p-4 glow-card flex flex-col justify-between gap-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="w-9 h-9 rounded-xl border {{ $iconStyle }} flex items-center justify-center text-sm shrink-0">
                            <i class="{{ $feat['icon'] }}"></i>
                        </div>
                        <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full {{ $badgeStyle }} truncate max-w-[115px]">
                            {{ $feat['badge'] }}
                        </span>
                    </div>

                    <div>
                        <h3 class="text-xs sm:text-sm font-black text-[#0F172A] group-hover:text-[#1D4ED8] transition flex items-center justify-between gap-1">
                            <span class="truncate">{{ $feat['title'] }}</span>
                            <i class="fa-solid fa-arrow-right text-[10px] opacity-0 group-hover:opacity-100 transition-opacity shrink-0"></i>
                        </h3>
                        <p class="text-[11px] text-[#475569] mt-0.5 line-clamp-1">{{ $feat['desc'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 4. RINGKASAN LIVE MODUL (3 KOLOM RINGKAS) --}}
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Kolom 1: Jadwal Kuliah Hari Ini & Agenda Terdekat --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-5 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-[#DBEAFE] text-[#1D4ED8] flex items-center justify-center text-xs">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-[#0F172A]">Kuliah &amp; Agenda</h3>
                            <p class="text-[11px] text-[#475569]">{{ $todayDayName }}, {{ $today->translatedFormat('d M Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('jadwal.index') }}" class="text-[11px] font-bold text-[#1D4ED8] hover:underline">Jadwal &rarr;</a>
                </div>

                <div class="space-y-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-[#475569] block">Kuliah Hari Ini</span>
                    @forelse($todaySchedules->take(3) as $mk)
                        <div class="p-2.5 rounded-xl bg-[#F8FAFC] border border-slate-200/70 flex items-center justify-between gap-2 text-xs">
                            <div class="min-w-0">
                                <p class="font-bold text-[#0F172A] truncate">{{ $mk->nama_matakuliah }}</p>
                                <p class="text-[11px] text-[#475569] truncate">{{ $mk->jam_mulai }} - {{ $mk->jam_selesai }} &bull; {{ $mk->ruang }}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#DBEAFE] text-[#1D4ED8] shrink-0">
                                {{ $mk->sks }} SKS
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-[#475569] italic py-1.5">Tidak ada jadwal kuliah hari ini ({{ $totalJadwalMk }} total MK).</p>
                    @endforelse
                </div>

                <div class="space-y-2 pt-2 border-t border-slate-100">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black uppercase tracking-wider text-[#475569]">Agenda Terdekat</span>
                        <a href="{{ route('agenda.index') }}" class="text-[10px] font-bold text-[#0369A1] hover:underline">Semua ({{ $totalAgendas }})</a>
                    </div>
                    @forelse($upcomingAgendas->take(2) as $ag)
                        <div class="p-2.5 rounded-xl bg-[#FEF3C7]/60 border border-[#FDE68A] flex items-center justify-between gap-2 text-xs">
                            <div class="min-w-0">
                                <p class="font-bold text-[#0F172A] truncate">{{ $ag->judul }}</p>
                                <p class="text-[11px] text-[#B45309] truncate">{{ $ag->tanggal_display }} &bull; {{ $ag->waktu }}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-white text-[#B45309] uppercase shrink-0">
                                {{ $ag->kategori }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-[#475569] italic py-1">Belum ada agenda mendatang.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom 2: Pengurus Inti & Piket Hari Ini --}}
        <div id="panel-piket" class="bg-white rounded-3xl border border-slate-200 shadow-xs p-5 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-[#FEF3C7] text-[#B45309] flex items-center justify-center text-xs">
                            <i class="fa-solid fa-sitemap"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-[#0F172A]">Pengurus &amp; Piket</h3>
                            <p class="text-[11px] text-[#475569]">Struktur aktif &amp; piket {{ $todayDayName }}</p>
                        </div>
                    </div>
                    <a href="{{ route('struktur-kelas.index') }}" class="text-[11px] font-bold text-[#1D4ED8] hover:underline">Bagan &rarr;</a>
                </div>

                <div class="space-y-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-[#475569] block">Pengurus Inti</span>
                    @forelse($pengurusInti as $p)
                        @php $namaPengurus = $p->mahasiswa?->Nama_Mahasiswa ?? $p->NIM; @endphp
                        <div class="p-2.5 rounded-xl bg-[#F8FAFC] border border-slate-200/70 flex items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-2 min-w-0">
                                @if($p->mahasiswa?->foto_url)
                                    <img src="{{ $p->mahasiswa->foto_url }}" alt="{{ $namaPengurus }}"
                                         class="w-7 h-7 rounded-lg object-cover border border-[#BFDBFE] shrink-0">
                                @else
                                    <div class="w-7 h-7 rounded-lg bg-[#DBEAFE] text-[#1D4ED8] flex items-center justify-center font-black text-[10px] shrink-0 border border-[#BFDBFE]">
                                        {{ strtoupper(substr($namaPengurus, 0, 1)) }}
                                    </div>
                                @endif
                                <span class="font-bold text-[#0F172A] truncate">{{ $namaPengurus }}</span>
                            </div>
                            <span class="text-[11px] font-bold text-[#0369A1] shrink-0">{{ $p->jabatan?->Nama_Jabatan ?? 'Pengurus' }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-[#475569] italic py-1">Belum ada pengurus ditetapkan.</p>
                    @endforelse
                </div>

                <div class="space-y-2 pt-2 border-t border-slate-100">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black uppercase tracking-wider text-[#475569]">Piket Hari Ini ({{ $todayDayName }})</span>
                        @if(in_array($user->role, ['admin', 'petugas'], true))
                            <a href="{{ $piketUrl }}" class="text-[10px] font-bold text-[#0369A1] hover:underline">Kelola Piket &rarr;</a>
                        @else
                            <span class="text-[10px] font-bold text-[#475569]">{{ $totalPiket }} Jadwal</span>
                        @endif
                    </div>
                    @forelse($todayPikets->take(3) as $pkt)
                        <div class="p-2.5 rounded-xl bg-[#DBEAFE]/40 border border-[#BFDBFE] flex items-center justify-between gap-2 text-xs">
                            <div class="min-w-0">
                                <p class="font-bold text-[#0F172A] truncate">{{ $pkt->nama }}</p>
                                <p class="text-[11px] text-[#0369A1] truncate">{{ $pkt->tugas }}</p>
                            </div>
                            @if($pkt->nomor_absen)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white text-[#1D4ED8] shrink-0">
                                    #{{ $pkt->nomor_absen }}
                                </span>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-[#475569] italic py-1">Tidak ada jadwal piket untuk hari {{ $todayDayName }}.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom 3: Memori Wall, Papan Pesan & Kas Kelas --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-5 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-[#DBEAFE] text-[#0369A1] flex items-center justify-center text-xs">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-[#0F172A]">Memori &amp; Kas Kelas</h3>
                            <p class="text-[11px] text-[#475569]">Ringkasan galeri, pesan &amp; keuangan</p>
                        </div>
                    </div>
                    <a href="{{ route('kas.dashboard') }}" class="text-[11px] font-bold text-[#0369A1] hover:underline">Buka Kas &rarr;</a>
                </div>

                {{-- Ringkasan Kas --}}
                <div class="p-3.5 rounded-2xl bg-[#DBEAFE]/50 border border-[#BFDBFE] space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-[#0369A1]">Saldo Kas Saat Ini</span>
                        <span class="font-black text-[#1D4ED8]">Rp {{ number_format($kasSaldo, 0, ',', '.') }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-1.5 border-t border-[#BFDBFE]/70 text-[11px]">
                        <div>
                            <span class="text-[#475569] block">Pemasukan</span>
                            <span class="font-bold text-[#0F172A]">Rp {{ number_format($kasMasuk, 0, ',', '.') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[#475569] block">Pengeluaran</span>
                            <span class="font-bold text-[#B45309]">Rp {{ number_format($kasKeluar, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Album Terbaru --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black uppercase tracking-wider text-[#475569]">Memori Wall ({{ $totalAlbums }} Album)</span>
                        <a href="{{ route('album.index') }}" class="text-[10px] font-bold text-[#1D4ED8] hover:underline">Galeri &rarr;</a>
                    </div>
                    @forelse($latestAlbums as $alb)
                        <a href="{{ route('album.show', $alb->id_album) }}"
                           class="p-2.5 rounded-xl bg-[#F8FAFC] hover:bg-[#DBEAFE]/30 border border-slate-200/70 flex items-center justify-between gap-2 text-xs transition">
                            <span class="font-bold text-[#0F172A] truncate">{{ $alb->nama_album }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#DBEAFE] text-[#0369A1] shrink-0">
                                {{ $alb->media_count }} Media
                            </span>
                        </a>
                    @empty
                        <p class="text-xs text-[#475569] italic py-1">Belum ada album foto kenangan.</p>
                    @endforelse
                </div>

                {{-- Papan Pesan Terbaru --}}
                <div class="space-y-1.5 pt-2 border-t border-slate-100">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black uppercase tracking-wider text-[#475569]">Papan Pesan ({{ $totalPesan }})</span>
                        <a href="{{ route('pesan.index') }}" class="text-[10px] font-bold text-[#1D4ED8] hover:underline">Tulis Pesan &rarr;</a>
                    </div>
                    @forelse($latestPesan as $psn)
                        <div class="p-2.5 rounded-xl bg-[#F8FAFC] border border-slate-200/70 text-xs">
                            <p class="text-[#0F172A] line-clamp-1 font-medium">"{{ $psn->isi_pesan }}"</p>
                            <span class="text-[10px] text-[#475569]">
                                Dari: {{ $psn->anonim ? 'Anonim' : ($psn->pengirim?->name ?? 'Anggota') }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-[#475569] italic py-1">Belum ada pesan di papan pesan.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </section>

</div>
