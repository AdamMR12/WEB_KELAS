@extends('layouts.app')

@section('title', 'Papan Pesan')

@section('content')
@php
    $me = auth()->user();
    $isAdmin = $me->level === \App\Models\User::LEVEL_ADMIN;
    $cardThemes = [
        'bg-amber-50/80 border-amber-200/70',
        'bg-[#DBEAFE]/50 border-[#BFDBFE]',
        'bg-sky-50/70 border-sky-200/70',
    ];
    $labelThemes = [
        'text-amber-700',
        'text-[#1E3A8A]',
        'text-sky-700',
    ];
@endphp

<div>
    {{-- HERO STRIP (proporsi sama dengan Agenda & Jadwal) --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 mb-5">
        <div>
            <p class="text-[11px] font-semibold tracking-widest uppercase text-[#1D4ED8] mb-0.5">MEMORI WALL · SI 2A</p>
            <h1 class="text-xl md:text-2xl font-bold text-[#0F172A] tracking-tight">Papan pesan</h1>
            <p class="text-[#475569] text-xs mt-0.5">Sedikit apresiasi, banyak arti. Tulis yang baik-baik, ya.</p>
        </div>

        <div class="flex flex-wrap items-center gap-4 md:gap-5">
            <div class="text-right hidden sm:block">
                <span class="block text-[10px] md:text-[11px] font-semibold tracking-wider text-[#475569] uppercase">TOTAL PESAN</span>
                <span class="text-lg md:text-xl font-bold text-[#0F172A]">{{ $pesan->total() }} Pesan</span>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('album.index') }}"
                   class="px-3.5 py-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-semibold transition flex items-center gap-1.5 shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                    <span>Galeri</span>
                </a>

                <button type="button"
                        onclick="document.getElementById('pesan-modal').classList.remove('hidden')"
                        class="px-4 py-2 rounded-full bg-[#1D4ED8] text-white text-xs md:text-sm font-semibold hover:bg-[#1E40AF] transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Tulis pesan</span>
                </button>
            </div>
        </div>
    </div>

    @include('memori._flash')

    {{-- MAIN WHITE CARD --}}
    <div class="bg-white rounded-3xl p-5 md:p-7 shadow-sm border border-gray-200 overflow-hidden">

        {{-- Privacy & Safety Banner --}}
        <div class="mb-5 rounded-2xl border border-[#BFDBFE] bg-[#DBEAFE]/50 px-5 py-4">
            <p class="text-sm font-semibold text-[#1E3A8A]">Cerita boleh anonim. Rasa hormat tetap nomor satu.</p>
            <p class="mt-0.5 text-xs text-[#1E3A8A]">Jaga privasi dan laporkan pesan yang membuatmu tidak nyaman.</p>
        </div>

        {{-- Filter Chips --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-4 mb-5 border-b border-gray-200">
            <a href="{{ route('pesan.index') }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition
                      {{ $filter !== 'untuk_saya' ? 'bg-[#1D4ED8] text-white shadow-xs' : 'bg-transparent border border-gray-200 text-slate-700 hover:bg-slate-50' }}">
                Semua Pesan
            </a>
            <a href="{{ route('pesan.index', ['filter' => 'untuk_saya']) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition flex items-center gap-1.5
                      {{ $filter === 'untuk_saya' ? 'bg-[#1D4ED8] text-white shadow-xs' : 'bg-transparent border border-gray-200 text-slate-700 hover:bg-slate-50' }}">
                <span>Untuk Kamu</span>
                @if ($taggedCount > 0)
                    <span class="rounded-full px-1.5 py-0.5 text-[10px] font-bold {{ $filter === 'untuk_saya' ? 'bg-white/20 text-white' : 'bg-[#DBEAFE] text-[#1E3A8A]' }}">
                        {{ $taggedCount }}
                    </span>
                @endif
            </a>
        </div>

        {{-- Message Cards Grid --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($pesan as $i => $p)
                @php
                    $themeIdx = $i % count($cardThemes);
                    $canDelete = $isAdmin || ($p->id_pengguna !== null && $p->id_pengguna === $me->id);
                    $isTaggedMe = ($p->id_tertuju !== null && $p->id_tertuju === $me->id);
                @endphp
                <article class="flex flex-col justify-between rounded-3xl p-5 transition {{ $isTaggedMe ? 'bg-[#DBEAFE]/80 border-2 border-[#1D4ED8] shadow-md ring-2 ring-[#1D4ED8]/15' : 'border shadow-xs hover:shadow-sm ' . $cardThemes[$themeIdx] }}">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider {{ $isTaggedMe ? 'text-[#1E3A8A]' : $labelThemes[$themeIdx] }}">
                                {{ $p->anonim ? 'PESAN ANONIM' : 'APRESIASI KELAS' }}
                            </p>

                            @if ($isTaggedMe)
                                <span class="inline-flex items-center gap-1 rounded-full bg-[#1D4ED8] px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-white uppercase shadow-xs">
                                    ✨ Untuk Kamu
                                </span>
                            @elseif ($p->tertuju)
                                <span class="inline-flex items-center rounded-full bg-white/80 border border-gray-200 px-2.5 py-0.5 text-[11px] font-semibold text-[#1E3A8A]">
                                    {{ '@' . $p->tertuju->name }}
                                </span>
                            @endif
                        </div>
                        <p class="whitespace-pre-line text-base font-medium text-gray-900 leading-relaxed">{{ $p->isi_pesan }}</p>
                    </div>

                    <div class="mt-5 pt-3 border-t border-black/5">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500">
                            <span>
                                <span class="font-medium text-gray-700">{{ $p->anonim ? 'Anonim' : ($p->pengirim?->name ?? 'Pengguna') }}</span>
                                · {{ \Illuminate\Support\Carbon::parse($p->tgl_buat)->diffForHumans() }}
                            </span>

                            <div class="flex items-center gap-3">
                                @if ($canDelete)
                                    <form method="POST" action="{{ route('pesan.destroy', $p) }}"
                                          onsubmit="return confirm('Hapus pesan ini secara permanen?')">
                                        @csrf @method('DELETE')
                                        <button class="font-medium text-rose-600 hover:text-rose-700 hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                @endif

                                @if ($p->id_pengguna !== $me->id)
                                    @if (in_array($p->id_pesan, $dilaporkan, true))
                                        <span class="italic text-gray-400">Sudah dilaporkan</span>
                                    @else
                                        <button type="button"
                                                onclick="openReportModal('pesan', {{ $p->id_pesan }}, {{ Js::from(\Illuminate\Support\Str::limit($p->isi_pesan, 120)) }})"
                                                class="font-medium text-gray-500 hover:text-[#1E40AF] hover:underline cursor-pointer">
                                            Laporkan
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-gray-300 p-14 text-center">
                    <p class="text-sm font-medium text-gray-600">Belum ada pesan di papan apresiasi.</p>
                    <p class="mt-1 text-xs text-gray-400">Mulai kirim pesan pertama untuk teman-teman kelas.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $pesan->links() }}</div>
    </div>
</div>

{{-- Modal Tulis Pesan --}}
<div id="pesan-modal" class="{{ $errors->hasAny(['isi_pesan', 'id_tertuju']) ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Tulis pesan</h2>
                <p class="text-xs text-gray-500 mt-0.5">Beri apresiasi atau kirim ucapan untuk teman.</p>
            </div>
            <button type="button" onclick="document.getElementById('pesan-modal').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('pesan.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="id_tertuju" class="block text-sm font-medium text-gray-700 mb-1.5">Tag teman <span class="text-xs font-normal text-gray-400">(opsional)</span></label>
                <select id="id_tertuju" name="id_tertuju"
                        class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]">
                    <option value="">-- Umum (tidak tag siapa pun) --</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" @selected(old('id_tertuju') == $u->id)>
                            {{ '@' . $u->name }}
                        </option>
                    @endforeach
                </select>
                @error('id_tertuju') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="isi_pesan" class="block text-sm font-medium text-gray-700 mb-1.5">Pesanmu</label>
                <textarea id="isi_pesan" name="isi_pesan" required maxlength="500" rows="4"
                          placeholder="Terima kasih sudah jadi bagian terbaik semester ini!"
                          class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]">{{ old('isi_pesan') }}</textarea>
                @error('isi_pesan') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer select-none">
                <input type="checkbox" id="anonim-checkbox" name="anonim" value="1" @checked(old('anonim'))
                       onchange="handleAnonimToggle(this)"
                       class="rounded border-gray-300 text-[#1D4ED8] focus:ring-[#1D4ED8]">
                <span>Kirim sebagai anonim</span>
            </label>

            <div class="flex gap-3 pt-1">
                <button type="button" onclick="document.getElementById('pesan-modal').classList.add('hidden')"
                        class="flex-1 rounded-xl border border-gray-300 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition cursor-pointer">
                    Batal
                </button>
                <button class="flex-1 rounded-xl bg-[#1D4ED8] py-2.5 text-sm font-semibold text-white hover:bg-[#1E40AF] transition cursor-pointer">
                    Kirim pesan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Laporkan Konten --}}
