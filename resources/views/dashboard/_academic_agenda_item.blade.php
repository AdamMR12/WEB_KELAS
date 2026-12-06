@php
    $mulai = $agenda->tanggal->locale('id');
    $selesai = $agenda->tanggal_selesai?->locale('id');
@endphp
<li class="flex min-w-0 items-start gap-3 p-3 sm:gap-4 sm:p-4">
    <div class="w-12 shrink-0 text-center text-[#1E3A8A] sm:w-14" aria-hidden="true">
        <span class="block text-xl font-bold tabular-nums">{{ $mulai->format('d') }}</span>
        <span class="block text-xs font-semibold uppercase">{{ $mulai->translatedFormat('M') }}</span>
    </div>
    <div class="min-w-0">
        <p class="break-words font-semibold text-[#0F172A]">{{ $agenda->agendaAkademik->nama_agenda }}</p>
        <p class="mt-1 text-sm text-[#475569]">
            {{ $mulai->translatedFormat('d F Y') }}@if($selesai && !$selesai->isSameDay($mulai)) sampai {{ $selesai->translatedFormat('d F Y') }}@endif
        </p>
    </div>
</li>
