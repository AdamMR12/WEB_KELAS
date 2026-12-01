@extends('layouts.app')

@section('title', $album->nama_album)

@section('content')
@php
    $me = auth()->user();
    $isAdmin = $me->level === \App\Models\User::LEVEL_ADMIN;
@endphp

<div>
    {{-- HERO STRIP (proporsi sama dengan Agenda & Jadwal) --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 mb-5">
        <div>
            <p class="text-[11px] font-semibold tracking-widest uppercase text-[#1D4ED8] mb-0.5">CERITA KELAS SI 2A</p>
            <h1 class="text-xl md:text-2xl font-bold text-[#0F172A] tracking-tight">{{ $album->nama_album }}</h1>
            <p class="text-[#475569] text-xs mt-0.5">
                Dokumentasi kelas · {{ \Illuminate\Support\Carbon::parse($album->tgl_acara)->translatedFormat('d F Y') }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 md:gap-3">
            <div class="text-right hidden sm:block mr-2">
                <span class="block text-[10px] md:text-[11px] font-semibold tracking-wider text-[#475569] uppercase">TOTAL MEDIA</span>
                <span class="text-lg md:text-xl font-bold text-[#0F172A]">{{ $media->total() }} Media</span>
            </div>

            <a href="{{ route('album.index') }}"
               class="px-3.5 py-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-semibold transition flex items-center gap-1.5 shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                <span>Kembali ke Galeri</span>
            </a>

            @if ($isAdmin)
                <a href="{{ route('album.edit', $album) }}"
                   class="px-3.5 py-2 rounded-full bg-[#DBEAFE] hover:bg-[#BFDBFE] text-[#1E3A8A] text-xs font-semibold transition">
                    Ubah Album
                </a>
                <form method="POST" action="{{ route('album.destroy', $album) }}"
                      onsubmit="return confirm('Hapus album « {{ $album->nama_album }} » beserta seluruh fotonya? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf @method('DELETE')
                    <button class="px-3.5 py-2 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition cursor-pointer">
                        Hapus Album
                    </button>
                </form>
            @endif
        </div>
    </div>

    @include('memori._flash')

    {{-- MAIN WHITE CARD --}}
    <div class="bg-white rounded-3xl p-5 md:p-7 shadow-sm border border-gray-200 overflow-hidden">

        {{-- Upload form bar --}}
        <div class="pb-5 mb-6 border-b border-gray-200">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#1D4ED8] mb-3">Unggah kenangan baru</h2>
            <form method="POST" action="{{ route('media.store', $album) }}" enctype="multipart/form-data"
                  class="grid gap-3 sm:grid-cols-[1fr_1fr_auto] sm:items-end rounded-2xl border border-[#BFDBFE] bg-[#DBEAFE]/40 p-4">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-600" for="foto">Foto / Video (maks. 10, 25 MB per file)</label>
                    <input id="foto" name="foto[]" type="file" multiple required accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime"
                           class="w-full text-xs text-gray-600 file:mr-3 file:rounded-full file:border-0 file:bg-white file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#1E3A8A] hover:file:bg-[#DBEAFE]">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-600" for="caption">Caption (opsional)</label>
                    <input id="caption" name="caption" type="text" maxlength="255" placeholder="Ceritakan momennya..."
                           class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]">
                </div>
                <button class="rounded-full bg-[#1D4ED8] px-5 py-2.5 text-xs md:text-sm font-semibold text-white hover:bg-[#1E40AF] transition whitespace-nowrap shadow-xs cursor-pointer">
                    + Unggah
                </button>
            </form>
        </div>

        {{-- Media masonry grid --}}
        @if ($media->isEmpty())
            <div class="rounded-2xl border border-dashed border-gray-300 p-14 text-center">
                <svg class="mx-auto w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                </svg>
                <p class="text-gray-500 text-sm">Belum ada foto di album ini.</p>
                <p class="text-gray-400 text-xs mt-1">Jadilah yang pertama mengunggah kenangan.</p>
            </div>
        @else
            <div class="columns-2 gap-4 md:columns-3 lg:columns-4">
                @foreach ($media as $item)
                    @php $boleh = $isAdmin || $item->id_pengguna === $me->id; @endphp
                    <figure class="mb-4 break-inside-avoid rounded-none border border-gray-200 bg-white p-2.5 shadow-sm group hover:shadow-md transition">
                        <div class="overflow-hidden rounded-none bg-gray-100 ring-1 ring-gray-900/5">
                            @if ($item->isVideo())
                                <video src="{{ Storage::disk('public')->url($item->file_path) }}"
                                       controls playsinline preload="metadata"
                                       class="w-full max-h-96 bg-black object-contain"></video>
                            @else
                                <button type="button"
                                        onclick="openLightbox('{{ Storage::disk('public')->url($item->file_path) }}', '{{ addslashes($item->caption ?? $album->nama_album) }}')"
                                        class="block w-full text-left cursor-pointer">
                                    <img src="{{ Storage::disk('public')->url($item->file_path) }}"
                                         alt="{{ $item->caption ?? $album->nama_album }}"
                                         loading="lazy"
                                         class="w-full object-cover group-hover:brightness-95 transition duration-200">
                                </button>
                            @endif
                        </div>

                        <figcaption class="px-1.5 pt-3 pb-1 space-y-2 text-sm">
                            @if ($item->caption)
                                <p class="font-medium text-gray-800 text-sm leading-snug">{{ $item->caption }}</p>
                            @endif
                            <p class="text-xs text-gray-500">
                                oleh <span class="font-medium text-gray-700">{{ $item->pengunggah?->name ?? 'Tidak diketahui' }}</span>
                            </p>

                            <div class="flex flex-wrap gap-x-3 gap-y-1 text-xs pt-2 border-t border-gray-100">
                                @if ($boleh)
                                    <details class="group/edit">
                                        <summary class="cursor-pointer font-medium text-[#1D4ED8] hover:text-[#1E40AF] list-none">Ubah</summary>
                                        <form method="POST" action="{{ route('media.update', $item) }}" class="mt-2 flex gap-1">
                                            @csrf @method('PUT')
                                            <input name="caption" value="{{ $item->caption }}" maxlength="255" placeholder="Caption baru"
                                                   class="min-w-0 flex-1 rounded-lg border border-gray-300 px-2 py-1 text-xs focus:border-[#1D4ED8] focus:outline-none">
                                            <button class="rounded-lg bg-[#1D4ED8] px-2 py-1 text-white text-xs font-medium cursor-pointer">OK</button>
                                        </form>
                                    </details>
                                    <form method="POST" action="{{ route('media.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus foto ini secara permanen?')">
                                        @csrf @method('DELETE')
                                        <button class="font-medium text-rose-600 hover:text-rose-700 hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                @endif

                                @if ($item->id_pengguna !== $me->id)
                                    @if (in_array($item->id_media, $dilaporkan, true))
                                        <span class="text-gray-400 italic">Sudah dilaporkan</span>
                                    @else
                                        <details>
                                            <summary class="cursor-pointer font-medium text-gray-500 hover:text-gray-700 list-none">Laporkan</summary>
                                            <form method="POST" action="{{ route('laporan.store') }}" class="mt-2 space-y-1">
                                                @csrf
                                                <input type="hidden" name="tipe" value="media">
                                                <input type="hidden" name="id" value="{{ $item->id_media }}">
                                                <textarea name="alasan" required maxlength="500" rows="2"
                                                          placeholder="Alasan pelaporan..."
                                                          class="w-full rounded-lg border border-gray-300 px-2 py-1 text-xs focus:border-[#1D4ED8] focus:outline-none"></textarea>
                                                <button class="rounded-lg bg-gray-700 px-2.5 py-1 text-white text-xs font-medium hover:bg-gray-800 cursor-pointer">Kirim laporan</button>
                                            </form>
                                        </details>
                                    @endif
                                @endif
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            <div class="mt-6">{{ $media->links() }}</div>
        @endif
    </div>
</div>

{{-- Lightbox --}}
<div id="lightbox" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/90 px-4"
     onclick="closeLightbox()">
    <button class="absolute top-4 right-4 text-white/70 hover:text-white cursor-pointer" onclick="closeLightbox()">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
    </button>
    <div onclick="event.stopPropagation()" class="max-w-4xl w-full flex flex-col items-center">
        <div class="bg-white p-2.5 sm:p-3 rounded-none shadow-2xl">
            <img id="lightbox-img" src="" alt="" class="max-h-[78vh] w-auto object-contain rounded-none">
        </div>
        <p id="lightbox-caption" class="mt-3 text-center text-sm text-white/80"></p>
    </div>
</div>
<script>
function openLightbox(src, caption) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-caption').textContent = caption;
    document.getElementById('lightbox').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightbox').classList.add('hidden');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>
@endsection
