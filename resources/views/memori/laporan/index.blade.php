@extends('layouts.app')

@section('title', 'Moderasi Konten')

@section('content')
<div>
    {{-- HERO STRIP (proporsi sama dengan Agenda & Jadwal) --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 mb-5">
        <div>
            <p class="text-[11px] font-semibold tracking-widest uppercase text-indigo-600 mb-0.5">MEMORI WALL · ADMIN</p>
            <h1 class="text-xl md:text-2xl font-bold text-[#0F172A] tracking-tight">Moderasi konten</h1>
            <p class="text-[#475569] text-xs mt-0.5">Bantu jaga ruang kelas tetap aman dan nyaman.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('album.index') }}"
               class="px-3.5 py-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-semibold transition flex items-center gap-1.5 shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                <span>Galeri</span>
            </a>

            <a href="{{ route('album.create') }}"
               class="px-4 py-2 rounded-full bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold transition">
                Kelola Album &rarr;
            </a>
        </div>
    </div>

    @include('memori._flash')

    {{-- MAIN WHITE CARD --}}
    <div class="bg-white rounded-3xl p-5 md:p-7 shadow-sm border border-gray-200 overflow-hidden">

        {{-- Admin Area Notice --}}
        <div class="mb-5 rounded-2xl border border-indigo-100 bg-indigo-50/70 px-5 py-3.5 text-sm text-indigo-900">
            <span class="font-semibold uppercase tracking-wide text-xs text-indigo-600">AREA ADMIN</span>
            <span class="mx-1.5 text-indigo-300">·</span>
            <span>Hanya admin yang dapat mengambil tindakan.</span>
        </div>

        {{-- Status Tabs --}}
        <nav class="flex items-center gap-2 overflow-x-auto pb-4 mb-5 border-b border-gray-200">
            @foreach (['menunggu' => 'Menunggu', 'ditindak' => 'Ditindak', 'ditolak' => 'Diabaikan'] as $key => $label)
                <a href="{{ route('laporan.index', ['status' => $key]) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition
                          {{ $status === $key ? 'bg-indigo-600 text-white shadow-xs' : 'bg-transparent border border-gray-200 text-slate-700 hover:bg-slate-50' }}">
                    {{ $label }} ({{ $jumlah[$key] ?? 0 }})
                </a>
            @endforeach
        </nav>

        {{-- Queue Header --}}
        <div class="mb-4">
            <h2 class="text-base font-bold text-gray-900">Antrean laporan</h2>
            <p class="text-xs text-gray-500 mt-0.5">Tinjau laporan dari anggota kelas</p>
        </div>

        {{-- Report Cards --}}
        <div class="space-y-4">
            @forelse ($laporan as $l)
                <article class="rounded-3xl border border-gray-200 bg-white p-5 shadow-xs transition hover:shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                            {{ $l->media ? 'GALERI KENANGAN' : 'PAPAN PESAN' }}
                            @if ($l->media?->album)
                                · <a class="hover:underline" href="{{ route('album.show', $l->media->album) }}">{{ $l->media->album->nama_album }}</a>
                            @endif
                        </span>

                        @if ($l->status === 'menunggu')
                            <span class="text-xs font-medium text-rose-600">Menunggu tinjauan</span>
                        @elseif ($l->status === 'ditindak')
                            <span class="text-xs font-medium text-indigo-600">✓ Konten disembunyikan</span>
                        @else
                            <span class="text-xs font-medium text-gray-500">Laporan diabaikan</span>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        @if ($l->media)
                            @if ($l->media->isVideo())
                                <video src="{{ Storage::disk('public')->url($l->media->file_path) }}"
                                       controls playsinline preload="metadata"
                                       class="h-24 w-24 shrink-0 rounded-2xl object-cover border border-gray-100 bg-black"></video>
                            @else
                                <img src="{{ Storage::disk('public')->url($l->media->file_path) }}"
                                     alt="Media dilaporkan"
                                     class="h-24 w-24 shrink-0 rounded-2xl object-cover border border-gray-100">
                            @endif
                        @endif

                        <div class="flex-1 min-w-0">
                            @if ($l->pesan)
                                <p class="text-base font-semibold text-gray-900 leading-snug">“{{ $l->pesan->isi_pesan }}”</p>
                            @elseif ($l->media)
                                <p class="text-base font-semibold text-gray-900 leading-snug">{{ $l->media->caption ?: ($l->media->isVideo() ? 'Video tanpa caption' : 'Foto tanpa caption') }}</p>
                            @else
                                <p class="text-sm italic text-gray-400">Konten sudah dihapus permanen</p>
                            @endif

                            <p class="mt-2 text-xs text-gray-500">
                                Dilaporkan oleh <span class="font-medium text-gray-700">{{ $l->pelapor?->name ?? 'Anggota kelas' }}</span>
                                · {{ \Illuminate\Support\Carbon::parse($l->tanggal_laporan)->translatedFormat('d M Y') }}
                            </p>
                            <p class="mt-1 text-sm text-gray-700">
                                <span class="font-medium text-gray-500">Alasan:</span> {{ $l->alasan }}
                            </p>
                        </div>
                    </div>

                    @if ($l->status === 'menunggu')
                        <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap gap-2.5">
                            <form method="POST" action="{{ route('laporan.tindak', $l) }}"
                                  onsubmit="return confirm('Sembunyikan konten ini dari anggota kelas? Laporan akan ditandai selesai.')">
                                @csrf @method('PATCH')
                                <button class="rounded-full border border-rose-200 bg-rose-50 px-5 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition cursor-pointer">
                                    Sembunyikan
                                </button>
                            </form>
                            <form method="POST" action="{{ route('laporan.tolak', $l) }}"
                                  onsubmit="return confirm('Abaikan laporan ini? Konten akan tetap tampil.')">
                                @csrf @method('PATCH')
                                <button class="rounded-full border border-gray-300 bg-white px-5 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition cursor-pointer">
                                    Abaikan
                                </button>
                            </form>
                        </div>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-indigo-100 bg-indigo-50/50 p-8">
                    <h3 class="text-base font-bold text-gray-900">
                        {{ $status === 'menunggu' ? 'Semua laporan sudah ditinjau' : 'Belum ada riwayat laporan' }}
                    </h3>
                    <p class="mt-1 text-sm text-indigo-700">
                        {{ $status === 'menunggu' ? 'Tidak ada antrean laporan yang menunggu tindakan.' : 'Belum ada laporan dengan status ini.' }}
                    </p>
                    <p class="mt-3 text-xs text-gray-500">Terima kasih telah menjaga ruang kelas.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $laporan->links() }}</div>

        {{-- Guidance Footer Card --}}
        <div class="mt-8 rounded-2xl border border-gray-200 bg-gray-50/70 p-5">
            <h3 class="text-sm font-semibold text-gray-900 mb-1.5">Ambil tindakan dengan bijak</h3>
            <ul class="space-y-1 text-xs text-gray-600">
                <li><span class="font-medium text-gray-800">Sembunyikan:</span> konten tidak terlihat oleh anggota, laporan ditandai selesai.</li>
                <li><span class="font-medium text-gray-800">Abaikan:</span> laporan ditutup, konten tetap tampil di galeri atau papan pesan.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
