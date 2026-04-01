<?php

use App\Http\Controllers\AlatController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('kategori', KategoriController::class)->only(['index', 'create', 'store', 'update','destroy', 'edit']);
    Route::resource('alat', AlatController::class)->only(['index', 'store', 'destroy']);
    Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'store']);

    Route::get('/kembali/{id}', [PeminjamanController::class, 'kembali']);
    Route::get('log', [LogController::class, 'index']);
    Route::get('laporan', [LaporanController::class, 'index']);
});

require __DIR__.'/auth.php';
