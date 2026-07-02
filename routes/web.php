<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\AuthenticationController;

// 1. Buka Web Langsung Ditendang ke Form Login
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. KELOMPOK GUEST (Hanya bisa diakses kalau BELUM LOGIN)
Route::middleware('guest')->group(function () {
    // Tampilan dan Proses Register
    Route::get('/register', [AuthenticationController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthenticationController::class, 'processRegister']);

    // Tampilan dan Proses Login
    Route::get('/login', [AuthenticationController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthenticationController::class, 'processLogin']);
});

// 3. KELOMPOK AUTH (Hanya bisa diakses kalau SUDAH LOGIN)
Route::middleware('auth')->group(function () {
    
    // Index & Landing Page
    Route::get('/main', [DashController::class, 'index'])->name('main');
    Route::get('/landing', [DashController::class, 'LandingPage'])->name('LandingPage');

    // Produk
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk/store', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');

    // Kategori
    Route::resource('/kategori', KategoriController::class);

    // Riwayat Penjualan
    Route::get('/riwayat-penjualan', [PenjualanController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat', [PenjualanController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/create', [PenjualanController::class, 'create'])->name('riwayat.create');
    Route::post('/riwayat/store', [PenjualanController::class, 'store'])->name('riwayat.store');
    Route::get('/riwayat/{id}/edit', [PenjualanController::class, 'edit'])->name('riwayat.edit');
    Route::put('/riwayat/{id}', [PenjualanController::class, 'update'])->name('riwayat.update');
    Route::delete('/riwayat/{id}', [PenjualanController::class, 'destroy'])->name('riwayat.destroy');

    // Proses Keluar Aplikasi (Logout)
    Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout');

    Route::get('/riwayat/unduh-pdf', [PenjualanController::class, 'unduhPdf'])->name('riwayat.pdf');
});