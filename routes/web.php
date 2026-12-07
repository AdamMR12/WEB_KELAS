<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Jadwal\AgendaController;
use App\Http\Controllers\Jadwal\ScheduleController;
use App\Http\Controllers\Kas\AnggotaController;
use App\Http\Controllers\Kas\DashboardController as KasDashboardController;
use App\Http\Controllers\Kas\LaporanController as KasLaporanController;
use App\Http\Controllers\Kas\PembayaranController;
use App\Http\Controllers\Kas\PengeluaranController;
use App\Http\Controllers\Kas\PeriodeController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MemoriLaporanController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SpotifyPlaylistController;
use App\Http\Controllers\StrukturKelasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->dashboardRoute());
    }

    return redirect()->route('login');
})->name('home');

// Autentikasi & Lupa password (tamu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Modul Kas Kelas (tanpa halaman login, auto-login sebagai bendahara)
|--------------------------------------------------------------------------
*/

Route::prefix('kas')->name('kas.')->middleware('auto.kas')->group(function () {

    // Semua peran (setelah auto-login): dashboard dan daftar anggota
    Route::get('/', [KasDashboardController::class, 'index'])->name('dashboard');
    Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');

    // Admin: kelola data anggota
    Route::middleware('kas:admin')->group(function () {
        Route::post('/anggota', [AnggotaController::class, 'store'])->name('anggota.store');
        Route::put('/anggota/{anggota}', [AnggotaController::class, 'update'])->name('anggota.update');
        Route::patch('/anggota/{anggota}/nonaktif', [AnggotaController::class, 'nonaktifkan'])->name('anggota.nonaktif');
    });

    // Bendahara/admin: periode iuran, pembayaran, pengeluaran
    Route::middleware('kas:admin,bendahara')->group(function () {
        Route::get('/periode', [PeriodeController::class, 'index'])->name('periode.index');
        Route::post('/periode', [PeriodeController::class, 'store'])->name('periode.store');
        Route::put('/periode/{periode}', [PeriodeController::class, 'update'])->name('periode.update');
        Route::delete('/periode/{periode}', [PeriodeController::class, 'destroy'])->name('periode.destroy');

        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
        Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');

        Route::get('/pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
        Route::post('/pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');
        Route::put('/pengeluaran/{pengeluaran}', [PengeluaranController::class, 'update'])->name('pengeluaran.update');
        Route::delete('/pengeluaran/{pengeluaran}', [PengeluaranController::class, 'destroy'])->name('pengeluaran.destroy');
    });

    // Admin dan bendahara: laporan kas
    Route::middleware('kas:admin,bendahara')->group(function () {
        Route::get('/laporan', [KasLaporanController::class, 'index'])->name('laporan');
    });
});

// Logout
Route::post('/logout', [LogoutController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard, Jadwal/Agenda Admin & CRUD Struktur Kelas (level:1)
Route::middleware(['auth', 'verified', 'level:1'])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');

    Route::get('/jadwal/create', [ScheduleController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal', [ScheduleController::class, 'store'])->name('jadwal.store');
    Route::delete('/jadwal/{jadwalMk}', [ScheduleController::class, 'destroy'])->name('jadwal.destroy');
    Route::delete('/jadwal/matakuliah/{mataKuliah}', [ScheduleController::class, 'destroyMataKuliah'])->name('jadwal.mk.destroy');
    Route::delete('/jadwal/dosen/{dosen}', [ScheduleController::class, 'destroyDosen'])->name('jadwal.dosen.destroy');

    Route::get('/agenda/create', [AgendaController::class, 'create'])->name('agenda.create');
    Route::post('/agenda', [AgendaController::class, 'store'])->name('agenda.store');
    Route::delete('/agenda/{jadwalAgenda}', [AgendaController::class, 'destroy'])->name('agenda.destroy');

    Route::post('/agenda/kategori', [AgendaController::class, 'storeCategory'])->name('agenda.category.store');
    Route::delete('/agenda/kategori/{category}', [AgendaController::class, 'destroyCategory'])->name('agenda.category.destroy');

    // CRUD Profil Kelas (Kelompok 4)
    Route::resource('kelas', KelasController::class)->except(['index', 'show']);

    // CRUD Data Mahasiswa (Kelompok 4)
    Route::resource('mahasiswa', MahasiswaController::class)->except(['index', 'show']);

    // Atur Jabatan Pengurus & Dosen Pengampu (Kelompok 4)
    Route::post('/struktur-kelas/pengurus', [StrukturKelasController::class, 'storePengurus'])->name('struktur-kelas.pengurus.store');
    Route::put('/struktur-kelas/pengurus/{nim}', [StrukturKelasController::class, 'updatePengurus'])->name('struktur-kelas.pengurus.update');
    Route::delete('/struktur-kelas/pengurus/{nim}', [StrukturKelasController::class, 'destroyPengurus'])->name('struktur-kelas.pengurus.destroy');

    Route::post('/struktur-kelas/dosen', [StrukturKelasController::class, 'storeDosen'])->name('struktur-kelas.dosen.store');
    Route::put('/struktur-kelas/dosen/{kelasDosen}', [StrukturKelasController::class, 'updateDosen'])->name('struktur-kelas.dosen.update');
    Route::delete('/struktur-kelas/dosen/{kelasDosen}', [StrukturKelasController::class, 'destroyDosen'])->name('struktur-kelas.dosen.destroy');
});

Route::middleware(['auth', 'verified', 'level:2'])->group(function () {
    Route::get('/user/dashboard', [DashboardController::class, 'user'])->name('dashboard.user');
});

// Jadwal, Agenda, Profil Pengguna, Memori Wall & Modul Struktur Kelas (semua user login terverifikasi)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal.index');
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/foto', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::delete('/profile/cv', [ProfileController::class, 'destroyCv'])->name('profile.cv.destroy');

    // Playlist Spotify Mingguan di Dashboard
    Route::post('/spotify-playlist', [SpotifyPlaylistController::class, 'store'])->name('spotify.store');
    Route::delete('/spotify-playlist', [SpotifyPlaylistController::class, 'destroy'])->name('spotify.destroy');

    // Memori Wall: Album, Media, Pesan & Laporan
    Route::get('/album', [AlbumController::class, 'index'])->name('album.index');
    Route::get('/album/{album}', [AlbumController::class, 'show'])->whereNumber('album')->name('album.show');

    Route::post('/album/{album}/media', [MediaController::class, 'store'])->whereNumber('album')->name('media.store');
    Route::put('/media/{media}', [MediaController::class, 'update'])->whereNumber('media')->name('media.update');
    Route::delete('/media/{media}', [MediaController::class, 'destroy'])->whereNumber('media')->name('media.destroy');

    Route::get('/pesan', [PesanController::class, 'index'])->name('pesan.index');
    Route::post('/pesan', [PesanController::class, 'store'])->name('pesan.store');
    Route::delete('/pesan/{pesan}', [PesanController::class, 'destroy'])->whereNumber('pesan')->name('pesan.destroy');

    Route::post('/laporan', [MemoriLaporanController::class, 'store'])->name('laporan.store');

    // Modul Kelompok 4 (Read Profil Kelas, Mahasiswa, Struktur Kelas & Generate Laporan Kelas)
    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::get('/kelas/{kela}', [KelasController::class, 'show'])->name('kelas.show');

    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'show'])->name('mahasiswa.show');

    Route::get('/struktur-kelas', [StrukturKelasController::class, 'index'])->name('struktur-kelas.index');

    Route::get('/laporan-kelas', [LaporanController::class, 'index'])->name('laporan-kelas.index');
    Route::get('/laporan-kelas/mahasiswa/pdf', [LaporanController::class, 'mahasiswaPdf'])->name('laporan-kelas.mahasiswa.pdf');
    Route::get('/laporan-kelas/mahasiswa/excel', [LaporanController::class, 'mahasiswaExcel'])->name('laporan-kelas.mahasiswa.excel');
    Route::get('/laporan-kelas/word', [LaporanController::class, 'exportWord'])->name('laporan-kelas.word');
    Route::get('/laporan-kelas/kelas/pdf', [LaporanController::class, 'kelasPdf'])->name('laporan-kelas.kelas.pdf');

    // Admin Memori Wall
    Route::middleware('level:1')->group(function () {
        Route::get('/album/create', [AlbumController::class, 'create'])->name('album.create');
        Route::post('/album', [AlbumController::class, 'store'])->name('album.store');
        Route::get('/album/{album}/edit', [AlbumController::class, 'edit'])->whereNumber('album')->name('album.edit');
        Route::put('/album/{album}', [AlbumController::class, 'update'])->whereNumber('album')->name('album.update');
        Route::delete('/album/{album}', [AlbumController::class, 'destroy'])->whereNumber('album')->name('album.destroy');

        Route::get('/laporan', [MemoriLaporanController::class, 'index'])->name('laporan.index');
        Route::patch('/laporan/{laporan}/tindak', [MemoriLaporanController::class, 'tindak'])->whereNumber('laporan')->name('laporan.tindak');
        Route::patch('/laporan/{laporan}/tolak', [MemoriLaporanController::class, 'tolak'])->whereNumber('laporan')->name('laporan.tolak');
    });
});

// Verifikasi email
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
        ->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});
