@if (session('status'))
    <div class="mb-5 flex items-center gap-2 rounded-xl border border-[#BFDBFE] bg-[#DBEAFE] px-4 py-3 text-sm font-medium text-[#1E3A8A]">
        <span>✓</span>
        <span>{{ session('status') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        <ul class="list-inside list-disc space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
