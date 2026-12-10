<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\StokBarangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\LacakPesananController;
use App\Http\Controllers\PelangganAuthController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

// Storefront & Katalog Pelanggan
Route::get('/', [StorefrontController::class, 'beranda'])->name('beranda');
Route::get('/katalog', [StorefrontController::class, 'katalog'])->name('katalog.index');
Route::get('/katalog/{barang}', [StorefrontController::class, 'detailProduk'])->name('katalog.show');

// Keranjang Belanja
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang/{barang}', [KeranjangController::class, 'store'])->name('keranjang.store');
Route::patch('/keranjang/{barang}', [KeranjangController::class, 'update'])->name('keranjang.update');
Route::delete('/keranjang/{barang}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

// Checkout & Pembayaran
Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/pembayaran/{pesanan:kode_pesanan}', [PembayaranController::class, 'show'])->name('pembayaran.show');
Route::post('/pembayaran/{pesanan:kode_pesanan}', [PembayaranController::class, 'store'])->name('pembayaran.store');

// Lacak Pesanan Tanpa Login
Route::get('/lacak-pesanan', [LacakPesananController::class, 'index'])->name('pesanan.lacak');

// Akun Pelanggan (Opsional)
Route::prefix('pelanggan')->name('pelanggan.')->group(function (): void {
    Route::get('/login', [PelangganAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [PelangganAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [PelangganAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [PelangganAuthController::class, 'register'])->name('register.submit');
    Route::post('/logout', [PelangganAuthController::class, 'logout'])->name('logout');
    Route::get('/pesanan', [PelangganAuthController::class, 'riwayatPesanan'])->name('pesanan');
});

// Panel Admin
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('admin.guest')->group(function (): void {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])
            ->middleware('throttle:admin-login')
            ->name('login.submit');
    });

    Route::middleware('admin.auth')->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Manajemen Stok Barang
        Route::get('/stok', [StokBarangController::class, 'index'])->name('stok.index');
        Route::get('/stok/tambah', [StokBarangController::class, 'create'])->name('stok.create');
        Route::post('/stok', [StokBarangController::class, 'store'])->name('stok.store');
        Route::get('/stok/{barang}/edit', [StokBarangController::class, 'edit'])->name('stok.edit');
        Route::put('/stok/{barang}', [StokBarangController::class, 'update'])->name('stok.update');
        Route::patch('/stok/{barang}/sesuaikan', [StokBarangController::class, 'sesuaikanStok'])->name('stok.sesuaikan');
        Route::delete('/stok/{barang}', [StokBarangController::class, 'destroy'])->name('stok.destroy');

        // Manajemen Pesanan, Verifikasi Pembayaran & Status
        Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [AdminPesananController::class, 'show'])->name('pesanan.show');
        Route::patch('/pesanan/{pesanan}/verifikasi-pembayaran', [AdminPesananController::class, 'verifikasiPembayaran'])
            ->name('pesanan.verifikasi-pembayaran');
        Route::patch('/pesanan/{pesanan}/status', [AdminPesananController::class, 'updateStatus'])
            ->name('pesanan.update-status');
    });
});
