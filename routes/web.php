<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Auth;


Route::get("/login", [LoginController::class,"showLogin"])->name("login");
Route::post("/actionLogin", [LoginController::class,"actionLogin"])->name("actionLogin");
Route::get("/logout", [LoginController::class,"actionLogout"])->name("actionLogout");
Route::middleware('auth')->group(function () {
Route::get('/', [DashboardController::class,'index']);
Route::get('/change-password', [ProfileController::class, 'showChangePassword'])->middleware('auth');
Route::post('/change-password/simpan', [ProfileController::class, 'updatePassword'])->middleware('auth');

//start routes
Route::get('/user', [UserController::class,'index'])->middleware(RoleMiddleware::class . ':admin');
Route::get('/user/tambah', [UserController::class,'create'])->middleware(RoleMiddleware::class . ':admin');
Route::post('/user/simpan', [UserController::class,'store'])->middleware(RoleMiddleware::class . ':admin');
Route::get('/user/{id}/edit', [UserController::class,'edit'])->middleware(RoleMiddleware::class . ':admin');
Route::post('/user/{id}/update', [UserController::class,'update'])->middleware(RoleMiddleware::class . ':admin');
Route::get('/user/{id}/hapus', [UserController::class,'destroy'])->middleware(RoleMiddleware::class . ':admin');


Route::get('/jenis', [JenisController::class,'index'])->middleware(RoleMiddleware::class . ':admin');
Route::get('/jenis/tambah', [JenisController::class,'create'])->middleware(RoleMiddleware::class . ':admin');
Route::post('/jenis/simpan', [JenisController::class,'store'])->middleware(RoleMiddleware::class . ':admin');
Route::get('/jenis/{id}/edit', [JenisController::class,'edit'])->middleware(RoleMiddleware::class . ':admin');
Route::post('/jenis/{id}/update', [JenisController::class,'update'])->middleware(RoleMiddleware::class . ':admin');


Route::get('/produk', [ProdukController::class,'index']);
Route::get('/produk/tambah', [ProdukController::class,'create'])->middleware(RoleMiddleware::class . ':admin');
Route::post('/produk/simpan', [ProdukController::class,'store'])->middleware(RoleMiddleware::class . ':admin');
Route::get('/produk/{id}/edit', [ProdukController::class,'edit'])->middleware(RoleMiddleware::class . ':admin');
Route::post('/produk/{id}/update', [ProdukController::class,'update'])->middleware(RoleMiddleware::class . ':admin');
Route::get('/produk/{id}/hapus', [ProdukController::class,'destroy'])->middleware(RoleMiddleware::class . ':admin');


Route::get('/penjualan', [PenjualanController::class,'index']);
Route::get('/penjualan/tambah', [PenjualanController::class, 'create'])->middleware(RoleMiddleware::class . ':kasir');
Route::post('/penjualan/simpan', [PenjualanController::class, 'store'])->middleware(RoleMiddleware::class . ':kasir');
Route::get('/penjualan/{id}/detail', [PenjualanController::class,'detail'])->middleware(RoleMiddleware::class . ':kasir');
Route::post('/penjualan/{id}/addDetail', [PenjualanController::class,'addDetail'])->middleware(RoleMiddleware::class . ':kasir');
Route::get('/penjualan/{id}/struk', [PenjualanController::class,'struk']);


Route::get('/produk/stokmasuk', [ProdukController::class,'stokmasuk']);
Route::get('/produk/{id}/tambahstok', [ProdukController::class,'tambahstok'])->middleware(RoleMiddleware::class . ':admin');
Route::post('/produk/{id}/simpanstok', [ProdukController::class,'simpan'])->middleware(RoleMiddleware::class . ':admin');
Route::get('/produk/laporanstok', [ProdukController::class,'laporanstok'])->middleware(RoleMiddleware::class . ':admin');


Route::get('/penjualan/laporan', [PenjualanController::class,'laporan']);


});
