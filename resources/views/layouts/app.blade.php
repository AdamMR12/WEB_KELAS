<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Web Kelas')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            200: '#BFDBFE',
                            300: '#93C5FD',
                            400: '#60A5FA',
                            500: '#3B82F6',
                            600: '#1D4ED8',
                            700: '#1E40AF',
                            800: '#1E3A8A',
                            900: '#0F172A',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glow-card { transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .glow-card:hover { transform: translateY(-2px); box-shadow: 0 12px 28px -10px rgba(29, 78, 216, 0.16); }
        @media print {
            .no-print { display: none !important; }
            body { background-color: #ffffff !important; color: #000000 !important; }
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] min-h-screen flex flex-col">

    @auth
        <div class="no-print">
            @include('partials.navbar')
        </div>
    @endauth

    <main class="flex-1 container mx-auto py-6 px-4">
        @if(session('success'))
            <div class="mb-4 p-3.5 bg-[#DBEAFE] border border-[#BFDBFE] text-[#1E3A8A] rounded-2xl text-sm font-medium flex items-center justify-between no-print">
                <span><i class="fa-solid fa-circle-check mr-2 text-[#1D4ED8]"></i>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-[#1D4ED8] hover:text-[#1E3A8A] font-bold px-2">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3.5 bg-red-50 border border-red-200 text-red-800 rounded-2xl text-sm font-medium flex items-center justify-between no-print">
                <span><i class="fa-solid fa-circle-exclamation mr-2 text-red-600"></i>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-800 font-bold px-2">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3.5 bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl text-xs sm:text-sm no-print">
                <p class="font-bold mb-1"><i class="fa-solid fa-triangle-exclamation mr-1.5 text-amber-600"></i>Mohon periksa input berikut:</p>
                <ul class="list-disc list-inside space-y-0.5 ml-2">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
