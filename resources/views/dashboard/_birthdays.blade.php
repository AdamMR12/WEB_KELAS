@php
    $myBirthdayToday = $todayBirthdays->firstWhere('user_id', $user->id);
    $otherTodayBirthdays = $todayBirthdays->reject(fn ($mhs) => $mhs->user_id === $user->id)->values();
@endphp

{{-- Running Text (News Ticker) untuk user lainnya saat ada teman yang berulang tahun hari ini --}}
@if($otherTodayBirthdays->isNotEmpty())
    <style>
        @keyframes birthday-marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-100%); }
        }
        .birthday-marquee-track {
            display: inline-block;
            white-space: nowrap;
            padding-left: 100%;
            animation: birthday-marquee 20s linear infinite;
        }
        .birthday-marquee-track:hover {
            animation-play-state: paused;
        }
    </style>

    <div id="birthday-ticker" class="overflow-hidden rounded-2xl border border-[#BFDBFE] bg-[#DBEAFE]/70 shadow-xs flex items-center">
        <span class="shrink-0 bg-[#1D4ED8] text-white px-3.5 py-2.5 text-[11px] font-bold uppercase tracking-wider flex items-center gap-1.5">
            <span>🎂</span>
            <span class="hidden sm:inline">INFO ULANG TAHUN</span>
            <span class="sm:hidden">ULTAH</span>
        </span>
        <div class="flex-1 overflow-hidden py-2 px-3">
            <p class="birthday-marquee-track text-xs sm:text-sm font-semibold text-[#1E3A8A]">
                🎉 Hari ini ada yang sedang berulang tahun! Selamat ulang tahun untuk
                {{ $otherTodayBirthdays->pluck('Nama_Mahasiswa')->join(', ', ' & ') }}!
                Semoga panjang umur, sehat selalu, dan lancar kuliahnya — ditunggu traktirannya ya! 🎂✨
            </p>
        </div>
    </div>
@endif

{{-- Kartu Selamat Ulang Tahun (muncul tepat pada hari ulang tahun) --}}
@if($todayBirthdays->isNotEmpty())
    <div class="rounded-2xl bg-gradient-to-r from-[#1D4ED8] to-[#0369A1] text-white shadow-sm p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-widest text-[#DBEAFE] mb-1">
                    🎉 ULANG TAHUN HARI INI · {{ \Illuminate\Support\Carbon::today()->translatedFormat('d F Y') }}
                </p>
                <h2 class="text-xl font-bold tracking-tight">
                    Selamat Ulang Tahun!
                </h2>
                <p class="text-xs text-[#DBEAFE] mt-0.5">
                    Ada teman kelas yang bertambah usia hari ini. Yuk berikan ucapan hangat!
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 self-start sm:self-center shrink-0">
                @if($myBirthdayToday)
                    <button type="button"
                            onclick="openBirthdayPopup()"
                            class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-amber-300 text-amber-950 text-xs font-bold hover:bg-amber-200 transition shadow-xs cursor-pointer">
                        🎁 Lihat Ucapan Spesial
                    </button>
                @endif

                <a href="{{ route('pesan.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-white text-[#1D4ED8] text-xs font-semibold hover:bg-[#DBEAFE] transition shadow-xs">
                    Kirim Ucapan di Papan Pesan &rarr;
                </a>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($todayBirthdays as $mhs)
                <div class="flex items-center gap-3.5 rounded-xl bg-white/10 border border-white/15 p-3.5 backdrop-blur-xs">
                    @if($mhs->foto_url)
                        <img src="{{ $mhs->foto_url }}" alt="{{ $mhs->Nama_Mahasiswa }}"
                             class="h-12 w-12 rounded-full object-cover border-2 border-white/60 shrink-0">
                    @else
                        <div class="h-12 w-12 rounded-full bg-white text-[#1D4ED8] flex items-center justify-center text-base font-bold shrink-0">
                            {{ strtoupper(substr($mhs->Nama_Mahasiswa, 0, 1)) }}
                        </div>
                    @endif

                    <div class="min-w-0">
                        <p class="font-bold text-sm text-white truncate">
                            {{ $mhs->Nama_Mahasiswa }}
                            @if($mhs->user_id === $user->id)
                                <span class="ml-1 inline-block rounded-full bg-amber-300 px-2 py-0.5 text-[10px] font-bold text-amber-950">Kamu!</span>
                            @endif
                        </p>
                        <p class="text-xs text-[#DBEAFE] truncate">
                            {{ $mhs->kelas?->Nama_Kelas ?? 'Mahasiswa' }} · NIM {{ $mhs->NIM }}
                        </p>
                        <p class="text-[11px] text-[#DBEAFE] mt-0.5">
                            🎂 Selamat ulang tahun, semoga sehat &amp; sukses selalu!
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- Kartu Pengingat Ulang Tahun H-7 (1 s/d 7 hari sebelum hari H) --}}
@if($upcomingBirthdays->isNotEmpty())
    <div class="rounded-2xl border border-amber-200 bg-amber-50/90 p-5 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-amber-700 mb-0.5">
                    PENGINGAT ULANG TAHUN · 7 HARI KE DEPAN
                </p>
                <h2 class="text-base font-bold text-amber-950">
                    Ada yang akan bertambah usia!
                </h2>
            </div>

            <a href="{{ route('pesan.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-white border border-amber-200 text-amber-900 text-xs font-semibold hover:bg-amber-100/60 transition shrink-0 self-start sm:self-center">
                Siapkan ucapan &rarr;
            </a>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($upcomingBirthdays as $mhs)
                <div class="flex items-center justify-between gap-3 rounded-xl bg-white border border-amber-200/80 p-3.5">
                    <div class="flex items-center gap-3 min-w-0">
                        @if($mhs->foto_url)
                            <img src="{{ $mhs->foto_url }}" alt="{{ $mhs->Nama_Mahasiswa }}"
                                 class="h-10 w-10 rounded-full object-cover border border-amber-200 shrink-0">
                        @else
                            <div class="h-10 w-10 rounded-full bg-amber-100 text-amber-800 flex items-center justify-center text-sm font-bold shrink-0">
                                {{ strtoupper(substr($mhs->Nama_Mahasiswa, 0, 1)) }}
                            </div>
                        @endif

                        <div class="min-w-0">
                            <p class="font-semibold text-sm text-gray-900 truncate">{{ $mhs->Nama_Mahasiswa }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $mhs->next_birthday_date->translatedFormat('d F') }}
                                @if($mhs->kelas?->Nama_Kelas)
                                    · {{ $mhs->kelas->Nama_Kelas }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <span class="shrink-0 rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-800">
                        {{ $mhs->days_until_birthday === 1 ? 'Besok' : 'H-' . $mhs->days_until_birthday }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- Popup Spesial untuk User yang Sedang Berulang Tahun Hari Ini --}}
