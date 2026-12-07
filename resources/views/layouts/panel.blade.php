<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta name='csrf-token' content='{{ csrf_token() }}'>
    <title>@yield('title', 'Ruang 2A')</title>

    <link rel='preconnect' href='https://fonts.googleapis.com'>
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
    <link href='https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700&family=Hanken+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap' rel='stylesheet'>

    <script src='https://cdn.tailwindcss.com'></script>
    <script>
        // Palet dipetakan ulang agar view panel (indigo/slate/gray) ikut tema baru.
        // Hanya berlaku untuk layout panel, halaman login/register tidak terpengaruh.
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Hanken Grotesk', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'ui-monospace', 'monospace'],
                        display: ['Bricolage Grotesque', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        indigo: {
                            50: '#eef6f5', 100: '#d5e9e6', 200: '#aed3ce', 300: '#7fb8b1', 400: '#4f9a92',
                            500: '#327d76', 600: '#276660', 700: '#21524f', 800: '#1e4240', 900: '#1b3836', 950: '#0e1f1e',
                        },
                        slate: {
                            50: '#faf8f5', 100: '#f3efe9', 200: '#e6e0d6', 300: '#d3cabc', 400: '#a89f90',
                            500: '#7d7566', 600: '#5f584c', 700: '#4a443a', 800: '#332f28', 900: '#221f1a', 950: '#141210',
                        },
                        gray: {
                            50: '#faf8f5', 100: '#f3efe9', 200: '#e6e0d6', 300: '#d3cabc', 400: '#a89f90',
                            500: '#7d7566', 600: '#5f584c', 700: '#4a443a', 800: '#332f28', 900: '#221f1a', 950: '#141210',
                        },
                    },
                },
            },
        };

        // Tentukan status sidebar sebelum halaman digambar agar tidak berkedip.
        (function () {
            var open = window.innerWidth >= 1024;
            try {
                var saved = localStorage.getItem('mw_sidebar');
                if (saved !== null && window.innerWidth >= 1024) { open = saved === '1'; }
            } catch (e) {}
            if (open) { document.documentElement.classList.add('sb-open'); }
        })();
    </script>

    <style>
        body {
            font-family: 'Hanken Grotesk', ui-sans-serif, system-ui, sans-serif;
            color: #332f28;
            background-color: #f6f2eb;
            -webkit-font-smoothing: antialiased;
            font-variant-numeric: tabular-nums;
        }
        h1, h2 {
            font-family: 'Bricolage Grotesque', ui-sans-serif, system-ui, sans-serif;
            font-weight: 600;
            letter-spacing: -0.025em;
        }
        ::selection { background: #f5c46a; color: #221f1a; }
        *:focus-visible { outline: 2px solid #327d76; outline-offset: 2px; }
        .shadow-sm { box-shadow: 0 1px 0 rgba(34, 31, 26, .04), 0 1px 3px rgba(34, 31, 26, .06) !important; }
        .shadow-md { box-shadow: 0 2px 4px rgba(34, 31, 26, .05), 0 10px 24px -8px rgba(34, 31, 26, .14) !important; }
        .shadow-lg { box-shadow: 0 4px 8px rgba(34, 31, 26, .06), 0 24px 48px -16px rgba(14, 31, 30, .35) !important; }
        input, select, textarea { background-color: #fffdf9; }

        /* Bentuk lebih tegas: kurangi kesan "semua serba bulat" */
        .rounded-3xl { border-radius: 1rem !important; }
        .rounded-2xl { border-radius: .75rem !important; }
        .rounded-xl  { border-radius: .5rem !important; }
        .rounded-lg  { border-radius: .375rem !important; }

        /* NIM dan angka pakai mono agar rapi sejajar */
        .font-mono { font-family: 'JetBrains Mono', ui-monospace, monospace !important; letter-spacing: -0.01em; }
        input::placeholder, textarea::placeholder { color: #a89f90; }

        /* Sidebar buka-tutup */
        #sidebar { transform: translateX(-100%); transition: transform .25s ease; }
        .sb-open #sidebar { transform: translateX(0); }
        #sb-overlay { opacity: 0; pointer-events: none; transition: opacity .25s ease; }
        .sb-open #sb-overlay { opacity: 1; pointer-events: auto; }
        #panel-content { transition: margin-left .25s ease; }
        @media (min-width: 1024px) {
            .sb-open #panel-content { margin-left: 16rem; }
            #sb-overlay { display: none; }
        }
    </style>
</head>
<body class='min-h-screen'>

@php
    // Judul header: ambil bagian sebelum tanda strip (termasuk yang encoding-nya rusak).
    $rawTitle = html_entity_decode($__env->yieldContent('title') ?: 'Ruang 2A', ENT_QUOTES, 'UTF-8');
    $headerTitle = trim(preg_split('/\s+(?:\x{00E2}\S{1,3}|\x{2014}|\x{2013})\s+/u', $rawTitle)[0]);
    $dashActive = request()->routeIs('dashboard.*');
@endphp

{{-- Overlay (hanya mobile) --}}
<div id='sb-overlay' class='fixed inset-0 z-40 bg-indigo-950/50' onclick='toggleSidebar()'></div>

{{-- Sidebar --}}
<aside id='sidebar' class='fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-indigo-950 text-indigo-50'>
    <div class='flex h-16 shrink-0 items-center justify-between border-b border-white/10 px-5'>
        <a href='{{ route(auth()->user()->dashboardRoute()) }}' class='inline-flex items-center gap-2.5'>
            <span class='flex h-8 w-8 items-center justify-center rounded-lg bg-amber-400 font-display text-lg font-bold leading-none text-indigo-950'>R</span>
            <span class='font-display text-lg font-semibold tracking-tight text-white'>Ruang 2A</span>
        </a>
        <button type='button' onclick='toggleSidebar()' class='rounded-lg p-1.5 text-indigo-200 hover:bg-white/10 hover:text-white' aria-label='Tutup sidebar'>
            <svg class='h-5 w-5' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M11 19l-7-7 7-7m8 14l-7-7 7-7'/></svg>
        </button>
    </div>

    {{-- Menu dibaca dari config/modul_kelas.php --}}
    <nav class='flex-1 overflow-y-auto px-3 pb-4 pt-3'>
        <p class='px-3 pb-2 text-[10px] font-semibold uppercase tracking-widest text-indigo-400'>Utama</p>
        <a href='{{ route(auth()->user()->dashboardRoute()) }}'
           class='group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition-colors {{ $dashActive ? 'bg-white/10 font-semibold text-white' : 'text-indigo-200 hover:bg-white/5 hover:text-white' }}'>
            @if($dashActive)
                <span class='absolute inset-y-2 left-0 w-1 rounded-r-full bg-amber-400'></span>
            @endif
            <svg class='h-5 w-5 shrink-0 {{ $dashActive ? 'text-amber-400' : 'text-indigo-300 group-hover:text-white' }}' fill='none' stroke='currentColor' stroke-width='1.8' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'/></svg>
            Dashboard
        </a>

        @foreach(config('modul_kelas.groups', []) as $group)
            <p class='px-3 pb-2 pt-5 text-[10px] font-semibold uppercase tracking-widest text-indigo-400'>{{ $group['title'] }}</p>

            @foreach($group['items'] as $item)
                @php
                    $ready  = \Illuminate\Support\Facades\Route::has($item['route']);
                    $active = $ready && request()->routeIs($item['match']);
                @endphp

                @if($ready)
                    <a href='{{ route($item['route']) }}'
                       class='group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition-colors {{ $active ? 'bg-white/10 font-semibold text-white' : 'text-indigo-200 hover:bg-white/5 hover:text-white' }}'>
                        @if($active)
                            <span class='absolute inset-y-2 left-0 w-1 rounded-r-full bg-amber-400'></span>
                        @endif
                        <svg class='h-5 w-5 shrink-0 {{ $active ? 'text-amber-400' : 'text-indigo-300 group-hover:text-white' }}' fill='none' stroke='currentColor' stroke-width='1.8' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='{{ $item['icon'] }}'/></svg>
                        {{ $item['label'] }}
                    </a>
                @else
                    <div class='flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-indigo-400/70' title='Segera, modul Kelompok {{ $item['kelompok'] }}'>
                        <svg class='h-5 w-5 shrink-0' fill='none' stroke='currentColor' stroke-width='1.8' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='{{ $item['icon'] }}'/></svg>
                        {{ $item['label'] }}
                        <span class='ml-auto h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-400/50' title='Segera'></span>
                    </div>
                @endif
            @endforeach
        @endforeach
    </nav>

    <div class='shrink-0 border-t border-white/10 p-4'>
        <div class='flex items-center gap-3'>
            <div class='flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-400 font-bold text-indigo-950'>
                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class='min-w-0 leading-tight'>
                <div class='truncate text-sm font-semibold text-white'>{{ auth()->user()->name }}</div>
                <div class='text-[11px] text-indigo-300'>{{ auth()->user()->level_label }}</div>
            </div>
        </div>
        <form method='POST' action='{{ route('logout') }}' class='mt-3'>
            @csrf
            <button class='w-full rounded-lg border border-white/15 px-3 py-2 text-xs font-medium text-indigo-100 transition hover:bg-white/10 hover:text-white'>Keluar</button>
        </form>
    </div>
</aside>

{{-- Konten --}}
<div id='panel-content' class='flex min-h-screen flex-col'>
    <header class='sticky top-0 z-30 flex h-14 items-center gap-3 border-b border-slate-200 bg-slate-50/90 px-4 backdrop-blur sm:px-6'>
        <button type='button' onclick='toggleSidebar()' class='rounded-lg p-2 text-slate-700 hover:bg-slate-200/70' aria-label='Buka atau tutup sidebar'>
            <svg class='h-5 w-5' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M4 6h16M4 12h16M4 18h16'/></svg>
        </button>
        <span class='font-display text-base font-semibold text-slate-800'>{{ $headerTitle }}</span>
    </header>

    <main class='mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6'>
        @if(session('success'))
            <div class='mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 border-l-4 border-l-emerald-500 bg-emerald-50 px-4 py-3 text-sm text-emerald-900'>{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class='mb-6 flex items-start gap-3 rounded-xl border border-rose-200 border-l-4 border-l-rose-500 bg-rose-50 px-4 py-3 text-sm text-rose-900'>{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    function toggleSidebar() {
        var open = document.documentElement.classList.toggle('sb-open');
        try { localStorage.setItem('mw_sidebar', open ? '1' : '0'); } catch (e) {}
    }
</script>
</body>
</html>
