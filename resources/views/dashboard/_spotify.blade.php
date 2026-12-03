{{-- Kartu Playlist Spotify Mingguan --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-widest text-[#1D4ED8] mb-0.5">
                PLAYLIST MINGGU INI · MINGGU KE-{{ $currentWeekNumber }}
            </p>
            <h2 class="text-lg font-bold text-[#0F172A] tracking-tight">
                Musik Pilihan Kelas
            </h2>
            <p class="text-xs text-[#475569] mt-0.5">
                Setiap minggu bergantian menampilkan playlist Spotify dari teman sekelas.
            </p>
        </div>

        <button type="button"
                onclick="document.getElementById('spotify-modal').classList.remove('hidden')"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-full bg-[#1D4ED8] text-white text-xs font-semibold hover:bg-[#1E40AF] transition shadow-xs cursor-pointer self-start sm:self-center shrink-0">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm4.58 14.42a.62.62 0 0 1-.86.21c-2.35-1.44-5.31-1.76-8.8-.96a.62.62 0 1 1-.28-1.22c3.82-.87 7.1-.5 9.73 1.11a.62.62 0 0 1 .21.86Zm1.22-2.72a.78.78 0 0 1-1.07.26c-2.69-1.65-6.79-2.13-9.97-1.16a.78.78 0 0 1-.46-1.49c3.63-1.1 8.15-.57 11.24 1.33a.78.78 0 0 1 .26 1.06Zm.1-2.83c-3.23-1.92-8.56-2.1-11.64-1.16a.94.94 0 0 1-.54-1.8c3.54-1.07 9.42-.86 13.13 1.34a.94.94 0 0 1-.95 1.62Z"/>
            </svg>
            <span>{{ $myPlaylist ? 'Ubah Playlist Saya' : 'Tambahkan Playlist Saya' }}</span>
        </button>
    </div>

    @if($featuredPlaylist)
        @php
            $owner = $featuredPlaylist->user;
            $ownerName = $owner?->mahasiswa?->Nama_Mahasiswa ?? $owner?->name ?? 'Mahasiswa';
            $ownerPhoto = $owner?->mahasiswa?->foto_url;
        @endphp

        <div class="rounded-2xl border border-[#BFDBFE] bg-[#DBEAFE]/40 p-4 sm:p-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    @if($ownerPhoto)
                        <img src="{{ $ownerPhoto }}" alt="{{ $ownerName }}"
                             class="h-11 w-11 rounded-full object-cover border border-[#BFDBFE] shrink-0">
                    @else
                        <div class="h-11 w-11 rounded-full bg-[#1D4ED8] text-white flex items-center justify-center text-sm font-bold shrink-0">
                            {{ strtoupper(substr($ownerName, 0, 1)) }}
                        </div>
                    @endif

                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="font-bold text-sm text-[#0F172A] truncate">{{ $featuredPlaylist->judul }}</p>
                            @if($featuredPlaylist->user_id === $user->id)
                                <span class="rounded-full bg-[#1D4ED8] px-2 py-0.5 text-[10px] font-bold text-white">Giliran Kamu!</span>
                            @endif
                        </div>
                        <p class="text-xs text-[#475569] truncate">
                            Pilihan <span class="font-semibold text-[#1E3A8A]">{{ $ownerName }}</span>
                            @if($featuredPlaylist->catatan)
                                · "{{ $featuredPlaylist->catatan }}"
                            @endif
                        </p>
                    </div>
                </div>

                <a href="{{ $featuredPlaylist->spotify_url }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-[#BFDBFE] text-xs font-semibold text-[#1E3A8A] hover:bg-[#DBEAFE] transition shrink-0 self-start sm:self-center">
                    <span>Buka di Spotify</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                </a>
            </div>

            <iframe style="border-radius:12px"
                    src="{{ $featuredPlaylist->embed_url }}"
                    width="100%"
                    height="152"
                    frameborder="0"
                    allowfullscreen=""
                    allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                    loading="lazy"
                    title="Spotify Playlist {{ $featuredPlaylist->judul }}"></iframe>
        </div>

        @if($otherPlaylists->isNotEmpty())
            <details class="mt-4 group">
                <summary class="cursor-pointer text-xs font-semibold text-[#1D4ED8] hover:text-[#1E40AF] select-none list-none flex items-center gap-1.5">
                    <span>Lihat playlist teman lainnya ({{ $otherPlaylists->count() }})</span>
                    <svg class="w-3.5 h-3.5 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                </summary>

                <div class="mt-3 grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($otherPlaylists as $pl)
                        @php
                            $plOwner = $pl->user?->mahasiswa?->Nama_Mahasiswa ?? $pl->user?->name ?? 'Mahasiswa';
                        @endphp
                        <a href="{{ $pl->spotify_url }}" target="_blank" rel="noopener noreferrer"
                           class="flex items-center justify-between gap-2.5 rounded-xl border border-gray-200 bg-[#F8FAFC] p-3 hover:border-[#BFDBFE] hover:bg-[#DBEAFE]/30 transition">
                            <div class="min-w-0">
                                <p class="font-semibold text-xs text-[#0F172A] truncate">{{ $pl->judul }}</p>
                                <p class="text-[11px] text-[#475569] truncate">oleh {{ $plOwner }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-[#DBEAFE] px-2 py-0.5 text-[10px] font-semibold text-[#1E3A8A]">Putar &nearr;</span>
                        </a>
                    @endforeach
                </div>
            </details>
        @endif
    @else
        <div class="rounded-2xl border border-dashed border-[#BFDBFE] bg-[#DBEAFE]/20 p-8 text-center">
            <p class="text-sm font-semibold text-[#1E3A8A]">Belum ada playlist Spotify yang tersimpan.</p>
            <p class="text-xs text-[#475569] mt-1">Klik tombol <strong>Tambahkan Playlist Saya</strong> untuk mulai berbagi musik favoritmu!</p>
        </div>
    @endif
</div>

{{-- Modal Simpan / Ubah Playlist Spotify --}}
<div id="spotify-modal" class="{{ $errors->hasAny(['judul', 'spotify_url', 'catatan']) ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h3 class="text-lg font-bold text-[#0F172A]">{{ $myPlaylist ? 'Ubah Playlist Spotify' : 'Simpan Playlist Spotify' }}</h3>
                <p class="text-xs text-[#475569] mt-0.5">Tempel link playlist Spotify publik milikmu untuk ikut rotasi mingguan kelas.</p>
            </div>
            <button type="button" onclick="document.getElementById('spotify-modal').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('spotify.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="spotify_judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Playlist</label>
                <input type="text" id="spotify_judul" name="judul" required maxlength="120"
                       value="{{ old('judul', $myPlaylist?->judul) }}"
                       placeholder="Contoh: Nugas Tengah Malam"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]">
                @error('judul') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="spotify_url" class="block text-sm font-medium text-gray-700 mb-1">Link Spotify</label>
                <input type="url" id="spotify_url" name="spotify_url" required maxlength="255"
                       value="{{ old('spotify_url', $myPlaylist?->spotify_url) }}"
                       placeholder="https://open.spotify.com/playlist/..."
                       class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]">
                <p class="mt-1 text-[11px] text-gray-400">Di Spotify, pilih Share &rarr; Copy link to playlist.</p>
                @error('spotify_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="spotify_catatan" class="block text-sm font-medium text-gray-700 mb-1">Catatan Singkat <span class="text-xs font-normal text-gray-400">(opsional)</span></label>
                <input type="text" id="spotify_catatan" name="catatan" maxlength="200"
                       value="{{ old('catatan', $myPlaylist?->catatan) }}"
                       placeholder="Cocok buat nemenin ngoding!"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]">
                @error('catatan') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3 pt-1">
                <button type="button" onclick="document.getElementById('spotify-modal').classList.add('hidden')"
                        class="flex-1 rounded-xl border border-gray-300 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 rounded-xl bg-[#1D4ED8] py-2.5 text-sm font-semibold text-white hover:bg-[#1E40AF] transition cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>

        @if($myPlaylist)
            <form method="POST" action="{{ route('spotify.destroy') }}" class="mt-3 pt-3 border-t border-gray-100 flex justify-end"
                  onsubmit="return confirm('Hapus playlist Spotify kamu dari rotasi kelas?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-rose-600 hover:text-rose-700 hover:underline cursor-pointer">
                    Hapus playlist saya
                </button>
            </form>
        @endif
    </div>
</div>