@if($myBirthdayToday)
    <div id="birthday-popup" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/60 px-4 py-4" onclick="closeBirthdayPopup()">
        <div onclick="event.stopPropagation()" class="relative w-full max-w-md max-h-[90vh] overflow-y-auto rounded-3xl bg-white shadow-2xl border border-[#BFDBFE]">
            <div class="bg-gradient-to-r from-[#1D4ED8] to-[#0369A1] px-6 py-6 text-white text-center relative">
                <button type="button" onclick="closeBirthdayPopup()" aria-label="Tutup ucapan"
                        class="absolute top-4 right-4 text-white/80 hover:text-white cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>

                <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-white/15 text-3xl backdrop-blur-xs">
                    🎂
                </div>
                <p class="text-[11px] font-semibold uppercase tracking-widest text-[#DBEAFE]">
                    SPESIAL HARI INI · {{ \Illuminate\Support\Carbon::today()->translatedFormat('d F Y') }}
                </p>
                <h3 class="mt-1 text-xl font-bold tracking-tight">
                    Selamat Ulang Tahun, {{ $myBirthdayToday->Nama_Mahasiswa }}! 🎉
                </h3>
            </div>

            <div class="p-6 space-y-4 text-center">
                <p class="text-sm text-[#0F172A] leading-relaxed">
                    Semoga di usia yang baru ini kamu selalu diberi kesehatan, kebahagiaan, kelancaran kuliah, serta rezeki yang berkah dan melimpah. Semua doa terbaik untukmu! 🤲✨
                </p>

                <div class="rounded-2xl border border-[#BFDBFE] bg-[#DBEAFE]/50 px-4 py-3 text-xs font-medium text-[#1E3A8A]">
                    😄 <strong>Pesan dari teman sekelas:</strong> Jangan lupa ya... ditunggu traktirannya hari ini! 🍕🥤
                </div>

                <button type="button" onclick="closeBirthdayPopup()"
                        class="w-full rounded-full bg-[#1D4ED8] py-2.5 text-sm font-semibold text-white hover:bg-[#1E40AF] transition shadow-xs cursor-pointer">
                    Aamiin, Terima Kasih! 🎉
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const storageKey = 'birthday-popup-dismissed-{{ \Illuminate\Support\Carbon::today()->format('Y-m-d') }}-{{ $user->id }}';
            const popup = document.getElementById('birthday-popup');

            if (popup && sessionStorage.getItem(storageKey) === '1') {
                popup.classList.add('hidden');
            }

            window.openBirthdayPopup = function () {
                if (popup) popup.classList.remove('hidden');
            };

            window.closeBirthdayPopup = function () {
                if (popup) popup.classList.add('hidden');
                sessionStorage.setItem(storageKey, '1');
            };

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') window.closeBirthdayPopup();
            });
        })();
    </script>
@endif
