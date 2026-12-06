<?php

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PengambilanController;
use App\Http\Controllers\PetugasDashboardController;
use App\Http\Controllers\PiketController;
use App\Http\Controllers\PiketSwapController;
use Illuminate\Support\Facades\Route;

// Modul Jadwal Piket Kelas (terintegrasi dengan autentikasi Web Kelas)
Route::middleware(['auth', 'verified'])->group(function () {
    // Admin / Ketua Kelas (level:1)
    Route::middleware('level:1')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('pikets', PiketController::class)->except('show');
        Route::get('/tukar-jadwal', [PiketSwapController::class, 'adminIndex'])->name('swaps.index');
        Route::post('/tukar-jadwal/{swapRequest}/setujui', [PiketSwapController::class, 'approve'])->name('swaps.approve');
        Route::post('/tukar-jadwal/{swapRequest}/tolak', [PiketSwapController::class, 'reject'])->name('swaps.reject');
    });

    // Petugas / Anggota Kelas (semua user login)
    Route::prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/piket', [PetugasDashboardController::class, 'index'])->name('dashboard');
        Route::post('/pengambilan/ambil', [PengambilanController::class, 'ambil'])->name('pengambilan.ambil');
        Route::post('/pengambilan/kembalikan', [PengambilanController::class, 'kembalikan'])->name('pengambilan.kembalikan');
        Route::post('/papan-tulis/selesai', [PengambilanController::class, 'selesaiPapanTulis'])->name('papan-tulis.selesai');
        Route::get('/tukar-jadwal', [PiketSwapController::class, 'petugasIndex'])->name('swaps.index');
        Route::post('/tukar-jadwal', [PiketSwapController::class, 'store'])->name('swaps.store');
        Route::delete('/tukar-jadwal/{swapRequest}', [PiketSwapController::class, 'cancel'])->name('swaps.cancel');
    });

    Route::get('/piket-notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/piket-notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
});
