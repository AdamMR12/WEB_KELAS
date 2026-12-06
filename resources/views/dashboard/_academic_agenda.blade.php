<section class="rounded-lg bg-white p-4 shadow sm:p-6" aria-labelledby="academic-agenda-title">
    <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 id="academic-agenda-title" class="text-xl font-bold text-[#0F172A]">Agenda Akademik</h2>
            <p class="mt-1 text-sm text-[#475569]">Jadwal kegiatan akademik yang sedang berlangsung dan akan datang.</p>
        </div>
        @if($academicAgendas->isNotEmpty())
            <span class="self-start rounded-full bg-[#DBEAFE] px-3 py-1 text-sm font-semibold text-[#1E3A8A]">
                {{ $academicAgendas->count() }} agenda
            </span>
        @endif
    </div>

    @if($academicAgendas->isEmpty())
        <div class="rounded-lg border border-dashed border-[#BFDBFE] bg-[#F8FAFC] p-4">
            <p class="font-medium text-[#0F172A]">Belum ada agenda akademik mendatang.</p>
            <p class="mt-1 text-sm text-[#475569]">Agenda yang ditambahkan akan muncul di sini sesuai tanggalnya.</p>
        </div>
    @else
        <ol class="divide-y divide-gray-200 rounded-lg border border-gray-200">
            @foreach($academicAgendas->take(3) as $agenda)
                @include('dashboard._academic_agenda_item', ['agenda' => $agenda])
            @endforeach
        </ol>

        @if($academicAgendas->count() > 3)
            <details class="group mt-3">
                <summary class="inline-flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-lg border border-[#BFDBFE] px-4 py-2 text-sm font-semibold text-[#1D4ED8] hover:bg-[#EFF6FF] active:bg-[#DBEAFE] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1D4ED8] [&::-webkit-details-marker]:hidden">
                    <span class="group-open:hidden">Lihat semua agenda ({{ $academicAgendas->count() }})</span>
                    <span class="hidden group-open:inline">Tampilkan ringkas</span>
                    <svg class="h-4 w-4 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" /></svg>
                </summary>
                <ol class="mt-3 divide-y divide-gray-200 rounded-lg border border-gray-200">
                    @foreach($academicAgendas->skip(3) as $agenda)
                        @include('dashboard._academic_agenda_item', ['agenda' => $agenda])
                    @endforeach
                </ol>
            </details>
        @endif
    @endif

    <a href="{{ route('agenda.index', ['jenis' => 'AKADEMIK']) }}" class="mt-4 inline-flex min-h-11 items-center rounded-lg text-sm font-semibold text-[#1D4ED8] underline-offset-2 hover:underline active:text-[#1E3A8A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1D4ED8]">
        Buka halaman agenda akademik
    </a>
</section>
