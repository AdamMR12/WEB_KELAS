@extends('layouts.app')

@section('title', 'Kelola & Buat Akun - Web Kelas')

@section('content')
<div class="space-y-6">
    {{-- Hero Strip --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-semibold tracking-widest uppercase text-[#1D4ED8] mb-0.5">AREA ADMIN · SI 2A</p>
            <h1 class="text-xl md:text-2xl font-bold text-[#0F172A] tracking-tight">Kelola &amp; Buat Akun Kelas</h1>
            <p class="text-[#475569] text-xs mt-0.5">Buat akun baru untuk anggota kelas dan kelola status verifikasi Gmail.</p>
        </div>

        <a href="{{ route('dashboard.admin') }}"
           class="px-4 py-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-semibold transition self-start md:self-auto shadow-xs">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl text-sm">
            <p class="font-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Buat Akun Baru --}}
    <div class="bg-white rounded-3xl p-5 md:p-7 shadow-sm border border-gray-200">
        <h2 class="text-base font-bold text-[#0F172A] mb-1">Buat Akun Baru</h2>
        <p class="text-xs text-[#475569] mb-4">Registrasi publik dinonaktifkan. Hanya admin kelas yang dapat menambahkan akun baru.</p>

        <form method="POST" action="{{ route('admin.users.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       placeholder="Contoh: Siti Aminah"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/30">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email (Gmail)</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       placeholder="contoh@gmail.com"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/30">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password Awal</label>
                <input type="text" id="password" name="password" required minlength="8"
                       placeholder="Minimal 8 karakter"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/30">
            </div>

            <div>
                <label for="level" class="block text-sm font-medium text-gray-700 mb-1">Peran / Level</label>
                <select id="level" name="level" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/30">
                    <option value="{{ \App\Models\User::LEVEL_USER }}" @selected(old('level', \App\Models\User::LEVEL_USER) == \App\Models\User::LEVEL_USER)>Mahasiswa (User Biasa)</option>
                    <option value="{{ \App\Models\User::LEVEL_ADMIN }}" @selected(old('level') == \App\Models\User::LEVEL_ADMIN)>Admin Kelas</option>
                </select>
            </div>

            <div class="md:col-span-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer select-none">
                    <input type="checkbox" name="auto_verify" value="1" @checked(old('auto_verify', true))
                           class="rounded border-gray-300 text-[#1D4ED8] focus:ring-[#1D4ED8]">
                    <span>Langsung tandai Gmail terverifikasi (user bisa langsung login)</span>
                </label>

                <button type="submit"
                        class="px-5 py-2.5 rounded-full bg-[#1D4ED8] text-white text-sm font-semibold hover:bg-[#1E40AF] transition shadow-xs cursor-pointer">
                    + Buat Akun
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Akun --}}
    <div class="bg-white rounded-3xl p-5 md:p-7 shadow-sm border border-gray-200">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <h2 class="text-base font-bold text-[#0F172A]">Daftar Akun ({{ $users->total() }})</h2>

            <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email..."
                       class="rounded-full border border-gray-300 px-4 py-1.5 text-xs focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]">
                <button type="submit"
                        class="px-4 py-1.5 rounded-full bg-[#DBEAFE] text-[#1E3A8A] text-xs font-semibold hover:bg-[#BFDBFE] transition cursor-pointer">
                    Cari
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs uppercase text-[#475569]">
                        <th class="py-3 pr-4">Nama &amp; NIM</th>
                        <th class="py-3 pr-4">Email (Gmail)</th>
                        <th class="py-3 pr-4">Level</th>
                        <th class="py-3 pr-4">Verifikasi</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-[#F8FAFC]">
                            <td class="py-3 pr-4">
                                <p class="font-semibold text-[#0F172A]">{{ $u->name }}</p>
                                <p class="text-xs text-[#475569]">
                                    {{ $u->mahasiswa?->NIM ? 'NIM ' . $u->mahasiswa->NIM : 'Belum isi profil mahasiswa' }}
                                </p>
                            </td>
                            <td class="py-3 pr-4 text-xs text-gray-700">{{ $u->email }}</td>
                            <td class="py-3 pr-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $u->isAdmin() ? 'bg-[#DBEAFE] text-[#1E3A8A]' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $u->level_label }}
                                </span>
                            </td>
                            <td class="py-3 pr-4">
                                @if($u->hasVerifiedEmail())
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-green-100 text-green-800">Terverifikasi</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">Belum Verif</span>
                                @endif
                            </td>
                            <td class="py-3 pr-4">
                                @if($u->is_active)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-green-100 text-green-800">Aktif</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-800">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    @if(! $u->hasVerifiedEmail())
                                        <form method="POST" action="{{ route('admin.users.verify', $u) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1 rounded-full bg-[#DBEAFE] text-[#1E3A8A] text-xs font-semibold hover:bg-[#BFDBFE] transition cursor-pointer">
                                                Verifikasi
                                            </button>
                                        </form>
                                    @endif

                                    @if($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.toggle-active', $u) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1 rounded-full border text-xs font-semibold transition cursor-pointer {{ $u->is_active ? 'border-red-200 text-red-600 hover:bg-red-50' : 'border-green-200 text-green-700 hover:bg-green-50' }}">
                                                {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm text-gray-500">Tidak ada akun yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</div>
@endsection
