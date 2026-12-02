@extends('layouts.app')

@section('title', 'Login - Web Kelas')

@section('content')
<div class="min-h-[calc(100vh-3rem)] flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <h1 class="text-2xl font-bold mb-6 text-center">Login</h1>

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40 focus:border-[#1D4ED8]">
        </div>
        <div>
            <label class="block text-sm mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40 focus:border-[#1D4ED8]">
        </div>

        {{-- <div class="text-right text-sm">
            <a href="{{ route('password.request') }}" class="text-[#1D4ED8] hover:underline">Lupa password?</a>
        </div> --}}

        <button class="w-full bg-[#1D4ED8] text-white py-2 rounded hover:bg-[#1E40AF] transition cursor-pointer">Masuk</button>
    </form>

        <p class="text-xs text-center text-slate-500 mt-4">
            Khusus anggota kelas. Hubungi admin kelas jika membutuhkan akses.
        </p>
    </div>
</div>
@endsection