<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WarkahController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
     Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    Route::get('/warkah/input', fn() => view('warkah.input'))->name('warkah.input');
    Route::get('/warkah/cari', fn() => view('warkah.cari'))->name('warkah.cari');

    Route::get('/pengguna', fn() => view('pengguna.index'))->name('pengguna.index');
    Route::get('/pengguna/input', fn() => view('pengguna.create'))->name('pengguna.create');

    Route::get('/laporan/dpa', fn() => view('laporan.dpa'))->name('laporan.dpa');

    //warkah
    Route::get('/warkah/input', [WarkahController::class, 'create'])->name('warkah.input');
    Route::post('/warkah/input', [WarkahController::class, 'store'])->name('warkah.store');
    //tabel

    
    Route::get('/warkah', [WarkahController::class, 'index'])->name('warkah.index');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');
});


require __DIR__.'/auth.php';
