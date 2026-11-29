{{-- Kartu Selamat Ulang Tahun (muncul tepat pada hari ulang tahun) --}}
@if($todayBirthdays->isNotEmpty())
    <div class="rounded-2xl bg-gradient-to-r from-indigo-600 to-indigo-700 text-white shadow-sm p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-widest text-indigo-200 mb-1">
                    🎉 ULANG TAHUN HARI INI · {{ \Illuminate\Support\Carbon::today()->translatedFormat('d F Y') }}
                </p>
                <h2 class="text-xl font-bold tracking-tight">
                    Selamat Ulang Tahun!
                </h2>
                <p class="text-xs text-indigo-100 mt-0.5">
                    Ada teman kelas yang bertambah usia hari ini. Yuk berikan ucapan hangat!
                </p>
            </div>

            <a href="{{ route('pesan.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-white text-indigo-700 text-xs font-semibold hover:bg-indigo-50 transition shadow-xs shrink-0 self-start sm:self-center">
                Kirim Ucapan di Papan Pesan &rarr;
            </a>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($todayBirthdays as $mhs)
                <div class="flex items-center gap-3.5 rounded-xl bg-white/10 border border-white/15 p-3.5 backdrop-blur-xs">
                    @if($mhs->foto_url)
                        <img src="{{ $mhs->foto_url }}" alt="{{ $mhs->Nama_Mahasiswa }}"
                             class="h-12 w-12 rounded-full object-cover border-2 border-white/60 shrink-0">
                    @else
                        <div class="h-12 w-12 rounded-full bg-white text-indigo-700 flex items-center justify-center text-base font-bold shrink-0">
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
                        <p class="text-xs text-indigo-100 truncate">
                            {{ $mhs->kelas?->Nama_Kelas ?? 'Mahasiswa' }} · NIM {{ $mhs->NIM }}
                        </p>
                        <p class="text-[11px] text-indigo-200 mt-0.5">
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
