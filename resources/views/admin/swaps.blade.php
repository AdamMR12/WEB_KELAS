@extends('layouts.app')

@section('title', 'Persetujuan Tukar Jadwal')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#0369A1]">Area Ketua Kelas</p>
            <h1 class="text-2xl font-bold text-[#0F172A]">Persetujuan Tukar Jadwal</h1>
            <p class="text-sm text-gray-600">Tinjau permintaan petugas. Persetujuan berlaku sementara untuk minggu ini saja; minggu depan jadwal otomatis kembali ke hari asal.</p>
        </div>
        <a href="{{ route('admin.pikets.index') }}" class="px-4 py-2 rounded-lg bg-[#DBEAFE] text-[#0369A1] text-sm font-semibold hover:bg-[#BFDBFE] transition shrink-0">
            Kembali ke Jadwal Piket
        </a>
    </div>

    <section class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#0F172A]">Semua Permintaan</h2>
            <span class="px-3 py-1 rounded-full bg-[#DBEAFE] text-[#0369A1] text-xs font-bold">{{ $permintaan->where('status', 'pending')->count() }} menunggu</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[#0369A1] text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Pemohon</th>
                        <th class="px-4 py-3">Jadwal Pemohon</th>
                        <th class="px-4 py-3">Jadwal Tujuan</th>
                        <th class="px-4 py-3">Alasan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($permintaan as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-bold text-[#0F172A]">{{ $item->requester->name }}</div>
                                <div class="text-xs text-slate-500">{{ $item->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div>{{ $item->requesterPiket->hari }} · {{ $item->requesterPiket->tugas }}</div>
                                <div class="text-xs text-slate-500">{{ $item->requesterPiket->waktu_pengambilan ? substr($item->requesterPiket->waktu_pengambilan, 0, 5) : '—' }}–{{ $item->requesterPiket->waktu_pengembalian ? substr($item->requesterPiket->waktu_pengembalian, 0, 5) : '—' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div>{{ $item->targetPiket->user?->name ?? $item->targetPiket->nama }} · {{ $item->targetPiket->hari }}</div>
                                <div class="text-xs text-slate-500">{{ $item->targetPiket->tugas }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $item->note ?: '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded text-xs font-bold {{ $item->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-[#B45309]') }}">
                                    {{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$item->status] ?? $item->status }}
                                </span>
                                @if ($item->berlaku_mulai && $item->berlaku_sampai)
                                    <div class="text-[11px] text-slate-500 mt-1">{{ $item->berlaku_mulai->format('d/m') }}–{{ $item->berlaku_sampai->format('d/m') }}</div>
                                @endif
                                @if ($item->reviewer)
                                    <div class="text-xs text-slate-500">oleh {{ $item->reviewer->name }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($item->status === 'pending')
                                    <div class="space-y-2">
                                        <form method="POST" action="{{ route('admin.swaps.approve', $item) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded bg-[#1D4ED8] text-white text-xs font-semibold hover:bg-[#1E40AF]">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.swaps.reject', $item) }}" class="flex items-center gap-1.5">
                                            @csrf
                                            <input name="review_note" maxlength="500" placeholder="Alasan (opsional)" class="rounded border border-blue-200 px-2 py-1 text-xs">
                                            <button type="submit" class="px-3 py-1.5 rounded bg-amber-100 text-[#B45309] text-xs font-semibold hover:bg-amber-200">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-500">{{ $item->review_note ?: 'Sudah diproses' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada permintaan pergantian jadwal.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
