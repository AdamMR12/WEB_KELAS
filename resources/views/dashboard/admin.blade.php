@extends('layouts.app')

@section('title', 'Dashboard Admin - Web Kelas')

@section('content')
<div class="space-y-6">
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold mb-1">Dashboard Admin</h1>
            <p class="text-gray-600">
                Halo, {{ $user->name }}. Anda login sebagai <strong>Admin</strong>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 self-start">
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-[#DBEAFE] text-[#1E3A8A] text-sm font-semibold rounded-lg hover:bg-[#BFDBFE] transition">
                + Kelola &amp; Buat Akun
            </a>

            <a href="{{ route('profile.edit') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-[#1D4ED8] text-white text-sm font-medium rounded-lg hover:bg-[#1E40AF] transition">
                {{ $user->mahasiswa ? 'Edit Profil Mahasiswa' : 'Lengkapi Profil Mahasiswa' }}
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-4 bg-[#DBEAFE]/60 border border-[#BFDBFE]/60 rounded-lg">
            <p class="text-sm text-gray-600">Total User</p>
            <p class="text-3xl font-bold text-[#1E3A8A]">{{ \App\Models\User::count() }}</p>
        </div>
        <div class="p-4 bg-green-50 rounded-lg">
            <p class="text-sm text-gray-600">User Aktif</p>
            <p class="text-3xl font-bold text-green-700">{{ \App\Models\User::active()->count() }}</p>
        </div>
        <div class="p-4 bg-amber-50 rounded-lg">
            <p class="text-sm text-gray-600">Belum Verifikasi Email</p>
            <p class="text-3xl font-bold text-amber-700">
                {{ \App\Models\User::whereNull('email_verified_at')->count() }}
            </p>
        </div>
    </div>
</div>

@include('dashboard._piket')

@include('dashboard._academic_agenda')

@include('dashboard._birthdays')

@include('dashboard._spotify')
</div>
@endsection
