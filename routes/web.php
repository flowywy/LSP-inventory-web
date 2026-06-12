<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini adalah tempat di mana Anda dapat mendaftarkan rute web untuk aplikasi.
| Rute-rute ini dimuat oleh RouteServiceProvider dalam grup yang berisi
| middleware "web". Enjoy building your API/Web!
|
*/

// Default Route: Mengarahkan halaman utama langsung ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// =========================================================================
// Halaman yang bisa diakses SEBELUM Login (Khusus Guest / Pengunjung)
// =========================================================================
Route::middleware('guest')->group(function () {
    // Menampilkan halaman form login
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    
    // Memproses data login yang dikirim oleh user
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');
});

// =========================================================================
// Halaman yang HANYA bisa diakses SETELAH Login (Khusus Auth / Terautentikasi)
// =========================================================================
Route::middleware('auth')->group(function () {
    
    // Proses Logout Akun
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Halaman Utama / Dashboard Sistem Inventaris
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Grup Master Data (Menggunakan Prefix URL dan Nama Rute 'master-data.')
    Route::prefix('master-data')->name('master-data.')->group(function () {
        // CRUD Kategori Barang (Menghasilkan url: /master-data/kategori-barang)
        Route::resource('kategori-barang', CategoryController::class);
        
        // CRUD Daftar Master Barang ATK (Menghasilkan url: /master-data/daftar-barang)
        Route::resource('daftar-barang', ProductController::class);
        
        // CRUD Manajemen Pengguna / Admin (Menghasilkan url: /master-data/manajemen-pengguna)
        Route::resource('manajemen-pengguna', UserManagementController::class);
    });

    // Manajemen Persediaan Barang / Mutasi Stok Inventory
    Route::get('/persediaan-barang', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/persediaan-barang/transaksi', [InventoryController::class, 'storeTransaction'])->name('inventory.transaction.store');

    // Halaman Cetak & Riwayat Laporan Transaksi ATK
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');

    // Kelola Informasi Profil Akun Pengguna
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // Fitur Mengubah Keamanan Password User
    Route::get('/ubah-password', [ProfileController::class, 'password'])->name('profile.password');
    Route::put('/ubah-password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});