<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\TransaksiMasukController;
use App\Http\Controllers\TransaksiKeluarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\AuthController;

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware('auth')->group(function () {

// Profile & Settings
Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
Route::put('profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Barang (CRUD)
Route::resource('barang', BarangController::class);

// Kategori (CRUD)
Route::resource('kategori', KategoriController::class);

// Supplier (CRUD)
Route::resource('supplier', SupplierController::class);

// Barang Masuk (Transaksi Masuk)
Route::get('barang-masuk', [TransaksiMasukController::class, 'index'])->name('barang-masuk.index');
Route::get('barang-masuk/create', [TransaksiMasukController::class, 'create'])->name('barang-masuk.create');
Route::post('barang-masuk', [TransaksiMasukController::class, 'store'])->name('barang-masuk.store');
Route::get('barang-masuk/{transaksiMasuk}', [TransaksiMasukController::class, 'show'])->name('barang-masuk.show');
Route::post('barang-masuk/{transaksiMasuk}/cancel', [TransaksiMasukController::class, 'cancel'])->name('barang-masuk.cancel');

// Barang Keluar (Transaksi Keluar)
Route::get('barang-keluar', [TransaksiKeluarController::class, 'index'])->name('barang-keluar.index');
Route::get('barang-keluar/create', [TransaksiKeluarController::class, 'create'])->name('barang-keluar.create');
Route::post('barang-keluar', [TransaksiKeluarController::class, 'store'])->name('barang-keluar.store');
Route::get('barang-keluar/{transaksiKeluar}', [TransaksiKeluarController::class, 'show'])->name('barang-keluar.show');
Route::post('barang-keluar/{transaksiKeluar}/cancel', [TransaksiKeluarController::class, 'cancel'])->name('barang-keluar.cancel');

// Laporan (CRUD)
Route::resource('laporan', LaporanController::class)->only(['index', 'create', 'store', 'show', 'destroy']);

// User Management (CRUD)
Route::resource('users', UserController::class);

});
