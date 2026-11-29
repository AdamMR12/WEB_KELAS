@extends('layouts.app')

@section('title', $album ? 'Ubah Album' : 'Kelola Album')

@section('content')
<div>
    {{-- HERO STRIP (proporsi sama dengan Agenda & Jadwal) --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 mb-5">
        <div>
            <p class="text-[11px] font-semibold tracking-widest uppercase text-indigo-600 mb-0.5">MEMORI WALL · ADMIN</p>
            <h1 class="text-xl md:text-2xl font-bold text-[#0F172A] tracking-tight">
                {{ $album ? 'Ubah album' : 'Kelola album' }}
            </h1>
            <p class="text-[#475569] text-xs mt-0.5">
                {{ $album ? 'Perbarui nama dan tanggal acara.' : 'Rapi per acara, mudah ditemukan kembali.' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('album.index') }}"
               class="px-3.5 py-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-semibold transition flex items-center gap-1.5 shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                <span>Galeri</span>
            </a>

            @if (!$album)
                <a href="{{ route('laporan.index') }}"
                   class="px-3.5 py-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-semibold transition shadow-xs">
                    Moderasi
                </a>
                <a href="#create-form"
                   class="px-4 py-2 rounded-full bg-indigo-600 text-white text-xs md:text-sm font-semibold hover:bg-indigo-700 transition shadow-xs flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Buat album</span>
                </a>
            @endif
        </div>
    </div>

    @include('memori._flash')

    {{-- MAIN WHITE CARD --}}
    <div class="bg-white rounded-3xl p-5 md:p-7 shadow-sm border border-gray-200 overflow-hidden">

        {{-- Admin area notice --}}
        <div class="mb-6 rounded-2xl border border-indigo-100 bg-indigo-50/70 px-5 py-3.5 text-sm text-indigo-900">
            <span class="font-semibold uppercase tracking-wide text-xs text-indigo-600">AREA ADMIN</span>
            <span class="mx-1.5 text-indigo-300">·</span>
            <span>Hanya admin yang dapat membuat atau menghapus album.</span>
        </div>

        @if ($album)
            {{-- Edit form --}}
            <div class="rounded-2xl border border-gray-200 bg-gray-50/40 p-6 max-w-xl">
                <form method="POST" action="{{ route('album.update', $album) }}" class="space-y-5">
                    @csrf @method('PUT')

                    <div>
                        <label for="nama_album" class="block text-sm font-medium text-gray-700 mb-1.5">Nama album</label>
                        <input id="nama_album" name="nama_album" type="text" required maxlength="150"
                               value="{{ old('nama_album', $album->nama_album) }}"
                               class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @error('nama_album') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="tgl_acara" class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal acara</label>
                        <input id="tgl_acara" name="tgl_acara" type="date" required
                               value="{{ old('tgl_acara', $album ? \Illuminate\Support\Carbon::parse($album->tgl_acara)->toDateString() : '') }}"
                               class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @error('tgl_acara') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex gap-3 pt-2">
                        <a href="{{ route('album.show', $album) }}"
                           class="flex-1 rounded-full border border-gray-300 bg-white py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                            Batal
                        </a>
                        <button class="flex-1 rounded-full bg-indigo-600 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition cursor-pointer">
                            Simpan perubahan
                        </button>
                    </div>
                </form>
            </div>
        @else
            {{-- Album list (admin view) --}}
            @php $allAlbums = \App\Models\Album::withCount(['media as media_count' => fn($q) => $q->where('disembunyikan', false)])->orderByDesc('tgl_acara')->get(); @endphp
            @if ($allAlbums->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 p-14 text-center">
                    <p class="text-gray-500 text-sm">Belum ada album. Isi formulir di bawah untuk memulai.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($allAlbums as $i => $a)
                        <div class="flex flex-wrap items-center gap-4 rounded-2xl border border-gray-200 bg-white px-5 py-4 shadow-xs hover:shadow-sm transition">
                            <span class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-700 font-bold text-sm flex items-center justify-center shrink-0">
                                {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-900 truncate">{{ $a->nama_album }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    {{ $a->media_count }} media ·
                                    Diperbarui {{ \Illuminate\Support\Carbon::parse($a->updated_at)->translatedFormat('d M Y') }}
                                </p>
                            </div>
                            <div class="flex gap-2 shrink-0">
                                <a href="{{ route('album.show', $a) }}"
                                   class="rounded-full border border-gray-300 px-4 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                                    Lihat album
                                </a>
                                <form method="POST" action="{{ route('album.destroy', $a) }}"
                                      onsubmit="return confirm('Hapus album « {{ $a->nama_album }} » beserta {{ $a->media_count }} media? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button class="rounded-full border border-rose-200 bg-rose-50 px-4 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition cursor-pointer">
                                        Hapus album
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Create form (bottom of white card) --}}
            <div class="mt-8 pt-6 border-t border-gray-200" id="create-form">
                <div class="rounded-2xl border border-gray-200 bg-gray-50/40 p-6 max-w-xl">
                    <h2 class="text-base font-semibold text-gray-900 mb-4">Buat album baru</h2>
                    <form method="POST" action="{{ route('album.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="nama_album_new" class="block text-sm font-medium text-gray-700 mb-1.5">Nama album</label>
                            <input id="nama_album_new" name="nama_album" type="text" required maxlength="150"
                                   value="{{ old('nama_album') }}" placeholder="Misal: Makrab 2026"
                                   class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            @error('nama_album') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="tgl_acara_new" class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal acara</label>
                            <input id="tgl_acara_new" name="tgl_acara" type="date" required
                                   value="{{ old('tgl_acara') }}"
                                   class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            @error('tgl_acara') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <button class="w-full rounded-full bg-indigo-600 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition cursor-pointer">
                            Buat album
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
