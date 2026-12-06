@extends('layouts.app')

@section('title', 'Jadwal Piket Saya')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#0369A1]">Area Petugas Piket</p>
            <h1 class="text-2xl font-bold text-[#0F172A]">Jadwal Piket Saya</h1>
            <p class="text-sm text-gray-600">Kelola giliran piket, unggah foto bukti pengambilan perlengkapan, dan pantau jadwal kelas.</p>
        </div>
        <a href="{{ route('petugas.swaps.index') }}" class="px-4 py-2 rounded-lg bg-[#DBEAFE] text-[#0369A1] text-sm font-semibold hover:bg-[#BFDBFE] transition shrink-0">
            Tukar Jadwal ({{ $permintaanAktif }} menunggu)
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2">
            @if ($piket)
                @php($pengambilan = $piket->latestPengambilan)
                @php($statusPengambilan = $pengambilan?->status_pengambilan ?? 'belum_diambil')
                @php($jadwalAktif = $effectivePiket ?? $piket)
                <section class="bg-white rounded-lg shadow p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-[#0F172A]">Giliran Piket</h2>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-1 rounded bg-[#DBEAFE] text-[#0369A1] text-xs font-bold">{{ $jadwalAktif->hari }}</span>
                            @if ($activeSwap)
                                <span class="px-2.5 py-1 rounded bg-amber-100 text-[#B45309] text-xs font-bold">Tukar Sementara</span>
                            @endif
                            @if ($jadwalAktif->tugas === 'Menghapus papan tulis')
                                <span class="px-2.5 py-1 rounded text-xs font-bold {{ ($jadwalHapus?->status_hapus ?? 'belum') === 'sudah' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-[#B45309]' }}">
                                    {{ ($jadwalHapus?->status_hapus ?? 'belum') === 'sudah' ? 'Papan Tulis Sudah Dihapus' : 'Belum Dihapus' }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded text-xs font-bold {{ $statusPengambilan === 'sudah_kembali' ? 'bg-emerald-100 text-emerald-700' : ($statusPengambilan === 'sedang_dipegang' ? 'bg-amber-100 text-[#B45309]' : 'bg-slate-100 text-slate-700') }}">
                                    {{ ['belum_diambil' => 'Belum Diambil', 'sedang_dipegang' => 'Sedang Dipegang', 'sudah_kembali' => 'Sudah Kembali'][$statusPengambilan] ?? $statusPengambilan }}
                                </span>
                            @endif
                        </div>
                    </div>

                    @if ($activeSwap)
                        <div class="p-3 rounded-lg bg-[#DBEAFE] border border-[#BFDBFE] text-xs text-[#0369A1]">
                            <strong class="text-[#0F172A]">Tukar jadwal sementara (minggu ini: {{ $activeSwap->berlaku_mulai->format('d/m') }}–{{ $activeSwap->berlaku_sampai->format('d/m') }}):</strong>
                            Minggu ini kamu bertugas menggantikan <strong>{{ $jadwalAktif->nama }}</strong> ({{ $jadwalAktif->hari }} · {{ $jadwalAktif->tugas }}). Minggu depan jadwalmu otomatis kembali ke hari <strong>{{ $piket->hari }}</strong>.
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200"><p class="text-xs text-slate-500">Petugas</p><p class="font-bold text-[#0F172A]">{{ $piket->nama }}</p></div>
                        <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200"><p class="text-xs text-slate-500">Tugas</p><p class="font-bold text-[#0F172A]">{{ $jadwalAktif->tugas }}</p></div>
                        <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200"><p class="text-xs text-slate-500">Waktu</p><p class="font-bold text-[#0369A1]">{{ $jadwalAktif->waktu_pengambilan ? substr($jadwalAktif->waktu_pengambilan, 0, 5) : '—' }} – {{ $jadwalAktif->waktu_pengembalian ? substr($jadwalAktif->waktu_pengembalian, 0, 5) : '—' }}</p></div>
                    </div>

                    @if ($jadwalAktif->tugas === 'Menghapus papan tulis')
                        @if (($jadwalHapus?->status_hapus ?? 'belum') !== 'sudah')
                            <form method="POST" action="{{ route('petugas.papan-tulis.selesai') }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-lg bg-[#1D4ED8] text-white text-sm font-semibold hover:bg-[#1E40AF]">Tandai Papan Tulis Sudah Dihapus</button>
                            </form>
                        @endif
                    @elseif ($statusPengambilan === 'sedang_dipegang')
                        <div class="flex flex-wrap items-center gap-3">
                            <form method="POST" action="{{ route('petugas.pengambilan.kembalikan') }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-lg bg-[#0369A1] text-white text-sm font-semibold hover:bg-[#075985]">Kembalikan Perlengkapan</button>
                            </form>
                            @if ($pengambilan?->foto_pengambilan)
                                <a href="{{ asset('storage/'.$pengambilan->foto_pengambilan) }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#DBEAFE] text-[#0369A1] text-xs font-bold">
                                    <img src="{{ asset('storage/'.$pengambilan->foto_pengambilan) }}" alt="Bukti ambil" class="w-6 h-6 rounded object-cover">
                                    Lihat foto bukti
                                </a>
                            @endif
                        </div>
                    @else
                        <form method="POST" action="{{ route('petugas.pengambilan.ambil') }}" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div class="p-4 rounded-xl border border-dashed border-[#BFDBFE] bg-slate-50 space-y-2">
                                <label for="foto_pengambilan" class="block text-xs font-bold text-[#0369A1]">
                                    Foto Bukti Pengambilan Perlengkapan <span class="text-[#B45309]">* Wajib</span>
                                </label>
                                <input id="foto_pengambilan" name="foto_pengambilan" type="file" accept="image/*" capture="environment" required class="block w-full text-xs text-slate-600">
                                <p class="text-xs text-slate-500">Wajib ambil atau unggah foto perlengkapan (proyektor, kabel HDMI, atau terminal) saat pengambilan beserta kode/label barang agar tidak tertukar atau hilang dengan kelas lain (format JPG/PNG/WebP, maks. 5 MB).</p>
                            </div>
                            <button type="submit" class="px-4 py-2 rounded-lg bg-[#1D4ED8] text-white text-sm font-semibold hover:bg-[#1E40AF]">Ambil Perlengkapan</button>
                        </form>
                    @endif

                    <div class="p-3 rounded-lg bg-[#DBEAFE] border border-[#BFDBFE] text-xs text-[#0369A1]">
                        <strong class="text-[#0F172A]">Kartu lab:</strong> tidak diambil oleh petugas piket. Kartu lab diambil oleh dosen.
                    </div>
                </section>
            @else
                <section class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-bold text-[#0F172A]">Jadwal belum ditautkan</h2>
                    <p class="text-sm text-slate-600 mt-1">Akunmu belum dihubungkan ke jadwal piket. Hubungi ketua kelas atau lihat daftar jadwal kelas di bawah.</p>
                </section>
            @endif
        </div>

        <div class="space-y-4">
            @if ($piket)
                <section class="p-5 rounded-lg bg-[#DBEAFE] border border-[#BFDBFE] space-y-2">
                    <h2 class="text-base font-bold text-[#0F172A]">Pengingat piket</h2>
                    <p class="text-xs text-[#0369A1]">{{ $piket->hari }} · ambil {{ $piket->waktu_pengambilan ? substr($piket->waktu_pengambilan, 0, 5) : 'belum diatur' }}, kembali {{ $piket->waktu_pengembalian ? substr($piket->waktu_pengembalian, 0, 5) : 'belum diatur' }}.</p>
                </section>
            @endif
            <section class="bg-white rounded-lg shadow p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#0F172A]">Tukar jadwal</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#DBEAFE] text-[#0369A1] text-xs font-bold">{{ $permintaanAktif }} menunggu</span>
                </div>
                <p class="text-xs text-slate-600">Berhalangan hadir? Ajukan tukar jadwal sementara dengan anggota lain.</p>
                <a href="{{ route('petugas.swaps.index') }}" class="inline-block px-4 py-2 rounded-lg bg-[#DBEAFE] text-[#0369A1] text-xs font-bold hover:bg-[#BFDBFE]">Buka permintaan tukar</a>
            </section>
        </div>
    </div>

    <section class="bg-white rounded-lg shadow p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#0F172A]">Jadwal Kelas &amp; Status Perlengkapan</h2>
            <span class="px-3 py-1 rounded-full bg-[#DBEAFE] text-[#0369A1] text-xs font-bold">{{ $items->count() }} perlengkapan</span>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($items as $item)
                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-[#0F172A]">{{ $item->nama_item }}</p>
                        <p class="text-[11px] text-slate-500">{{ $item->kode_item }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $item->status_item === 'sedang_dipegang' ? 'bg-amber-100 text-[#B45309]' : 'bg-emerald-100 text-emerald-700' }}">
                        {{ $item->status_item === 'sedang_dipegang' ? 'Dipakai' : 'Tersedia' }}
                    </span>
                </div>
            @endforeach
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $namaHari)
                <button type="button" data-class-day="{{ $namaHari }}"
                        class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ ($piket?->hari ?? 'Senin') === $namaHari ? 'bg-white border-[#1D4ED8] text-[#1D4ED8]' : 'bg-[#DBEAFE] border-[#BFDBFE] text-[#0369A1]' }}">
                    {{ $namaHari }}
                </button>
            @endforeach
        </div>
        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $namaHari)
            @php($hariList = $jadwalKelas[$namaHari] ?? collect())
            <div data-class-panel="{{ $namaHari }}" @if(($piket?->hari ?? 'Senin') !== $namaHari) hidden @endif class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-bold text-[#0F172A]">{{ $namaHari }}</h3>
                    <span class="px-2.5 py-0.5 rounded bg-[#DBEAFE] text-[#0369A1] text-xs font-bold">{{ $hariList->count() }} petugas</span>
                </div>
                @forelse ($hariList as $j)
                    <div class="p-2.5 rounded-lg bg-white border border-slate-200 flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-[#DBEAFE] text-[#1D4ED8] flex items-center justify-center text-xs font-bold">{{ $j->nomor_absen ?? strtoupper(substr($j->nama, 0, 1)) }}</span>
                        <div class="text-xs">
                            <p class="font-bold text-[#0F172A]">{{ $j->nama }}</p>
                            <p class="text-slate-500">{{ $j->tugas }} · {{ $j->waktu_pengambilan ? substr($j->waktu_pengambilan, 0, 5) : '—' }}–{{ $j->waktu_pengembalian ? substr($j->waktu_pengembalian, 0, 5) : '—' }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada jadwal untuk hari {{ $namaHari }}.</p>
                @endforelse
            </div>
        @endforeach
    </section>
</div>
<script>
    document.querySelectorAll('[data-class-day]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const day = btn.dataset.classDay;
            document.querySelectorAll('[data-class-day]').forEach((b) => {
                const active = b === btn;
                b.className = `px-3.5 py-1.5 rounded-full text-xs font-bold border ${active ? 'bg-white border-[#1D4ED8] text-[#1D4ED8]' : 'bg-[#DBEAFE] border-[#BFDBFE] text-[#0369A1]'}`;
            });
            document.querySelectorAll('[data-class-panel]').forEach((p) => { p.hidden = p.dataset.classPanel !== day; });
        });
    });
</script>
@endsection
