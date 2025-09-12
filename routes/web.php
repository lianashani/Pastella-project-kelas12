<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    UserController,
    JenisController,
    ProdukController,
    PenjualanController,
    LoginController,
    DashboardController,
    KeranjangController,
    CheckoutController,
    ProfileController
};
use App\Http\Middleware\RoleMiddleware;

// Authentication
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/actionLogin', [LoginController::class, 'actionLogin'])->name('actionLogin');
Route::get('/logout', [LoginController::class, 'actionLogout'])->name('actionLogout');

// Protected Routes
Route::middleware('auth')->group(function () {

    // Dashboard & Profile
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/change-password', [ProfileController::class, 'showChangePassword']);
    Route::post('/change-password/simpan', [ProfileController::class, 'updatePassword']);

    // User Management (Admin Only)
    Route::prefix('user')->middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::get('/tambah', [UserController::class, 'create']);
        Route::post('/simpan', [UserController::class, 'store']);
        Route::get('/{id}/edit', [UserController::class, 'edit']);
        Route::post('/{id}/update', [UserController::class, 'update']);
        Route::get('/{id}/hapus', [UserController::class, 'destroy']);
    });

    // Jenis Produk (Admin Only)
    Route::prefix('jenis')->middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::get('/', [JenisController::class, 'index']);
        Route::get('/tambah', [JenisController::class, 'create']);
        Route::post('/simpan', [JenisController::class, 'store']);
        Route::get('/{id}/edit', [JenisController::class, 'edit']);
        Route::post('/{id}/update', [JenisController::class, 'update']);
    });

    // Produk
    Route::get('/produk', [ProdukController::class, 'index']);
    Route::get('/produk/tambah', [ProdukController::class, 'create'])->middleware(RoleMiddleware::class . ':admin');
    Route::post('/produk/simpan', [ProdukController::class, 'store'])->middleware(RoleMiddleware::class . ':admin');
    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->middleware(RoleMiddleware::class . ':admin');
    Route::post('/produk/{id}/update', [ProdukController::class, 'update'])->middleware(RoleMiddleware::class . ':admin');
    Route::get('/produk/{id}/hapus', [ProdukController::class, 'destroy'])->middleware(RoleMiddleware::class . ':admin');
    Route::get('/produk/stokmasuk', [ProdukController::class, 'stokmasuk']);
    Route::get('/produk/{id}/tambahstok', [ProdukController::class, 'tambahstok'])->middleware(RoleMiddleware::class . ':admin');
    Route::post('/produk/{id}/simpanstok', [ProdukController::class, 'simpan'])->middleware(RoleMiddleware::class . ':admin');
    Route::get('/produk/laporanstok', [ProdukController::class, 'laporanstok'])->middleware(RoleMiddleware::class . ':admin');
    Route::get('/produk/{id}/detail', [ProdukController::class, 'show'])->name('produk.detail');

    // Katalog
    Route::get('/katalog', [ProdukController::class, 'katalog'])->name('katalog.index');

    // Penjualan
    Route::get('/penjualan', [PenjualanController::class, 'index']);
    Route::get('/penjualan/tambah', [PenjualanController::class, 'create'])->middleware(RoleMiddleware::class . ':kasir');
    Route::post('/penjualan/simpan', [PenjualanController::class, 'store'])->middleware(RoleMiddleware::class . ':kasir');
    Route::get('/penjualan/{id}/detail', [PenjualanController::class, 'detail'])->middleware(RoleMiddleware::class . ':kasir');
    Route::post('/penjualan/{id}/addDetail', [PenjualanController::class, 'addDetail'])->middleware(RoleMiddleware::class . ':kasir');
    Route::get('/penjualan/{id}/struk', [PenjualanController::class, 'struk'])->name('struk');    Route::get('/penjualan/laporan', [PenjualanController::class, 'laporan']);
    Route::get('/pelanggan/sering-beli', [PenjualanController::class, 'pelangganSeringBeli']);
    Route::get('/laporan/barang-terlaris', [PenjualanController::class, 'barangTerlaris']);
    Route::get('/penjualan/laporan', [PenjualanController::class, 'laporan'])->name('penjualan.laporan');


    // Keranjang
    Route::get('/keranjang', action: [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/tambah/{id}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::post('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});
