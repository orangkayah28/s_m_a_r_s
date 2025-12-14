<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WarkahController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});



Route::middleware('auth')->group(function () {

    // Dashboard
    // Route::get('/dashboard', fn () => view('dashboard'))
    //     ->name('dashboard');

    Route::get('/dashboard', [WarkahController::class, 'dashboard'])
        ->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Warkah
    Route::get('/warkah', [WarkahController::class, 'index'])
        ->name('warkah.index');

    Route::get('/warkah/input', [WarkahController::class, 'create'])
        ->name('warkah.input');

    Route::post('/warkah/input', [WarkahController::class, 'store'])
        ->name('warkah.store');

    Route::get('/warkah/cari', fn () => view('warkah.cari'))
        ->name('warkah.cari');

    // Pengguna
    Route::get('/pengguna', fn () => view('pengguna.index'))
        ->name('pengguna.index');

    Route::get('/pengguna/input', fn () => view('pengguna.create'))
        ->name('pengguna.create');

    // Laporan
    Route::get('/laporan/dpa', fn () => view('laporan.dpa'))
        ->name('laporan.dpa');

    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});


require __DIR__.'/auth.php';
