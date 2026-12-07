@extends('layouts.app')

@section('title', 'Profil Saya - Web Kelas')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    {{-- Header Status Profil --}}
    <div class="bg-white rounded-lg shadow p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            @if($mahasiswa?->foto_url)
                <img src="{{ $mahasiswa->foto_url }}" alt="Foto {{ $mahasiswa->Nama_Mahasiswa }}"
                     class="h-16 w-16 rounded-full object-cover border border-gray-200 shrink-0">
            @else
                <div class="h-16 w-16 rounded-full bg-[#1D4ED8] text-white flex items-center justify-center text-xl font-bold shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-[#1D4ED8]">Profil Pengguna &amp; Mahasiswa</p>
                <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                <p class="text-sm text-gray-600">{{ $user->email }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            @if($mahasiswa)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                    Terhubung ke Mahasiswa ({{ $mahasiswa->NIM }})
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                    Profil Mahasiswa Belum Diisi
                </span>
            @endif
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
            <p class="font-semibold text-sm mb-1">Terdapat kesalahan pada data yang dikirim:</p>
            <ul class="list-disc list-inside text-sm space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($mahasiswa?->pengurus)
        <div class="bg-[#DBEAFE]/60 border border-[#BFDBFE] rounded-lg p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm text-[#1E3A8A]">
            <div>
                <span class="font-semibold">Status Pengurus Kelas:</span>
                {{ $mahasiswa->pengurus->jabatan?->Nama_Jabatan ?? 'Pengurus' }}
            </div>
            @if($mahasiswa->pengurus->No_WhatsApp)
                <div class="text-[#1D4ED8]">WA Pengurus: {{ $mahasiswa->pengurus->No_WhatsApp }}</div>
            @endif
        </div>
    @endif

    {{-- Form Utama Profil --}}
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Informasi Akun --}}
            <div>
                <h2 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">Informasi Akun</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Tampilan Akun</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40 focus:border-[#1D4ED8]">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">No. HP / WhatsApp</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890"
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40 focus:border-[#1D4ED8]">
                    </div>
                </div>
            </div>

            {{-- Biodata Mahasiswa --}}
            <div>
                <h2 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">Data Mahasiswa</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nim" class="block text-sm font-medium text-gray-700 mb-1">NIM</label>
                        <input type="text" id="nim" name="nim" value="{{ old('nim', $mahasiswa?->NIM) }}" required maxlength="15"
                               placeholder="Contoh: 10112001"
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40 focus:border-[#1D4ED8]">
                    </div>

                    <div>
                        <label for="nama_mahasiswa" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap Mahasiswa</label>
                        <input type="text" id="nama_mahasiswa" name="nama_mahasiswa"
                               value="{{ old('nama_mahasiswa', $mahasiswa?->Nama_Mahasiswa ?? $user->name) }}" required maxlength="100"
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40 focus:border-[#1D4ED8]">
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                               value="{{ old('tanggal_lahir', $mahasiswa?->Tanggal_Lahir?->format('Y-m-d')) }}" required
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40 focus:border-[#1D4ED8]">
                    </div>

                    <div>
                        <label for="id_kelas" class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                        <select id="id_kelas" name="id_kelas" required
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40 focus:border-[#1D4ED8]">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->ID_Kelas }}"
                                    @selected(old('id_kelas', $mahasiswa?->ID_Kelas) === $kelas->ID_Kelas)>
                                    {{ $kelas->Nama_Kelas }} — {{ $kelas->Program_Studi }} ({{ $kelas->Angkatan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="alamat_domisili" class="block text-sm font-medium text-gray-700 mb-1">Alamat Domisili (opsional)</label>
                        <textarea id="alamat_domisili" name="alamat_domisili" rows="2" maxlength="500"
                                  placeholder="Contoh: Jl. Brigjen Katamso No. 12, Subang"
                                  class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40 focus:border-[#1D4ED8]">{{ old('alamat_domisili', $mahasiswa?->Alamat_Domisili) }}</textarea>
                    </div>

                    <div>
                        <label for="foto" class="block text-sm font-medium text-gray-700 mb-1">Foto Profil (opsional, maks. 2 MB)</label>
                        <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-medium file:bg-[#DBEAFE] file:text-[#1E3A8A] hover:file:bg-[#BFDBFE]">
                    </div>

                    <div>
                        <label for="cv" class="block text-sm font-medium text-gray-700 mb-1">Upload CV (opsional, PDF/DOC/DOCX maks. 5 MB)</label>
                        @if($mahasiswa?->cv_url)
                            <div class="mb-2 text-xs">
                                <a href="{{ $mahasiswa->cv_url }}" target="_blank" rel="noopener" class="text-emerald-700 font-semibold hover:underline">
                                    Lihat / Unduh CV Saat Ini &rarr;
                                </a>
                            </div>
                        @endif
                        <input type="file" id="cv" name="cv" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                               class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-medium file:bg-emerald-50 file:text-emerald-800 hover:file:bg-emerald-100">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-2 border-t">
                <a href="{{ route($user->dashboardRoute()) }}" class="text-sm text-gray-600 hover:text-gray-900 hover:underline">
                    &larr; Kembali ke Dashboard
                </a>

                <button type="submit"
                        class="px-5 py-2.5 bg-[#1D4ED8] text-white text-sm font-medium rounded-lg hover:bg-[#1E40AF] transition cursor-pointer">
                    Simpan Profil
                </button>
            </div>
        </form>

        @if($mahasiswa?->Foto || $mahasiswa?->CV)
            <div class="mt-4 pt-4 border-t flex flex-wrap justify-end gap-4">
                @if($mahasiswa?->Foto)
                    <form method="POST" action="{{ route('profile.photo.destroy') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus foto profil saat ini?')"
                                class="text-xs text-red-600 hover:text-red-700 hover:underline cursor-pointer">
                            Hapus Foto Profil
                        </button>
                    </form>
                @endif

                @if($mahasiswa?->CV)
                    <form method="POST" action="{{ route('profile.cv.destroy') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus file CV saat ini?')"
                                class="text-xs text-red-600 hover:text-red-700 hover:underline cursor-pointer">
                            Hapus File CV
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
