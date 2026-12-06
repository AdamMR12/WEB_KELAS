@extends('layouts.app')

@section('title', 'Kelola Jadwal Piket')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#0369A1]">Administrasi Kelas</p>
            <h1 class="text-2xl font-bold text-[#0F172A]">Kelola Jadwal Piket</h1>
            <p class="text-sm text-gray-600">Atur giliran per hari (Senin–Jumat), tugas perlengkapan, dan rentang waktu pengambilan serta pengembalian.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.swaps.index') }}" class="px-4 py-2 rounded-lg bg-[#DBEAFE] text-[#0369A1] text-sm font-semibold hover:bg-[#BFDBFE] transition">
                Persetujuan Tukar
            </a>
            <span class="px-4 py-2 rounded-lg bg-slate-100 text-[#0F172A] text-sm font-bold">
                {{ $pikets->count() }} jadwal tersimpan
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <section class="bg-white rounded-lg shadow p-6" id="form">
            <h2 class="text-lg font-bold text-[#0F172A] mb-4">{{ $editing ? 'Ubah jadwal' : 'Tambah jadwal' }}</h2>
            <form method="POST" action="{{ $editing ? route('admin.pikets.update', $piket) : route('admin.pikets.store') }}" class="space-y-4">
                @csrf
                @if ($editing) @method('PUT') @endif
                <div>
                    <label for="nama" class="block text-xs font-bold text-[#0369A1] mb-1">Nama petugas</label>
                    <input id="nama" name="nama" value="{{ old('nama', $piket->nama) }}" maxlength="100" required
                           class="w-full rounded-lg border border-blue-200 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none">
                </div>
                <div>
                    <label for="nomor_absen" class="block text-xs font-bold text-[#0369A1] mb-1">Nomor absen (opsional)</label>
                    <input id="nomor_absen" name="nomor_absen" type="number" min="1" max="99" value="{{ old('nomor_absen', $piket->nomor_absen) }}"
                           class="w-full rounded-lg border border-blue-200 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none">
                </div>
                <div>
                    <label for="hari" class="block text-xs font-bold text-[#0369A1] mb-1">Hari piket</label>
                    <select id="hari" name="hari" required class="w-full rounded-lg border border-blue-200 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none">
                        <option value="">Pilih hari</option>
                        @foreach ($hari as $namaHari)
                            <option value="{{ $namaHari }}" @selected(old('hari', $piket->hari) === $namaHari)>{{ $namaHari }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tugas" class="block text-xs font-bold text-[#0369A1] mb-1">Tugas perlengkapan</label>
                    <select id="tugas" name="tugas" required class="w-full rounded-lg border border-blue-200 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none">
                        <option value="">Pilih tugas</option>
                        @foreach ($tugas as $namaTugas)
                            <option value="{{ $namaTugas }}" @selected(old('tugas', $piket->tugas) === $namaTugas)>{{ $namaTugas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="waktu_pengambilan" class="block text-xs font-bold text-[#0369A1] mb-1">Waktu ambil</label>
                        <input id="waktu_pengambilan" name="waktu_pengambilan" type="time" value="{{ substr((string) old('waktu_pengambilan', $piket->waktu_pengambilan), 0, 5) }}" required
                               class="w-full rounded-lg border border-blue-200 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none">
                    </div>
                    <div>
                        <label for="waktu_pengembalian" class="block text-xs font-bold text-[#0369A1] mb-1">Waktu kembali</label>
                        <input id="waktu_pengembalian" name="waktu_pengembalian" type="time" value="{{ substr((string) old('waktu_pengembalian', $piket->waktu_pengembalian), 0, 5) }}" required
                               class="w-full rounded-lg border border-blue-200 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none">
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-[#DBEAFE] border border-[#BFDBFE] text-xs text-[#0369A1]">
                    <strong class="text-[#0F172A]">Kartu lab:</strong> tidak termasuk barang yang diambil petugas piket. Kartu lab diambil oleh dosen.
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#1D4ED8] text-white text-sm font-semibold hover:bg-[#1E40AF] transition">
                        {{ $editing ? 'Simpan perubahan' : 'Tambah jadwal' }}
                    </button>
                    @if ($editing)
                        <a href="{{ route('admin.pikets.index', $selectedHari ? ['hari' => $selectedHari] : []) }}"
                           class="px-4 py-2 rounded-lg bg-[#DBEAFE] text-[#0369A1] text-sm font-semibold hover:bg-[#BFDBFE] transition">Batal</a>
                    @endif
                </div>
            </form>
        </section>

        <section class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg font-bold text-[#0F172A]">Jadwal piket per hari</h2>
                    <p class="text-xs text-slate-500">Langsung dikelompokkan berdasarkan hari Senin sampai Jumat.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#DBEAFE] text-[#0369A1] text-xs font-bold">{{ $pikets->count() }} jadwal</span>
            </div>

            <nav class="flex flex-wrap gap-2 mb-5" aria-label="Filter hari piket">
                <a href="{{ route('admin.pikets.index') }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $selectedHari === null ? 'bg-white border-[#1D4ED8] text-[#1D4ED8]' : 'bg-[#DBEAFE] border-[#BFDBFE] text-[#0369A1]' }}">
                    Semua hari
                </a>
                @foreach ($hari as $namaHari)
                    <a href="{{ route('admin.pikets.index', ['hari' => $namaHari]) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $selectedHari === $namaHari ? 'bg-white border-[#1D4ED8] text-[#1D4ED8]' : 'bg-[#DBEAFE] border-[#BFDBFE] text-[#0369A1]' }}">
                        {{ $namaHari }}
                    </a>
                @endforeach
            </nav>

            <div class="space-y-4">
                @foreach ($visibleDays as $namaHari)
                    @php($items = $schedulesByDay[$namaHari] ?? collect())
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-bold text-[#0F172A]">{{ $namaHari }}</h3>
                            <span class="px-2.5 py-0.5 rounded bg-[#DBEAFE] text-[#0369A1] text-xs font-bold">{{ $items->count() }} petugas</span>
                        </div>
                        @if ($items->isNotEmpty())
                            <div class="space-y-2">
                                @foreach ($items as $item)
                                    <div class="p-3 rounded-lg bg-white border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div class="flex items-center gap-3">
                                            <span class="w-8 h-8 rounded-full bg-[#DBEAFE] text-[#1D4ED8] flex items-center justify-center text-xs font-bold shrink-0">
                                                {{ $item->nomor_absen ?? strtoupper(substr($item->nama, 0, 1)) }}
                                            </span>
                                            <div>
                                                <p class="text-sm font-bold text-[#0F172A]">{{ $item->nama }}</p>
                                                <p class="text-xs text-slate-600">{{ $item->tugas }} · {{ $item->waktu_pengambilan ? substr($item->waktu_pengambilan, 0, 5) : '—' }}–{{ $item->waktu_pengembalian ? substr($item->waktu_pengembalian, 0, 5) : '—' }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <a href="{{ route('admin.pikets.edit', $item) }}#form" class="px-3 py-1.5 rounded bg-[#DBEAFE] text-[#0369A1] text-xs font-semibold hover:bg-[#BFDBFE]">Ubah</a>
                                            <form method="POST" action="{{ route('admin.pikets.destroy', $item) }}" onsubmit="return confirm('Hapus jadwal {{ $item->nama }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 rounded bg-amber-100 text-[#B45309] text-xs font-semibold hover:bg-amber-200">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-slate-500">Belum ada petugas piket untuk hari {{ $namaHari }}.</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
