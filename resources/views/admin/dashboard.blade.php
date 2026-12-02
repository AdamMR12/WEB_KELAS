@extends('layouts.piket')

@section('title', 'Ringkasan Ketua Kelas')

@section('content')
    <header class="hero">
        <div><div class="eyebrow">Area ketua kelas</div><h1>Ringkasan piket</h1><p>Pantau jadwal, petugas, dan permintaan pergantian.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.pikets.index') }}">Kelola jadwal</a>
    </header>
    <section class="grid" aria-label="Ringkasan data">
        <div class="stat"><span>Petugas terdaftar</span><strong>{{ $jumlahPetugas }}</strong></div>
        <div class="stat"><span>Jadwal tersimpan</span><strong>{{ $jumlahJadwal }}</strong></div>
        <div class="stat"><span>Menunggu keputusan</span><strong>{{ $permintaanMenunggu }}</strong></div>
    </section>
    <div class="columns">
        <section class="panel">
            <div class="panel-head"><h2>Akun petugas</h2><span class="pill">{{ $petugas->count() }} akun</span></div>
            <div class="table-wrap"><table><thead><tr><th>Nama</th><th>NIM</th><th>Email login</th><th>Jadwal</th><th>Aksi</th></tr></thead><tbody>
                @forelse ($petugas as $akun)
                    <tr>
                        <td>{{ $akun->name }}</td>
                        <td>{{ $akun->nim ?: 'â€”' }}</td>
                        <td>{{ $akun->email }}</td>
                        <td>{{ $akun->piket ? $akun->piket->hari : 'Belum terhubung' }}</td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <a class="btn btn-quiet btn-small" href="{{ route('admin.dashboard', ['edit_petugas' => $akun->id]) }}#form-petugas">Ubah</a>
                                <form method="POST" action="{{ route('admin.petugas.destroy', $akun) }}" onsubmit="return confirm('Hapus akun {{ $akun->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-small" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="5">Belum ada akun petugas.</td></tr>
                @endforelse
            </tbody></table></div>
        </section>
        <section class="panel" id="form-petugas">
            <div class="panel-head"><h2>{{ $editingPetugas ? 'Ubah akun petugas' : 'Buat akun petugas' }}</h2></div>
            <div class="panel-body">
                <form method="POST" action="{{ $editingPetugas ? route('admin.petugas.update', $editingPetugas) : route('admin.petugas.store') }}">
                    @csrf
                    @if ($editingPetugas) @method('PATCH') @endif
                    <div class="field"><label for="nim">NIM (opsional)</label><input id="nim" name="nim" value="{{ old('nim', $editingPetugas?->nim) }}" maxlength="15" placeholder="Contoh: 10112013"></div>
                    <div class="field"><label for="name">Nama petugas</label><input id="name" name="name" value="{{ old('name', $editingPetugas?->name) }}" maxlength="100" required></div>
                    <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email', $editingPetugas?->email) }}" required></div>
                    <div class="field"><label for="password">{{ $editingPetugas ? 'Kata sandi baru (opsional)' : 'Kata sandi sementara' }}</label><input id="password" name="password" type="password" minlength="8" @if(!$editingPetugas) required @endif></div>
                    @if (!$editingPetugas)
                        <div class="field"><label for="piket_id">Jadwal piket</label><select id="piket_id" name="piket_id"><option value="">Hubungkan nanti</option>@foreach ($jadwalTersedia as $jadwal)<option value="{{ $jadwal->id }}" @selected(old('piket_id') == $jadwal->id)>{{ $jadwal->nama }} Â· {{ $jadwal->hari }} Â· {{ $jadwal->tugas }}</option>@endforeach</select></div>
                    @endif
                    <div class="actions">
                        <button class="btn btn-primary" type="submit">{{ $editingPetugas ? 'Simpan perubahan' : 'Buat akun' }}</button>
                        @if ($editingPetugas)<a class="btn btn-quiet" href="{{ route('admin.dashboard') }}">Batal</a>@endif
                    </div>
                </form>
                <p class="field-hint">Akun awal untuk anggota jadwal mengikuti pola email nama depan dan nomor absen (urutan abjad Aâ€“Z), misalnya aakip1@piketku.test. Setiap jadwal hanya dapat ditautkan ke satu akun.</p>
            </div>
        </section>
    </div>
    <section class="panel" style="margin-top:18px">
        <div class="panel-head"><h2>Status Perlengkapan & Bukti Pengambilan</h2><span class="pill">{{ $items->count() }} item</span></div>
        <div class="panel-body">
            <div class="item-chips">
                @foreach ($items as $item)
                    <div class="item-chip">
                        <div><strong>{{ $item->nama_item }}</strong><small>{{ $item->kode_item }}</small></div>
                        <span class="pill {{ $item->status_item === 'sedang_dipegang' ? 'pill-pending' : 'pill-approved' }}">{{ $item->status_item === 'sedang_dipegang' ? 'Sedang Dipegang' : 'Tersedia' }}</span>
                    </div>
                @endforeach
            </div>
            <div class="table-wrap"><table><thead><tr><th>Petugas</th><th>Hari & Tugas</th><th>Status</th><th>Foto Bukti</th><th>Waktu</th></tr></thead><tbody>
                @forelse ($pengambilanTerbaru as $log)
                    <tr>
                        <td>{{ $log->user?->name ?? 'â€”' }}</td>
                        <td>{{ $log->piket?->hari }} Â· {{ $log->piket?->tugas }}</td>
                        <td><span class="pill {{ $log->status_pengambilan === 'sudah_kembali' ? 'pill-approved' : ($log->status_pengambilan === 'sedang_dipegang' ? 'pill-pending' : '') }}">{{ ['belum_diambil' => 'Belum Diambil', 'sedang_dipegang' => 'Sedang Dipegang', 'sudah_kembali' => 'Sudah Kembali'][$log->status_pengambilan] ?? $log->status_pengambilan }}</span></td>
                        <td>
                            @if ($log->foto_pengambilan)
                                <a class="photo-thumb" href="{{ asset('storage/'.$log->foto_pengambilan) }}" target="_blank" rel="noopener">
                                    <img src="{{ asset('storage/'.$log->foto_pengambilan) }}" alt="Foto bukti {{ $log->user?->name }}">Lihat foto
                                </a>
                            @else
                                <span class="subtle">â€”</span>
                            @endif
                        </td>
                        <td class="time">{{ $log->waktu_ambil?->format('d/m H:i') ?? 'â€”' }}{{ $log->waktu_kembali ? ' â†’ '.$log->waktu_kembali->format('H:i') : '' }}</td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="5">Belum ada catatan pengambilan perlengkapan.</td></tr>
                @endforelse
            </tbody></table></div>
        </div>
    </section>
    @if ($jadwalBelumDiatur > 0)
        <section class="panel" style="margin-top:18px">
            <div class="panel-head"><h2>Jadwal belum memiliki petugas</h2><span class="pill">{{ $jadwalBelumDiatur }} jadwal</span></div>
            <div class="table-wrap"><table><thead><tr><th>Nama</th><th>Hari</th><th>Tugas</th><th>Ambil</th><th>Kembali</th></tr></thead><tbody>
                @foreach ($jadwalTersedia as $jadwal)
                    <tr><td>{{ $jadwal->nama }}</td><td>{{ $jadwal->hari }}</td><td>{{ $jadwal->tugas }}</td><td class="time">{{ $jadwal->waktu_pengambilan ? substr($jadwal->waktu_pengambilan, 0, 5) : 'Belum diatur' }}</td><td class="time">{{ $jadwal->waktu_pengembalian ? substr($jadwal->waktu_pengembalian, 0, 5) : 'Belum diatur' }}</td></tr>
                @endforeach
            </tbody></table></div>
        </section>
    @endif
@endsection
