@extends('layouts.app')

@section('title', 'Galeri Kenangan')

@section('content')
@php
    $isAdmin = auth()->user()->level === \App\Models\User::LEVEL_ADMIN;
    $activeAlbum = request('album');
@endphp

<div>
    {{-- HERO STRIP (proporsi sama dengan Agenda & Jadwal) --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 mb-5">
        <div>
            <p class="text-[11px] font-semibold tracking-widest uppercase text-[#1D4ED8] mb-0.5">MEMORI WALL · SI 2A</p>
            <h1 class="text-xl md:text-2xl font-bold text-[#0F172A] tracking-tight">
                Galeri Kenangan
            </h1>
            <p class="text-[#475569] text-xs mt-0.5">
                Foto, video, dan cerita yang layak disimpan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-4 md:gap-5">
            <div class="text-right hidden sm:block">
                <span class="block text-[10px] md:text-[11px] font-semibold tracking-wider text-[#475569] uppercase">TOTAL ALBUM</span>
                <span class="text-lg md:text-xl font-bold text-[#0F172A]">{{ $albums->total() }} Album</span>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('pesan.index') }}"
                   class="px-3.5 py-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-semibold transition flex items-center gap-1.5 shadow-xs">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                    <span>Papan Pesan</span>
                </a>

                @if ($isAdmin)
                    <a href="{{ route('album.create') }}"
                       class="px-3.5 py-2 rounded-full bg-[#DBEAFE] hover:bg-[#BFDBFE] text-[#1E3A8A] text-xs font-semibold transition flex items-center gap-1.5">
                        <span>Kelola Album</span>
                    </a>
                    <a href="{{ route('laporan.index') }}"
                       class="px-3.5 py-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-semibold transition flex items-center gap-1.5">
                        <span>Moderasi</span>
                    </a>
                @endif

                <button type="button"
                        onclick="document.getElementById('upload-modal').classList.remove('hidden')"
                        class="px-4 py-2 rounded-full bg-[#1D4ED8] text-white text-xs md:text-sm font-semibold hover:bg-[#1E40AF] transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Unggah media</span>
                </button>
            </div>
        </div>
    </div>

    @include('memori._flash')

    {{-- MAIN WHITE CARD (proporsi sama persis dengan Agenda/Jadwal) --}}
    <div class="bg-white rounded-3xl p-5 md:p-7 shadow-sm border border-gray-200 overflow-hidden">

        {{-- FILTER CHIPS BAR --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-4 mb-5 border-b border-gray-200">
            <a href="{{ route('album.index') }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition
                      {{ !$activeAlbum ? 'bg-[#1D4ED8] text-white shadow-xs' : 'bg-transparent border border-gray-200 text-slate-700 hover:bg-slate-50' }}">
                Semua Album ({{ $albums->total() }})
            </a>
            @foreach ($albums as $a)
                <a href="{{ route('album.index', ['album' => $a->id_album]) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition
                          {{ (string)$activeAlbum === (string)$a->id_album ? 'bg-[#1D4ED8] text-white shadow-xs' : 'bg-transparent border border-gray-200 text-slate-700 hover:bg-slate-50' }}">
                    {{ $a->nama_album }} ({{ $a->media_count }})
                </a>
            @endforeach
        </div>

        {{-- ALBUM / MEDIA GRID --}}
        @if ($activeAlbum)
            @php $selectedAlbum = $albums->firstWhere('id_album', (int)$activeAlbum); @endphp
            @if ($selectedAlbum)
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($selectedAlbum->media()->visible()->with('pengunggah')->orderByDesc('id_media')->get() as $item)
                        <a href="{{ route('album.show', $selectedAlbum) }}"
                           class="group rounded-none border border-gray-200 bg-white p-2.5 shadow-sm hover:shadow-md transition">
                            <div class="relative aspect-video rounded-none bg-gray-100 overflow-hidden ring-1 ring-gray-900/5">
                                @if ($item->isVideo())
                                    <video src="{{ Storage::disk('public')->url($item->file_path) }}"
                                           muted playsinline preload="metadata"
                                           class="h-full w-full object-cover bg-black"></video>
                                    <span class="absolute top-2.5 right-2.5 rounded-full bg-black/60 px-2.5 py-0.5 text-[10px] font-semibold text-white">Video</span>
                                @else
                                    <img src="{{ Storage::disk('public')->url($item->file_path) }}"
                                         alt="{{ $item->caption ?? $selectedAlbum->nama_album }}"
                                         loading="lazy"
                                         class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                @endif
                            </div>
                            <div class="px-1.5 pt-3 pb-1.5">
                                <h2 class="font-semibold text-gray-900">{{ $item->caption ?: $selectedAlbum->nama_album }}</h2>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $selectedAlbum->nama_album }} · {{ $item->pengunggah?->name ?? 'Anonim' }} ·
                                    {{ \Illuminate\Support\Carbon::parse($item->created_at)->diffForHumans() }}
                                </p>
                            </div>
                        </a>
                    @empty
                        <p class="col-span-full rounded-2xl border border-dashed border-gray-300 p-12 text-center text-sm text-gray-500">
                            Belum ada foto di album ini.
                        </p>
                    @endforelse
                </div>
            @endif
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($albums as $album)
                    <a href="{{ route('album.show', $album) }}"
                       class="group rounded-none border border-gray-200 bg-white p-2.5 shadow-sm hover:shadow-md transition">
                        <div class="relative aspect-video rounded-none bg-gray-100 overflow-hidden ring-1 ring-gray-900/5">
                            @if ($album->cover)
                                @if ($album->cover->isVideo())
                                    <video src="{{ Storage::disk('public')->url($album->cover->file_path) }}"
                                           muted playsinline preload="metadata"
                                           class="h-full w-full object-cover bg-black"></video>
                                    <span class="absolute top-2.5 right-2.5 rounded-full bg-black/60 px-2.5 py-0.5 text-[10px] font-semibold text-white">Video</span>
                                @else
                                    <img src="{{ Storage::disk('public')->url($album->cover->file_path) }}"
                                         alt="{{ $album->nama_album }}"
                                         loading="lazy"
                                         class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                @endif
                            @else
                                <div class="flex h-full items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="px-1.5 pt-3 pb-1.5">
                            <h2 class="font-semibold text-gray-900">{{ $album->nama_album }}</h2>
                            <p class="mt-1 text-xs text-gray-500">
                                {{ \Illuminate\Support\Carbon::parse($album->tgl_acara)->translatedFormat('d F Y') }}
                                · {{ $album->media_count }} media
                            </p>
                        </div>
                    </a>
                @empty
                    <p class="col-span-full rounded-2xl border border-dashed border-gray-300 p-12 text-center text-sm text-gray-500">
                        Belum ada album.
                    </p>
                @endforelse
            </div>

            <div class="mt-6">{{ $albums->links() }}</div>
        @endif
    </div>
</div>

{{-- Upload Modal --}}
<div id="upload-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Unggah kenangan</h2>
            <button type="button" onclick="document.getElementById('upload-modal').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </div>
        @if ($albums->isNotEmpty())
            <form method="POST" action="{{ route('media.store', $albums->first()) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="album_tujuan" class="block text-sm font-medium text-gray-700 mb-1">Album tujuan</label>
                    <select id="album_tujuan" name="_album_id"
                            onchange="this.form.action = '{{ url('/album') }}/' + this.value + '/media'"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]">
                        @foreach ($albums as $a)
                            <option value="{{ $a->id_album }}">{{ $a->nama_album }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="modal_foto" class="block text-sm font-medium text-gray-700 mb-1">Foto / Video (maks. 10, 25 MB per file)</label>
                    <input id="modal_foto" name="foto[]" type="file" multiple required accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime"
                           class="w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-[#DBEAFE] file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-[#1E3A8A] hover:file:bg-[#BFDBFE]">
                </div>
                <div>
                    <label for="modal_caption" class="block text-sm font-medium text-gray-700 mb-1">Caption (opsional)</label>
                    <input id="modal_caption" name="caption" type="text" maxlength="255" placeholder="Ceritakan momennya..."
                           class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('upload-modal').classList.add('hidden')"
                            class="flex-1 rounded-xl border border-gray-300 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition cursor-pointer">
                        Batal
                    </button>
                    <button class="flex-1 rounded-xl bg-[#1D4ED8] py-2.5 text-sm font-semibold text-white hover:bg-[#1E40AF] transition cursor-pointer">
                        Unggah
                    </button>
                </div>
            </form>
        @else
            <p class="text-sm text-gray-500">Belum ada album. Buat album terlebih dahulu.</p>
        @endif
    </div>
</div>
@endsection
