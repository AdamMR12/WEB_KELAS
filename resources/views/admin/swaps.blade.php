@extends('layouts.piket')

@section('title', 'Persetujuan Tukar Jadwal')

@section('content')
    <header class="hero"><div><div class="eyebrow">Area ketua kelas</div><h1>Persetujuan tukar jadwal</h1><p>Tinjau permintaan petugas. Persetujuan berlaku sementara untuk minggu ini saja; minggu depan jadwal otomatis kembali ke hari asal.</p></div></header>
    <section class="panel">
        <div class="panel-head"><h2>Semua permintaan</h2><span class="pill">{{ $permintaan->where('status', 'pending')->count() }} menunggu</span></div>
        <div class="table-wrap"><table><thead><tr><th>Pemohon</th><th>Jadwal pemohon</th><th>Jadwal tujuan</th><th>Alasan</th><th>Status</th><th>Tindakan</th></tr></thead><tbody>
            @forelse ($permintaan as $item)
                <tr><td><div class="member">{{ $item->requester->name }}</div><div class="subtle">{{ $item->created_at->format('d/m/Y H:i') }}</div></td><td>{{ $item->requesterPiket->hari }} Â· {{ $item->requesterPiket->tugas }}<div class="subtle">{{ $item->requesterPiket->waktu_pengambilan ? substr($item->requesterPiket->waktu_pengambilan, 0, 5) : 'Jam belum diatur' }}â€“{{ $item->requesterPiket->waktu_pengembalian ? substr($item->requesterPiket->waktu_pengembalian, 0, 5) : 'Jam belum diatur' }}</div></td><td>{{ $item->targetPiket->user?->name ?? $item->targetPiket->nama }} Â· {{ $item->targetPiket->hari }}<div class="subtle">{{ $item->targetPiket->tugas }} Â· {{ $item->targetPiket->waktu_pengambilan ? substr($item->targetPiket->waktu_pengambilan, 0, 5) : 'Jam belum diatur' }}</div></td><td>{{ $item->note ?: 'â€”' }}</td><td><span class="pill pill-{{ $item->status }}">{{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$item->status] ?? $item->status }}</span>@if($item->reviewer)<div class="subtle">oleh {{ $item->reviewer->name }}</div>@endif</td><td>
                    @if ($item->status === 'pending')
                        <form method="POST" action="{{ route('admin.swaps.approve', $item) }}" style="margin-bottom:8px">@csrf<input type="hidden" name="review_note" value="{{ old('review_note') }}"><button class="btn btn-primary btn-small" type="submit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Setujui</button></form>
                        <form method="POST" action="{{ route('admin.swaps.reject', $item) }}">@csrf<div class="field"><label for="review_note_{{ $item->id }}">Catatan penolakan</label><input id="review_note_{{ $item->id }}" name="review_note" maxlength="500" placeholder="Alasan (opsional)"></div><button class="btn btn-danger btn-small" type="submit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>Tolak</button></form>
                    @else
                        <span class="subtle">{{ $item->review_note ?: 'Sudah diproses' }}</span>
                    @endif
                </td></tr>
            @empty
                <tr><td class="empty" colspan="6">Belum ada permintaan pergantian jadwal.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>
@endsection
