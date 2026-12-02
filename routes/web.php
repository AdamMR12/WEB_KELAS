<?php

use App\Http\Controllers\Kas\AnggotaController;
use App\Http\Controllers\Kas\DashboardController;
use App\Http\Controllers\Kas\LaporanController;
use App\Http\Controllers\Kas\PembayaranController;
use App\Http\Controllers\Kas\PengeluaranController;
use App\Http\Controllers\Kas\PeriodeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Modul Kas Kelas (tanpa halaman login, auto-login sebagai bendahara)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('kas.dashboard');
})->name('home');

Route::prefix('kas')->name('kas.')->middleware('auto.kas')->group(function () {

    // Semua peran (setelah auto-login): dashboard dan daftar anggota
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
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
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    });
});
