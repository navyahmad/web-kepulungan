<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\GaleriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// Halaman UMKM Publik
Route::get('/umkm', [UmkmController::class, 'publicIndex'])->name('umkm.public');

// Halaman Galeri Publik
Route::get('/galeri', [GaleriController::class, 'publicIndex'])->name('galeri.public');

// Halaman Kontak Publik
Route::get('/kontak', [ContactController::class, 'show'])->name('kontak.public');
Route::post('/kontak', [ContactController::class, 'send'])->name('kontak.send');

// Halaman login admin
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Dashboard admin (hanya untuk user yang sudah login)
Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// UMKM CRUD Routes (hanya untuk user yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard/kelola-umkm', [UmkmController::class, 'index'])->name('umkm.index');
    Route::get('/dashboard/kelola-umkm/create', [UmkmController::class, 'create'])->name('umkm.create');
    Route::post('/dashboard/kelola-umkm', [UmkmController::class, 'store'])->name('umkm.store');
    Route::get('/dashboard/kelola-umkm/{umkm}/edit', [UmkmController::class, 'edit'])->name('umkm.edit');
    Route::put('/dashboard/kelola-umkm/{umkm}', [UmkmController::class, 'update'])->name('umkm.update');
    Route::delete('/dashboard/kelola-umkm/{umkm}', [UmkmController::class, 'destroy'])->name('umkm.destroy');
    
    // Galeri CRUD Routes
    Route::get('/dashboard/kelola-galeri', [GaleriController::class, 'index'])->name('galeri.index');
    Route::get('/dashboard/kelola-galeri/create', [GaleriController::class, 'create'])->name('galeri.create');
    Route::post('/dashboard/kelola-galeri', [GaleriController::class, 'store'])->name('galeri.store');
    Route::get('/dashboard/kelola-galeri/{galeri}/edit', [GaleriController::class, 'edit'])->name('galeri.edit');
    Route::put('/dashboard/kelola-galeri/{galeri}', [GaleriController::class, 'update'])->name('galeri.update');
    Route::delete('/dashboard/kelola-galeri/{galeri}', [GaleriController::class, 'destroy'])->name('galeri.destroy');
});
