<?php

<<<<<<< HEAD
use App\Http\Controllers\Kas\AnggotaController;
use App\Http\Controllers\Kas\DashboardController;
use App\Http\Controllers\Kas\LaporanController;
use App\Http\Controllers\Kas\PembayaranController;
use App\Http\Controllers\Kas\PengeluaranController;
use App\Http\Controllers\Kas\PeriodeController;
use Illuminate\Support\Facades\Route;
=======
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MemoriLaporanController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SpotifyPlaylistController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
>>>>>>> 0fb82ff89cb7c82e3ad16464b64bd5802071d5ba

/*
|--------------------------------------------------------------------------
| Modul Kas Kelas (tanpa halaman login, auto-login sebagai bendahara)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
<<<<<<< HEAD
    return redirect()->route('kas.dashboard');
=======
    if (auth()->check()) {
        return redirect()->route(auth()->user()->dashboardRoute());
    }

    return redirect()->route('login');
>>>>>>> 0fb82ff89cb7c82e3ad16464b64bd5802071d5ba
})->name('home');

Route::prefix('kas')->name('kas.')->middleware('auto.kas')->group(function () {

<<<<<<< HEAD
    // Semua peran (setelah auto-login): dashboard dan daftar anggota
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
=======
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])->name('password.email');
>>>>>>> 0fb82ff89cb7c82e3ad16464b64bd5802071d5ba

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
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    });
});
<<<<<<< HEAD
=======

// Logout
Route::post('/logout', [LogoutController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard per level
Route::middleware(['auth', 'verified', 'level:1'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('dashboard.admin');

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
    Route::post('/agenda/status', [AgendaController::class, 'storeStatus'])->name('agenda.status.store');
    Route::delete('/agenda/status/{status}', [AgendaController::class, 'destroyStatus'])->name('agenda.status.destroy');
});

Route::middleware(['auth', 'verified', 'level:2'])->group(function () {
    Route::get('/user/dashboard', [DashboardController::class, 'user'])->name('dashboard.user');
});

// Jadwal, Agenda, Profil Pengguna & Memori Wall (semua user login terverifikasi)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal.index');
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/foto', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');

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
>>>>>>> 0fb82ff89cb7c82e3ad16464b64bd5802071d5ba
