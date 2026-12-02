<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PengambilanController;
use App\Http\Controllers\PiketController;
use App\Http\Controllers\PetugasDashboardController;
use App\Http\Controllers\PiketSwapController;

Route::get('/', fn () => auth()->check()
	? redirect()->route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'petugas.dashboard')
	: redirect()->route('login'));

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->middleware('guest')->name('login.store');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
Route::get('/notifications', [NotificationController::class, 'index'])
	->middleware('auth')
	->name('notifications.index');
Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])
	->middleware('auth')
	->name('notifications.read');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
	Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
	Route::post('/petugas', [AdminDashboardController::class, 'storePetugas'])->name('petugas.store');
	Route::patch('/petugas/{user}', [AdminDashboardController::class, 'updatePetugas'])->name('petugas.update');
	Route::delete('/petugas/{user}', [AdminDashboardController::class, 'destroyPetugas'])->name('petugas.destroy');
	Route::resource('pikets', PiketController::class)->except('show');
	Route::get('/tukar-jadwal', [PiketSwapController::class, 'adminIndex'])->name('swaps.index');
	Route::post('/tukar-jadwal/{swapRequest}/setujui', [PiketSwapController::class, 'approve'])->name('swaps.approve');
	Route::post('/tukar-jadwal/{swapRequest}/tolak', [PiketSwapController::class, 'reject'])->name('swaps.reject');
});

Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:petugas'])->group(function () {
	Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
	Route::post('/pengambilan/ambil', [PengambilanController::class, 'ambil'])->name('pengambilan.ambil');
	Route::post('/pengambilan/kembalikan', [PengambilanController::class, 'kembalikan'])->name('pengambilan.kembalikan');
	Route::post('/papan-tulis/selesai', [PengambilanController::class, 'selesaiPapanTulis'])->name('papan-tulis.selesai');
	Route::get('/tukar-jadwal', [PiketSwapController::class, 'petugasIndex'])->name('swaps.index');
	Route::post('/tukar-jadwal', [PiketSwapController::class, 'store'])->name('swaps.store');
	Route::delete('/tukar-jadwal/{swapRequest}', [PiketSwapController::class, 'cancel'])->name('swaps.cancel');
});
