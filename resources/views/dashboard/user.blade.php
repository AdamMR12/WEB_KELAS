@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-2">Dashboard</h1>
        <p class="text-gray-600 mb-6">
            Halo, {{ $user->name }}. Selamat datang di <strong>Web Kelas</strong>.
        </p>

        @if($user->mahasiswa)
            <div class="p-4 bg-[#DBEAFE]/50 border border-[#BFDBFE] rounded-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    @if($user->mahasiswa->foto_url)
                        <img src="{{ $user->mahasiswa->foto_url }}" alt="Foto {{ $user->mahasiswa->Nama_Mahasiswa }}"
                             class="h-14 w-14 rounded-full object-cover border border-[#BFDBFE] shrink-0">
                    @else
                        <div class="h-14 w-14 rounded-full bg-[#1D4ED8] text-white flex items-center justify-center text-lg font-bold shrink-0">
                            {{ strtoupper(substr($user->mahasiswa->Nama_Mahasiswa, 0, 1)) }}
                        </div>
                    @endif
                    <div class="text-sm text-gray-700 space-y-0.5">
                        <p class="font-bold text-gray-900 text-base">{{ $user->mahasiswa->Nama_Mahasiswa }}</p>
                        <p>NIM: <span class="font-medium">{{ $user->mahasiswa->NIM }}</span></p>
                        <p>
                            Kelas: <span class="font-medium">{{ $user->mahasiswa->kelas?->Nama_Kelas ?? '-' }}</span>
                            @if($user->mahasiswa->kelas?->Program_Studi)
                                ({{ $user->mahasiswa->kelas->Program_Studi }})
                            @endif
                        </p>
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-[#1D4ED8] text-white text-sm font-medium rounded-lg hover:bg-[#1E40AF] transition">
                    Edit Profil
                </a>
            </div>
        @else
            <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="text-sm text-amber-900">
                    <p class="font-semibold">Profil mahasiswa Anda belum dilengkapi.</p>
                    <p class="text-amber-700">Lengkapi NIM, tanggal lahir, kelas, dan foto profil agar akun Anda terhubung dengan data kelas.</p>
                </div>
                <a href="{{ route('profile.edit') }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-amber-600 text-white text-sm font-medium rounded-lg hover:bg-amber-700 transition shrink-0">
                    Lengkapi Profil
                </a>
            </div>
        @endif
    </div>

    @include('dashboard._piket')

@include('dashboard._academic_agenda')

    @include('dashboard._birthdays')

    @include('dashboard._spotify')
</div>
@endsection
