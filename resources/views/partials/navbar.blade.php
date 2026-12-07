<nav class="sticky top-0 z-50 bg-white shadow-sm border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16">

            {{-- Kiri: Logo + menu utama --}}
            <div class="flex items-center gap-3 2xl:gap-6 shrink-0">
                <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                   class="font-extrabold text-lg text-[#1D4ED8] tracking-tight whitespace-nowrap shrink-0">
                    Web Kelas
                </a>

                <div class="hidden xl:flex items-center gap-0.5 2xl:gap-1" role="navigation" aria-label="Menu utama">
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                       @if(request()->routeIs('dashboard.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-3 py-2 rounded-lg text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('dashboard.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-slate-100 hover:text-[#0F172A]' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('jadwal.index') }}"
                       @if(request()->routeIs('jadwal.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-3 py-2 rounded-lg text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('jadwal.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-slate-100 hover:text-[#0F172A]' }}">
                        Jadwal Kuliah
                    </a>

                    <a href="{{ route('agenda.index') }}"
                       @if(request()->routeIs('agenda.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-3 py-2 rounded-lg text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('agenda.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-slate-100 hover:text-[#0F172A]' }}">
                        Agenda
                    </a>

                    <a href="{{ route('album.index') }}"
                       @if(request()->routeIs('album.*', 'media.*', 'pesan.*', 'laporan.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-3 py-2 rounded-lg text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('album.*', 'media.*', 'pesan.*', 'laporan.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-slate-100 hover:text-[#0F172A]' }}">
                        Memori Wall
                    </a>

                    <a href="{{ route('kelas.index') }}"
                       @if(request()->routeIs('kelas.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-3 py-2 rounded-lg text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('kelas.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-slate-100 hover:text-[#0F172A]' }}">
                        Profil Kelas
                    </a>

                    <a href="{{ route('mahasiswa.index') }}"
                       @if(request()->routeIs('mahasiswa.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-3 py-2 rounded-lg text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('mahasiswa.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-slate-100 hover:text-[#0F172A]' }}">
                        Mahasiswa
                    </a>

                    <a href="{{ route('struktur-kelas.index') }}"
                       @if(request()->routeIs('struktur-kelas.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-3 py-2 rounded-lg text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('struktur-kelas.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-slate-100 hover:text-[#0F172A]' }}">
                        Struktur Kelas
                    </a>

                    <a href="{{ route('laporan-kelas.index') }}"
                       @if(request()->routeIs('laporan-kelas.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-3 py-2 rounded-lg text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('laporan-kelas.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-slate-100 hover:text-[#0F172A]' }}">
                        Laporan Kelas
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       @if(request()->routeIs('profile.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-3 py-2 rounded-lg text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('profile.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-slate-100 hover:text-[#0F172A]' }}">
                        Profil
                    </a>
                </div>
            </div>

            {{-- Kanan: info user + logout --}}
            <div class="flex items-center gap-2 sm:gap-3">
                @if(isset($totalReminders))
                    <div class="relative" id="reminderContainer">
                        <button type="button" id="reminderToggleBtn" title="Pengingat Kuliah & Agenda" aria-label="Pengingat Kuliah dan Agenda" aria-haspopup="true" aria-expanded="false" aria-controls="reminderDropdown" data-press
                                class="relative min-w-[44px] min-h-[44px] rounded-full bg-[#DBEAFE] hover:bg-[#BFDBFE] text-[#1E3A8A] flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                            </svg>
                            @if($totalReminders > 0)
                                <span id="reminderBadge" class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#B45309] text-white font-bold text-[10px] flex items-center justify-center shadow-xs">
                                    {{ $totalReminders }}
                                </span>
                            @endif
                        </button>

                        <div id="reminderDropdown" class="hidden absolute -right-10 sm:right-0 top-full mt-2.5 w-[min(24rem,calc(100vw-3rem))] sm:w-96 bg-white rounded-3xl shadow-2xl ring-1 ring-slate-900/10 border border-slate-200/90 p-5 z-50 text-slate-800">
                            <div class="flex items-center justify-between gap-3 pb-3 mb-3 border-b border-slate-100">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-full bg-[#DBEAFE] text-[#1E3A8A] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-sm text-[#0F172A] leading-tight">Pengingat Aktif</h4>
                                        <p class="text-[11px] text-[#475569] truncate">Jadwal kuliah hari ini &amp; agenda mendatang</p>
                                    </div>
                                </div>
                                <span class="shrink-0 whitespace-nowrap px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#DBEAFE] text-[#1E3A8A]">
                                    {{ $totalReminders }} Pengingat
                                </span>
                            </div>

                            <div data-lenis-prevent class="max-h-[340px] overflow-y-auto space-y-4 pr-1 scrollbar-thin text-xs">
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-bold uppercase tracking-wider text-[10px] text-[#475569]">Kuliah Hari Ini</span>
                                        <span class="text-[10px] text-[#475569] font-medium">{{ $todaySchedules->count() ?? 0 }} Sesi</span>
                                    </div>

                                    @if(isset($todaySchedules) && $todaySchedules->isNotEmpty())
                                        <div class="space-y-2">
                                            @foreach($todaySchedules as $item)
                                                <div data-reminder-item class="p-2.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-start justify-between gap-2">
                                                    <div>
                                                        <span class="font-bold text-slate-800 block text-xs">{{ $item->nama_matakuliah }}</span>
                                                        <span class="text-[11px] text-[#475569] block">{{ $item->jam_mulai }} - {{ $item->jam_selesai }} WIB &bull; {{ $item->ruang }}</span>
                                                    </div>
                                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold shrink-0 {{ $item->is_pengganti ? 'bg-[#FEF3C7] text-[#92400E]' : 'bg-[#DBEAFE] text-[#1E3A8A]' }}">
                                                        {{ $item->is_pengganti ? 'Pengganti' : $item->sks . ' SKS' }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-[11px] text-[#475569] italic py-1">Tidak ada jadwal kuliah hari ini.</p>
                                    @endif
                                </div>

                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-bold uppercase tracking-wider text-[10px] text-[#475569]">Agenda Non-Akademik Terdekat</span>
                                        <span class="text-[10px] text-[#475569] font-medium">{{ $upcomingAgendas->count() ?? 0 }} Kegiatan</span>
                                    </div>

                                    @if(isset($upcomingAgendas) && $upcomingAgendas->isNotEmpty())
                                        <div class="space-y-2">
                                            @foreach($upcomingAgendas as $agenda)
                                                <div data-reminder-item class="p-2.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-start justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <span class="font-bold text-slate-800 block text-xs truncate">{{ $agenda->judul }}</span>
                                                        <span class="text-[11px] text-[#475569] block">{{ $agenda->tanggal_display }} &bull; {{ $agenda->waktu }}</span>
                                                    </div>
                                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold shrink-0 bg-[#FEF3C7] text-[#92400E] uppercase">
                                                        {{ $agenda->kategori }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-[11px] text-[#475569] italic py-1">Tidak ada agenda mendatang terdaftar.</p>
                                    @endif
                                </div>
                            </div>

                            <div class="pt-3 mt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                <a href="{{ route('jadwal.index') }}" class="font-semibold text-[#1D4ED8] hover:underline">Lihat Jadwal</a>
                                <a href="{{ route('agenda.index') }}" class="font-semibold text-[#0369A1] hover:underline">Lihat Agenda</a>
                            </div>
                        </div>
                    </div>
                @endif
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 group shrink-0" title="Kelola Profil">
                    <div class="text-right hidden sm:block whitespace-nowrap">
                        <div class="text-sm font-medium text-[#0F172A] group-hover:text-[#1D4ED8] transition">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-[#475569]">
                            {{ auth()->user()->mahasiswa?->NIM ?? auth()->user()->level_label }}
                        </div>
                    </div>

                    @if(auth()->user()->mahasiswa?->foto_url)
                        <img src="{{ auth()->user()->mahasiswa->foto_url }}" alt="{{ auth()->user()->name }}" width="36" height="36"
                             class="h-9 w-9 rounded-full object-cover border border-gray-200 shrink-0">
                    @else
                        <div class="h-9 w-9 rounded-full bg-[#1D4ED8] text-white flex items-center justify-center font-semibold shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                </a>

                <form method="POST" action="{{ route('logout') }}" class="hidden xl:block shrink-0">
                    @csrf
                    <button type="submit" class="whitespace-nowrap px-2.5 2xl:px-3 py-2 rounded-lg text-[13px] 2xl:text-sm font-semibold text-[#B45309] hover:bg-[#FEF3C7] transition-colors">
                        Logout
                    </button>
                </form>

                {{-- Tombol menu mobile --}}
                <button type="button" id="mobile-menu-toggle" class="xl:hidden min-w-[44px] min-h-[44px] p-2 rounded-lg hover:bg-gray-100 flex items-center justify-center"
                        aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
                    <svg class="h-6 w-6 text-[#0F172A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Menu mobile --}}
        <div id="mobile-menu" class="hidden xl:hidden pb-3 pt-2 border-t border-slate-200 space-y-1">
            <a href="{{ route(auth()->user()->dashboardRoute()) }}"
               @if(request()->routeIs('dashboard.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('dashboard.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-gray-100' }}">
                Dashboard
            </a>
            <a href="{{ route('jadwal.index') }}"
               @if(request()->routeIs('jadwal.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('jadwal.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-gray-100' }}">
                Jadwal Kuliah
            </a>
            <a href="{{ route('agenda.index') }}"
               @if(request()->routeIs('agenda.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('agenda.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-gray-100' }}">
                Agenda
            </a>
            <a href="{{ route('album.index') }}"
               @if(request()->routeIs('album.*', 'media.*', 'pesan.*', 'laporan.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('album.*', 'media.*', 'pesan.*', 'laporan.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-gray-100' }}">
                Memori Wall
            </a>
            <a href="{{ route('kelas.index') }}"
               @if(request()->routeIs('kelas.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('kelas.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-gray-100' }}">
                Profil Kelas
            </a>
            <a href="{{ route('mahasiswa.index') }}"
               @if(request()->routeIs('mahasiswa.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('mahasiswa.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-gray-100' }}">
                Mahasiswa
            </a>
            <a href="{{ route('struktur-kelas.index') }}"
               @if(request()->routeIs('struktur-kelas.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('struktur-kelas.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-gray-100' }}">
                Struktur Kelas
            </a>
            <a href="{{ route('laporan-kelas.index') }}"
               @if(request()->routeIs('laporan-kelas.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('laporan-kelas.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-gray-100' }}">
                Laporan Kelas
            </a>
            <a href="{{ route('profile.edit') }}"
               @if(request()->routeIs('profile.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('profile.*') ? 'bg-[#DBEAFE] text-[#1E3A8A] font-semibold' : 'text-[#334155] hover:bg-gray-100' }}">
                Profil
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block w-full text-left px-3 py-2.5 rounded-lg text-sm font-semibold text-[#B45309] hover:bg-[#FEF3C7]">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<script>
    (function () {
        const mobileBtn = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileBtn && mobileMenu) {
            const setMobileOpen = (open) => {
                mobileMenu.classList.toggle('hidden', !open);
                mobileBtn.setAttribute('aria-expanded', String(open));
            };
            mobileBtn.addEventListener('click', function () {
                setMobileOpen(mobileMenu.classList.contains('hidden'));
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
                    setMobileOpen(false);
                    mobileBtn.focus();
                }
            });
        }
    })();
</script>

@if(isset($totalReminders) && !request()->routeIs('jadwal.*', 'agenda.*'))
<script>
    (function () {
        const btn = document.getElementById('reminderToggleBtn');
        const dropdown = document.getElementById('reminderDropdown');
        const container = document.getElementById('reminderContainer');
        if (!btn || !dropdown) return;

        const setOpen = (open) => {
            dropdown.classList.toggle('hidden', !open);
            btn.setAttribute('aria-expanded', String(open));
        };

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            setOpen(dropdown.classList.contains('hidden'));
        });

        document.addEventListener('click', function (e) {
            if (!container || !container.contains(e.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                setOpen(false);
            }
        });
    })();
</script>
@endif
