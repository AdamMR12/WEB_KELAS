<nav class="sticky top-0 z-50 bg-white border-b border-[#DCD7CE]">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16">

            {{-- Kiri: Logo + menu utama --}}
            <div class="flex items-center gap-4 2xl:gap-7 shrink-0">
                <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                   class="font-serif font-bold text-xl text-[#1E3A5F] tracking-tight whitespace-nowrap shrink-0">
                    Web Kelas
                </a>

                <div class="hidden xl:flex items-center gap-0.5 2xl:gap-1" role="navigation" aria-label="Menu utama">
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                       @if(request()->routeIs('dashboard.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-2.5 py-1.5 rounded-md text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('dashboard.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2] hover:text-[#18181B]' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('jadwal.index') }}"
                       @if(request()->routeIs('jadwal.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-2.5 py-1.5 rounded-md text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('jadwal.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2] hover:text-[#18181B]' }}">
                        Jadwal Kuliah
                    </a>

                    <a href="{{ route('agenda.index') }}"
                       @if(request()->routeIs('agenda.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-2.5 py-1.5 rounded-md text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('agenda.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2] hover:text-[#18181B]' }}">
                        Agenda
                    </a>

                    <a href="{{ route('album.index') }}"
                       @if(request()->routeIs('album.*', 'media.*', 'pesan.*', 'laporan.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-2.5 py-1.5 rounded-md text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('album.*', 'media.*', 'pesan.*', 'laporan.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2] hover:text-[#18181B]' }}">
                        Memori Wall
                    </a>

                    <a href="{{ route('kelas.index') }}"
                       @if(request()->routeIs('kelas.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-2.5 py-1.5 rounded-md text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('kelas.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2] hover:text-[#18181B]' }}">
                        Profil Kelas
                    </a>

                    <a href="{{ route('mahasiswa.index') }}"
                       @if(request()->routeIs('mahasiswa.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-2.5 py-1.5 rounded-md text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('mahasiswa.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2] hover:text-[#18181B]' }}">
                        Mahasiswa
                    </a>

                    <a href="{{ route('struktur-kelas.index') }}"
                       @if(request()->routeIs('struktur-kelas.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-2.5 py-1.5 rounded-md text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('struktur-kelas.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2] hover:text-[#18181B]' }}">
                        Struktur Kelas
                    </a>

                    <a href="{{ route('laporan-kelas.index') }}"
                       @if(request()->routeIs('laporan-kelas.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-2.5 py-1.5 rounded-md text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('laporan-kelas.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2] hover:text-[#18181B]' }}">
                        Laporan Kelas
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       @if(request()->routeIs('profile.*')) aria-current="page" @endif
                       class="whitespace-nowrap px-2 2xl:px-2.5 py-1.5 rounded-md text-[13px] 2xl:text-sm transition-colors {{ request()->routeIs('profile.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2] hover:text-[#18181B]' }}">
                        Profil
                    </a>
                </div>
            </div>

            {{-- Kanan: pengingat + profil + logout --}}
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @if(isset($totalReminders))
                    <div class="relative" id="reminderContainer">
                        <button type="button" id="reminderToggleBtn" title="Pengingat Kuliah & Agenda" aria-label="Pengingat Kuliah dan Agenda" aria-haspopup="true" aria-expanded="false" aria-controls="reminderDropdown" data-press
                                class="relative min-w-[40px] min-h-[40px] rounded-md border border-[#DCD7CE] bg-[#F6F4EF] hover:bg-[#EDEAE2] text-[#1E3A5F] flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                            </svg>
                            @if($totalReminders > 0)
                                <span id="reminderBadge" class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#9A3412] text-white font-bold text-[10px] flex items-center justify-center">
                                    {{ $totalReminders }}
                                </span>
                            @endif
                        </button>

                        <div id="reminderDropdown" class="hidden absolute -right-10 sm:right-0 top-full mt-2 w-[min(24rem,calc(100vw-3rem))] sm:w-96 bg-white rounded-lg shadow-lg border border-[#DCD7CE] p-5 z-50 text-[#18181B]">
                            <div class="flex items-center justify-between gap-3 pb-3 mb-3 border-b border-[#E6E2D9]">
                                <div class="min-w-0">
                                    <h4 class="font-serif font-bold text-base text-[#18181B] leading-tight">Pengingat Aktif</h4>
                                    <p class="text-[11px] text-[#52525B] truncate">Jadwal kuliah hari ini &amp; agenda mendatang</p>
                                </div>
                                <span class="shrink-0 whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#EDEAE2] text-[#1E3A5F]">
                                    {{ $totalReminders }} Item
                                </span>
                            </div>

                            <div data-lenis-prevent class="max-h-[340px] overflow-y-auto space-y-4 pr-1 text-xs">
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-bold uppercase tracking-wider text-[10px] text-[#52525B]">Kuliah Hari Ini</span>
                                        <span class="text-[10px] text-[#52525B] font-mono tabular-nums">{{ $todaySchedules->count() ?? 0 }} Sesi</span>
                                    </div>

                                    @if(isset($todaySchedules) && $todaySchedules->isNotEmpty())
                                        <div class="divide-y divide-[#EFECE6] border border-[#E6E2D9] rounded-md bg-[#FAF8F4]">
                                            @foreach($todaySchedules as $item)
                                                <div data-reminder-item class="p-2.5 flex items-start justify-between gap-2">
                                                    <div>
                                                        <span class="font-bold text-[#18181B] block text-xs">{{ $item->nama_matakuliah }}</span>
                                                        <span class="text-[11px] text-[#52525B] block">{{ $item->jam_mulai }} - {{ $item->jam_selesai }} WIB &bull; {{ $item->ruang }}</span>
                                                    </div>
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 {{ $item->is_pengganti ? 'bg-[#FFF7ED] text-[#9A3412]' : 'bg-[#EDEAE2] text-[#1E3A5F]' }}">
                                                        {{ $item->is_pengganti ? 'Pengganti' : $item->sks . ' SKS' }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-[11px] text-[#52525B] italic py-1">Tidak ada jadwal kuliah hari ini.</p>
                                    @endif
                                </div>

                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-bold uppercase tracking-wider text-[10px] text-[#52525B]">Agenda Non-Akademik Terdekat</span>
                                        <span class="text-[10px] text-[#52525B] font-mono tabular-nums">{{ $upcomingAgendas->count() ?? 0 }} Kegiatan</span>
                                    </div>

                                    @if(isset($upcomingAgendas) && $upcomingAgendas->isNotEmpty())
                                        <div class="divide-y divide-[#EFECE6] border border-[#E6E2D9] rounded-md bg-[#FAF8F4]">
                                            @foreach($upcomingAgendas as $agenda)
                                                <div data-reminder-item class="p-2.5 flex items-start justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <span class="font-bold text-[#18181B] block text-xs truncate">{{ $agenda->judul }}</span>
                                                        <span class="text-[11px] text-[#52525B] block">{{ $agenda->tanggal_display }} &bull; {{ $agenda->waktu }}</span>
                                                    </div>
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 bg-[#FFF7ED] text-[#9A3412] uppercase">
                                                        {{ $agenda->kategori }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-[11px] text-[#52525B] italic py-1">Tidak ada agenda mendatang terdaftar.</p>
                                    @endif
                                </div>
                            </div>

                            <div class="pt-3 mt-3 border-t border-[#E6E2D9] flex items-center justify-between text-[11px]">
                                <a href="{{ route('jadwal.index') }}" class="font-semibold text-[#0F4C81] hover:underline">Lihat Jadwal</a>
                                <a href="{{ route('agenda.index') }}" class="font-semibold text-[#0F4C81] hover:underline">Lihat Agenda</a>
                            </div>
                        </div>
                    </div>
                @endif

                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 group shrink-0" title="Kelola Profil">
                    <div class="text-right hidden sm:block whitespace-nowrap">
                        <div class="text-sm font-semibold text-[#18181B] group-hover:text-[#0F4C81] transition-colors">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] text-[#52525B]">
                            {{ auth()->user()->mahasiswa?->NIM ?? auth()->user()->level_label }}
                        </div>
                    </div>

                    @if(auth()->user()->mahasiswa?->foto_url)
                        <img src="{{ auth()->user()->mahasiswa->foto_url }}" alt="{{ auth()->user()->name }}" width="36" height="36"
                             class="h-9 w-9 rounded-md object-cover border border-[#DCD7CE] shrink-0">
                    @else
                        <div class="h-9 w-9 rounded-md bg-[#1E3A5F] text-white flex items-center justify-center font-bold text-sm shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                </a>

                <form method="POST" action="{{ route('logout') }}" class="hidden xl:block shrink-0">
                    @csrf
                    <button type="submit" class="whitespace-nowrap px-2.5 2xl:px-3 py-1.5 rounded-md text-[13px] 2xl:text-sm font-semibold text-[#9A3412] hover:bg-[#FFF7ED] border border-transparent hover:border-[#FED7AA] transition-colors">
                        Logout
                    </button>
                </form>

                {{-- Tombol menu mobile --}}
                <button type="button" id="mobile-menu-toggle" class="xl:hidden min-w-[44px] min-h-[44px] p-2 rounded-md border border-[#DCD7CE] hover:bg-[#EDEAE2] flex items-center justify-center"
                        aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
                    <svg class="h-5 w-5 text-[#18181B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Menu mobile --}}
        <div id="mobile-menu" class="hidden xl:hidden pb-3 pt-2 border-t border-[#DCD7CE] space-y-1">
            <a href="{{ route(auth()->user()->dashboardRoute()) }}"
               @if(request()->routeIs('dashboard.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-md text-sm {{ request()->routeIs('dashboard.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2]' }}">
                Dashboard
            </a>
            <a href="{{ route('jadwal.index') }}"
               @if(request()->routeIs('jadwal.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-md text-sm {{ request()->routeIs('jadwal.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2]' }}">
                Jadwal Kuliah
            </a>
            <a href="{{ route('agenda.index') }}"
               @if(request()->routeIs('agenda.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-md text-sm {{ request()->routeIs('agenda.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2]' }}">
                Agenda
            </a>
            <a href="{{ route('album.index') }}"
               @if(request()->routeIs('album.*', 'media.*', 'pesan.*', 'laporan.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-md text-sm {{ request()->routeIs('album.*', 'media.*', 'pesan.*', 'laporan.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2]' }}">
                Memori Wall
            </a>
            <a href="{{ route('kelas.index') }}"
               @if(request()->routeIs('kelas.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-md text-sm {{ request()->routeIs('kelas.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2]' }}">
                Profil Kelas
            </a>
            <a href="{{ route('mahasiswa.index') }}"
               @if(request()->routeIs('mahasiswa.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-md text-sm {{ request()->routeIs('mahasiswa.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2]' }}">
                Mahasiswa
            </a>
            <a href="{{ route('struktur-kelas.index') }}"
               @if(request()->routeIs('struktur-kelas.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-md text-sm {{ request()->routeIs('struktur-kelas.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2]' }}">
                Struktur Kelas
            </a>
            <a href="{{ route('laporan-kelas.index') }}"
               @if(request()->routeIs('laporan-kelas.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-md text-sm {{ request()->routeIs('laporan-kelas.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2]' }}">
                Laporan Kelas
            </a>
            <a href="{{ route('profile.edit') }}"
               @if(request()->routeIs('profile.*')) aria-current="page" @endif
               class="block px-3 py-2.5 rounded-md text-sm {{ request()->routeIs('profile.*') ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#3F3F46] hover:bg-[#EDEAE2]' }}">
                Profil
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block w-full text-left px-3 py-2.5 rounded-md text-sm font-semibold text-[#9A3412] hover:bg-[#FFF7ED]">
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