<div id="report-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Laporkan konten</h2>
                <p class="text-xs text-gray-500 mt-0.5">Bantu kami menjaga ruang kelas tetap nyaman.</p>
            </div>
            <button type="button" onclick="document.getElementById('report-modal').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('laporan.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="tipe" id="report-tipe" value="pesan">
            <input type="hidden" name="id" id="report-id" value="">

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Konten yang dilaporkan</label>
                <div id="report-preview" class="rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-700"></div>
            </div>

            <div>
                <label for="report-alasan" class="block text-sm font-medium text-gray-700 mb-1.5">Alasan laporan</label>
                <textarea id="report-alasan" name="alasan" required maxlength="500" rows="3"
                          placeholder="Jelaskan alasan pelaporan (misal: pesan berulang atau spam)..."
                          class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]"></textarea>
            </div>

            <p class="text-xs text-gray-500 leading-relaxed">
                Laporan akan diteruskan ke admin kelas. Identitas pelapor tidak ditampilkan ke anggota lain.
            </p>

            <div class="flex gap-3 pt-1">
                <button type="button" onclick="document.getElementById('report-modal').classList.add('hidden')"
                        class="flex-1 rounded-xl border border-gray-300 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition cursor-pointer">
                    Batal
                </button>
                <button class="flex-1 rounded-xl bg-[#1D4ED8] py-2.5 text-sm font-semibold text-white hover:bg-[#1E40AF] transition cursor-pointer">
                    Kirim laporan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Peraturan Penggunaan Anonim --}}
