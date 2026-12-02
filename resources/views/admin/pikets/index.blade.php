@extends('layouts.piket')

@section('title', 'Kelola Jadwal')

@section('content')
    <header class="hero">
        <div>
            <div class="eyebrow">Administrasi kelas</div>
            <h1>Kelola jadwal piket</h1>
            <p>Atur giliran per hari (Seninâ€“Jumat), tugas perlengkapan, dan rentang waktu pengambilan serta pengembalian.</p>
        </div>
        <div class="stat"><span>Jadwal tersimpan</span><strong>{{ $pikets->count() }}</strong></div>
    </header>

    <div class="schedule-layout">
        <section class="panel" id="form">
            <div class="panel-head"><h2>{{ $editing ? 'Ubah jadwal' : 'Tambah jadwal' }}</h2></div>
            <div class="panel-body">
                <form method="POST" action="{{ $editing ? route('admin.pikets.update', $piket) : route('admin.pikets.store') }}">
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    <div class="field"><label for="nama">Nama petugas</label><input id="nama" name="nama" value="{{ old('nama', $piket->nama) }}" maxlength="100" required></div>
                    <div class="field"><label for="nomor_absen">Nomor absen (opsional)</label><input id="nomor_absen" name="nomor_absen" type="number" min="1" max="99" value="{{ old('nomor_absen', $piket->nomor_absen) }}"></div>
                    <div class="field"><label for="hari">Hari piket</label><select id="hari" name="hari" required><option value="">Pilih hari</option>@foreach ($hari as $namaHari)<option value="{{ $namaHari }}" @selected(old('hari', $piket->hari) === $namaHari)>{{ $namaHari }}</option>@endforeach</select></div>
                    <div class="field"><label for="tugas">Tugas perlengkapan</label><select id="tugas" name="tugas" required><option value="">Pilih tugas</option>@foreach ($tugas as $namaTugas)<option value="{{ $namaTugas }}" @selected(old('tugas', $piket->tugas) === $namaTugas)>{{ $namaTugas }}</option>@endforeach</select></div>
                    <div class="field"><label for="waktu_pengambilan">Waktu pengambilan</label><input id="waktu_pengambilan" name="waktu_pengambilan" type="time" value="{{ substr((string) old('waktu_pengambilan', $piket->waktu_pengambilan), 0, 5) }}" required></div>
                    <div class="field"><label for="waktu_pengembalian">Waktu pengembalian</label><input id="waktu_pengembalian" name="waktu_pengembalian" type="time" value="{{ substr((string) old('waktu_pengembalian', $piket->waktu_pengembalian), 0, 5) }}" required></div>
                    <div class="info"><strong>Kartu lab:</strong> tidak termasuk barang yang diambil petugas piket. Kartu lab diambil oleh dosen.</div>
                    <div class="actions">
                        <button class="btn btn-primary" type="submit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>{{ $editing ? 'Simpan perubahan' : 'Tambah jadwal' }}</button>
                        @if ($editing)<a class="btn btn-quiet" href="{{ route('admin.pikets.index', $selectedHari ? ['hari' => $selectedHari] : []) }}">Batal</a>@endif
                    </div>
                </form>
            </div>
        </section>

        <section class="panel" aria-labelledby="schedule-day-title">
            <div class="panel-head">
                <div>
                    <h2 id="schedule-day-title">Jadwal piket per hari</h2>
                    <p class="subtle" style="margin:4px 0 0">Langsung dikelompokkan berdasarkan hari Senin sampai Jumat.</p>
                </div>
                <span class="pill">{{ $pikets->count() }} jadwal</span>
            </div>
            <div class="panel-body">
                <nav class="day-tabs" aria-label="Filter hari piket">
                    <a class="day-tab {{ $selectedHari === null ? 'is-active' : '' }}" href="{{ route('admin.pikets.index') }}">Semua hari</a>
                    @foreach ($hari as $namaHari)
                        <a class="day-tab {{ $selectedHari === $namaHari ? 'is-active' : '' }}" href="{{ route('admin.pikets.index', ['hari' => $namaHari]) }}">{{ $namaHari }}</a>
                    @endforeach
                </nav>

                <div class="day-cards">
                    @foreach ($visibleDays as $namaHari)
                        @php($items = $schedulesByDay[$namaHari] ?? collect())
                        <section class="day-card" aria-label="Jadwal hari {{ $namaHari }}">
                            <div class="day-card-head">
                                <h3>{{ $namaHari }}</h3>
                                <span class="pill">{{ $items->count() }} petugas</span>
                            </div>
                            @if ($items->isNotEmpty())
                                <div class="day-member-list">
                                    @foreach ($items as $item)
                                        <div class="day-member-item">
                                            <div class="day-member-info">
                                                <span class="avatar">{{ $item->nomor_absen ?? strtoupper(substr($item->nama, 0, 1)) }}</span>
                                                <div>
                                                    <strong>{{ $item->nama }}</strong>
                                                    <span>{{ $item->tugas }} Â· <span class="time">{{ $item->waktu_pengambilan ? substr($item->waktu_pengambilan, 0, 5) : 'â€”' }}â€“{{ $item->waktu_pengembalian ? substr($item->waktu_pengembalian, 0, 5) : 'â€”' }}</span></span>
                                                </div>
                                            </div>
                                            <div class="day-member-actions">
                                                <a class="btn btn-quiet btn-small" href="{{ route('admin.pikets.edit', $item) }}#form">Ubah</a>
                                                <form method="POST" action="{{ route('admin.pikets.destroy', $item) }}" onsubmit="return confirm('Hapus jadwal {{ $item->nama }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-small" type="submit">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="selection-empty">Belum ada petugas piket untuk hari {{ $namaHari }}.</p>
                            @endif
                        </section>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection

