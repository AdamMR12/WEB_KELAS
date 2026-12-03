@extends('jadwal.layout')

@section('title', 'Tambah Agenda Baru')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets-jadwal/agenda-create.css') }}?v=2">
@endpush

@push('scripts')
    <script defer src="{{ asset('assets-jadwal/agenda-create.js') }}?v=2"></script>
@endpush

@section('page_title', 'Tambah Agenda Baru')
@section('page_subtitle', 'Semester Ganjil 2026/2027 | Agenda Akademik Kampus & Kegiatan Non-Akademik')

@section('hero_action')
    <a href="{{ route('agenda.index') }}" data-magnetic data-press class="px-4 py-2 rounded-full bg-[#0369A1] text-white text-xs md:text-sm font-semibold hover:bg-[#075985] transition shadow-xs flex items-center gap-1.5 cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span>Kembali ke Agenda</span>
    </a>
@endsection

@section('content')
<div class="max-w-4xl mx-auto w-full pb-8">
    <div data-reveal class="theme-card-main rounded-3xl p-6 md:p-8 shadow-sm border theme-border">
        
        <!-- Header Row -->
        <div class="flex items-center justify-between pb-4 mb-5 border-b theme-border">
            <div class="flex items-center gap-3">
                <a href="{{ route('agenda.index') }}" class="w-8 h-8 rounded-full border theme-border flex items-center justify-center text-slate-600 hover:text-[#1D4ED8] hover:bg-[#F8FAFC] transition" title="Kembali">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h2 class="text-base md:text-lg font-bold theme-heading tracking-tight">Formulir Agenda Baru</h2>
                    <p class="text-xs text-[#475569]">Pilih jenis agenda terlebih dahulu, lalu lengkapi detailnya.</p>
                </div>
            </div>

            <span id="headerBadge" class="hidden sm:inline-block px-3 py-1 rounded-full text-xs font-semibold bg-[#DBEAFE] text-[#1E3A8A]">
                Non-Akademik
            </span>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs">
                <ul class="list-disc list-inside space-y-1 font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('agenda.store') }}" method="POST" data-stagger class="space-y-5 text-xs">
            @csrf

            <!-- 0. Jenis Agenda (Non-Akademik vs Akademik Kampus) -->
            @php
                $selectedJenisAgenda = old('jenis_agenda', 'NON_AKADEMIK');
            @endphp
            <div>
                <label class="block font-bold uppercase tracking-wider theme-heading mb-2 text-xs">
                    Jenis Agenda <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label data-type-card class="relative flex items-start gap-3 p-4 rounded-2xl border-2 cursor-pointer transition bg-[#F8FAFC] hover:bg-[#DBEAFE]/40 {{ $selectedJenisAgenda === 'NON_AKADEMIK' ? 'border-[#1D4ED8] ring-2 ring-[#DBEAFE]' : 'border-transparent' }}">
                        <input type="radio" name="jenis_agenda" value="NON_AKADEMIK" {{ $selectedJenisAgenda === 'NON_AKADEMIK' ? 'checked' : '' }} class="sr-only">
                        <div class="w-9 h-9 rounded-xl agenda-type-icon-non-akademik flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="font-bold text-sm theme-heading block">Agenda Non-Akademik</span>
                            <span class="text-[11px] text-[#475569] block mt-0.5">Kegiatan himpunan, rapat kelas, workshop, lomba, atau sosial.</span>
                        </div>
                    </label>

                    <label data-type-card class="relative flex items-start gap-3 p-4 rounded-2xl border-2 cursor-pointer transition bg-[#F8FAFC] hover:bg-[#DBEAFE]/40 {{ $selectedJenisAgenda === 'AKADEMIK' ? 'border-[#1D4ED8] ring-2 ring-[#DBEAFE]' : 'border-transparent' }}">
                        <input type="radio" name="jenis_agenda" value="AKADEMIK" {{ $selectedJenisAgenda === 'AKADEMIK' ? 'checked' : '' }} class="sr-only">
                        <div class="w-9 h-9 rounded-xl agenda-type-icon-akademik flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="font-bold text-sm theme-heading block">Agenda Akademik (Kampus)</span>
                            <span class="text-[11px] text-[#475569] block mt-0.5">Kalender resmi kampus: UTS, UAS, KRS, libur akademik, wisuda.</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Banner Info Khusus Akademik -->
            <div id="akademikBanner" class="hidden p-3.5 rounded-2xl border agenda-akademik-banner flex items-center gap-2.5">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                </svg>
                <span>Mode <strong>Agenda Akademik</strong>: form disederhanakan untuk jadwal resmi kampus.</span>
            </div>

            <!-- 1. Judul Agenda -->
            <div>
                <label for="judul" class="block font-bold uppercase tracking-wider theme-heading mb-1.5 text-xs">
                    Judul Agenda <span class="text-red-500">*</span>
                </label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Rapat Koordinasi Himpunan"
                       class="w-full px-4 py-3 rounded-2xl border theme-border text-sm theme-heading focus:ring-2 focus:ring-[#1D4ED8] focus:outline-hidden transition placeholder:text-slate-400">
            </div>

            <!-- 2. Pilihan Kategori Visual Radio Card (Dinamis dari Database) -->
            <div id="sectionKategori">
                <div class="flex items-center justify-between mb-2">
                    <label class="block font-bold uppercase tracking-wider theme-heading text-xs">
                        Kategori Agenda <span class="text-red-500">*</span>
                    </label>
                    <a href="{{ route('agenda.index') }}" class="text-xs font-semibold text-[#0369A1] hover:underline">
                        + Kelola Kategori
                    </a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($categories as $cat)
                        <label class="relative flex flex-col justify-between p-3.5 rounded-2xl border-2 cursor-pointer transition has-checked:border-[#1D4ED8] has-checked:ring-2 has-checked:ring-[#DBEAFE] bg-[#F8FAFC] hover:bg-[#DBEAFE]/40 border-transparent">
                            <input type="radio" name="kategori" value="{{ $cat->kode }}" {{ old('kategori', $selectedKategori) === $cat->kode ? 'checked' : '' }} class="sr-only">
                            <div class="flex items-center justify-between mb-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $cat->badge_class }}">{{ $cat->kode }}</span>
                                <span class="text-xs font-bold text-slate-800">✓</span>
                            </div>
                            <span class="text-xs font-semibold theme-heading truncate">{{ $cat->nama }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- 3. Status & Waktu / Sumber -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="status" class="block font-bold uppercase tracking-wider theme-heading mb-1.5 text-xs">
                        Status Agenda <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status" required
                            class="w-full px-4 py-3 rounded-2xl border theme-border text-sm theme-heading focus:ring-2 focus:ring-[#1D4ED8] focus:outline-hidden transition">
                        @foreach($statuses as $st)
                            <option value="{{ $st->nama }}" {{ old('status', $statuses->first()?->nama ?? 'Wajib') === $st->nama ? 'selected' : '' }}>
                                {{ $st->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div id="sectionWaktu">
                    <label for="waktu" class="block font-bold uppercase tracking-wider theme-heading mb-1.5 text-xs">
                        Waktu Pelaksanaan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="waktu" name="waktu" value="{{ old('waktu') }}" required placeholder="Contoh: 15:30 WIB"
                           class="w-full px-4 py-3 rounded-2xl border theme-border text-sm theme-heading focus:ring-2 focus:ring-[#1D4ED8] focus:outline-hidden transition placeholder:text-slate-400">
                </div>
                <div id="sectionSumber" class="hidden">
                    <label for="sumber" class="block font-bold uppercase tracking-wider theme-heading mb-1.5 text-xs">
                        Sumber / Penyelenggara
                    </label>
                    <input type="text" id="sumber" name="sumber" value="{{ old('sumber', 'Kalender Akademik Kampus') }}"
                           class="w-full px-4 py-3 rounded-2xl border theme-border text-sm theme-heading focus:ring-2 focus:ring-[#1D4ED8] focus:outline-hidden transition">
                </div>
            </div>

            <!-- 4. Tanggal Mulai & Tanggal Selesai -->
            @php
                $formatDmy = function (?string $raw): array {
                    $display = $raw ?? '';
                    $iso = '';
                    if ($raw && preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
                        $display = \Carbon\Carbon::createFromFormat('Y-m-d', $raw)->format('d/m/Y');
                        $iso = $raw;
                    } elseif ($raw && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $raw)) {
                        try {
                            $iso = \Carbon\Carbon::createFromFormat('d/m/Y', $raw)->format('Y-m-d');
                        } catch (\Throwable) {
                        }
                    }
                    return [$display, $iso];
                };
                [$mulaiDisplay, $mulaiIso] = $formatDmy(old('tanggal_mulai', $defaultDate));
                [$selesaiDisplay, $selesaiIso] = $formatDmy(old('tanggal_selesai'));
            @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_mulai" class="block font-bold uppercase tracking-wider theme-heading mb-1.5 text-xs">
                        Tanggal Mulai <span class="text-red-500">*</span>
                    </label>
                    <div class="date-input-wrap">
                        <input type="text" id="tanggal_mulai" name="tanggal_mulai" value="{{ $mulaiDisplay }}" required
                               placeholder="dd/mm/yyyy" inputmode="numeric" maxlength="10" pattern="\d{2}/\d{2}/\d{4}"
                               class="w-full px-4 py-3 date-input-field rounded-2xl border theme-border text-sm theme-heading focus:ring-2 focus:ring-[#1D4ED8] focus:outline-hidden transition placeholder:text-slate-400">
                        <button type="button" data-date-trigger="tanggal_mulai"
                                class="date-input-trigger text-slate-400 hover:text-[#1D4ED8] transition cursor-pointer"
                                title="Buka kalender">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </button>
                        <input type="date" id="tanggal_mulai_picker" value="{{ $mulaiIso }}" tabindex="-1" aria-hidden="true"
                               class="date-input-picker">
                    </div>
                </div>
                <div>
                    <label for="tanggal_selesai" class="block font-bold uppercase tracking-wider theme-heading mb-1.5 text-xs">
                        Tanggal Selesai (Opsional)
                    </label>
                    <div class="date-input-wrap">
                        <input type="text" id="tanggal_selesai" name="tanggal_selesai" value="{{ $selesaiDisplay }}"
                               placeholder="dd/mm/yyyy" inputmode="numeric" maxlength="10" pattern="\d{2}/\d{2}/\d{4}"
                               class="w-full px-4 py-3 date-input-field rounded-2xl border theme-border text-sm theme-heading focus:ring-2 focus:ring-[#1D4ED8] focus:outline-hidden transition placeholder:text-slate-400">
                        <button type="button" data-date-trigger="tanggal_selesai"
                                class="date-input-trigger text-slate-400 hover:text-[#1D4ED8] transition cursor-pointer"
                                title="Buka kalender">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </button>
                        <input type="date" id="tanggal_selesai_picker" value="{{ $selesaiIso }}" tabindex="-1" aria-hidden="true"
                               class="date-input-picker">
                    </div>
                </div>
            </div>

            <!-- 5. Lokasi & Koordinator (Koordinator Pelaksana Opsional) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="lokasi" class="block font-bold uppercase tracking-wider theme-heading mb-1.5 text-xs">
                        Lokasi / Tempat <span id="lokasiReq" class="text-red-500">*</span>
                    </label>
                    <input type="text" id="lokasi" name="lokasi" list="ruangAgendaList" value="{{ old('lokasi') }}" required placeholder="Ketik lokasi (mis. Ruang Sidang Utama Gedung TI)"
                           class="w-full px-4 py-3 rounded-2xl border theme-border text-sm theme-heading focus:ring-2 focus:ring-[#1D4ED8] focus:outline-hidden transition placeholder:text-slate-400">
                    <datalist id="ruangAgendaList">
                        @foreach($ruanganList as $r)
                            <option value="{{ $r->nama_ruangan }}"></option>
                        @endforeach
                        <option value="Daring / Online"></option>
                    </datalist>
                </div>
                <div id="sectionKoordinator">
                    <label for="koordinator" class="block font-bold uppercase tracking-wider theme-heading mb-1.5 text-xs">
                        Koordinator Pelaksana (Opsional)
                    </label>
                    <input type="text" id="koordinator" name="koordinator" value="{{ old('koordinator') }}" placeholder="Contoh: BEM Jurusan TI / Divisi Litbang (Opsional)"
                           class="w-full px-4 py-3 rounded-2xl border theme-border text-sm theme-heading focus:ring-2 focus:ring-[#1D4ED8] focus:outline-hidden transition placeholder:text-slate-400">
                </div>
            </div>

            <!-- 6. Metadata Badge Info Tambahan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="meta_label" class="block font-bold uppercase tracking-wider theme-heading mb-1.5 text-xs">
                        Label Info Tambahan (Opsional)
                    </label>
                    <input type="text" id="meta_label" name="meta_label" value="{{ old('meta_label') }}" placeholder="Contoh: Peserta / Fasilitas / Pembimbing / Kategori"
                           class="w-full px-4 py-3 rounded-2xl border theme-border text-sm theme-heading focus:ring-2 focus:ring-[#1D4ED8] focus:outline-hidden transition placeholder:text-slate-400">
                </div>
                <div>
                    <label for="meta_value" class="block font-bold uppercase tracking-wider theme-heading mb-1.5 text-xs">
                        Nilai Info Tambahan (Opsional)
                    </label>
                    <input type="text" id="meta_value" name="meta_value" value="{{ old('meta_value') }}" placeholder="Contoh: Delegasi SI-2A / E-Sertifikat & Modul"
                           class="w-full px-4 py-3 rounded-2xl border theme-border text-sm theme-heading focus:ring-2 focus:ring-[#1D4ED8] focus:outline-hidden transition placeholder:text-slate-400">
                </div>
            </div>

            <!-- 7. Deskripsi / Keterangan -->
            <div>
                <label for="deskripsi" class="block font-bold uppercase tracking-wider theme-heading mb-1.5 text-xs">
                    Deskripsi / Catatan Agenda (Opsional)
                </label>
                <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Tambahkan catatan singkat mengenai kegiatan ini..."
                          class="w-full px-4 py-3 rounded-2xl border theme-border text-sm theme-heading focus:ring-2 focus:ring-[#1D4ED8] focus:outline-hidden transition placeholder:text-slate-400">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Form Action Buttons Row -->
            <div class="flex items-center justify-end gap-3 pt-5 border-t theme-border">
                <a href="{{ route('agenda.index') }}" class="px-5 py-2.5 rounded-full text-xs font-semibold text-slate-600 hover:text-slate-800 transition">
                    Batal
                </a>
                <button type="submit" data-press data-magnetic class="px-6 py-2.5 rounded-full bg-[#1D4ED8] text-white text-xs font-semibold hover:bg-[#1E40AF] transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span id="submitText">Simpan Agenda Non-Akademik</span>
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