<div id="anonim-rules-modal" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-black/60 px-4" onclick="cancelAnonimRules()">
    <div onclick="event.stopPropagation()" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-[#BFDBFE]">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#DBEAFE] text-[#1D4ED8] text-base">
                    🛡️
                </span>
                <div>
                    <h3 class="text-base font-bold text-[#0F172A]">Peraturan Pesan Anonim</h3>
                    <p class="text-xs text-[#475569]">Harap dibaca sebelum mengirim secara anonim.</p>
                </div>
            </div>
            <button type="button" onclick="cancelAnonimRules()" aria-label="Tutup"
                    class="text-gray-400 hover:text-gray-600 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <ul class="space-y-2.5 rounded-xl border border-[#BFDBFE] bg-[#DBEAFE]/35 p-4 text-xs text-[#0F172A] leading-relaxed mb-5">
            <li class="flex items-start gap-2">
                <span class="font-bold text-[#1D4ED8]">1.</span>
                <span>Dilarang mengirim ujaran kebencian, penghinaan, SARA, atau perundungan (<em>bullying</em>).</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="font-bold text-[#1D4ED8]">2.</span>
                <span>Jaga privasi teman kelas — tidak diperbolehkan menyebarkan data pribadi, rahasia, atau fitnah.</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="font-bold text-[#1D4ED8]">3.</span>
                <span>Gunakan fitur anonim untuk apresiasi, ucapan semangat, atau masukan yang sopan dan membangun.</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="font-bold text-[#1D4ED8]">4.</span>
                <span>Pesan yang melanggar dapat dilaporkan oleh anggota kelas dan disembunyikan oleh admin.</span>
            </li>
        </ul>

        <div class="flex gap-3">
            <button type="button" onclick="cancelAnonimRules()"
                    class="flex-1 rounded-xl border border-gray-300 py-2.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition cursor-pointer">
                Batal
            </button>
            <button type="button" onclick="acceptAnonimRules()"
                    class="flex-1 rounded-xl bg-[#1D4ED8] py-2.5 text-xs sm:text-sm font-semibold text-white hover:bg-[#1E40AF] transition cursor-pointer">
                Saya Setuju
            </button>
        </div>
    </div>
</div>

<script>
function openReportModal(tipe, id, preview) {
    document.getElementById('report-tipe').value = tipe;
    document.getElementById('report-id').value = id;
    document.getElementById('report-preview').textContent = preview;
    document.getElementById('report-alasan').value = '';
    document.getElementById('report-modal').classList.remove('hidden');
}

function handleAnonimToggle(checkbox) {
    if (checkbox.checked) {
        document.getElementById('anonim-rules-modal').classList.remove('hidden');
    }
}

function acceptAnonimRules() {
    document.getElementById('anonim-checkbox').checked = true;
    document.getElementById('anonim-rules-modal').classList.add('hidden');
}

function cancelAnonimRules() {
    document.getElementById('anonim-checkbox').checked = false;
    document.getElementById('anonim-rules-modal').classList.add('hidden');
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        const rulesModal = document.getElementById('anonim-rules-modal');
        if (rulesModal && !rulesModal.classList.contains('hidden')) {
            cancelAnonimRules();
        }
    }
});
</script>
@endsection
