<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CaraPemesananController;
use App\Http\Controllers\TentangController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');

Route::get('/produk/lihat_{slug}', [ProductController::class, 'lihatProduk'])
    ->name('produk.lihat');

Route::get('/produk/detail/{kategori}/{id}', [ProductController::class, 'detailProduk'])
    ->name('produk.detail');

Route::get('/pemesanan', [CaraPemesananController::class, 'index'])->name('pemesanan');
Route::post('/pemesanan/update', [CaraPemesananController::class, 'update'])->name('pemesanan.update');
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');
Route::post('/tentang/update', [TentangController::class, 'update'])->name('tentang.update');
Route::get('/admin/produk/tambah', [ProductController::class, 'formTambah'])
    ->name('produk.tambah');
Route::post('/admin/produk/simpan', [ProductController::class, 'simpanProduk'])
    ->name('produk.simpan');
Route::get('/admin/produk/edit/{kategori}/{id}', [ProductController::class, 'edit'])
    ->name('produk.edit');
Route::put('/admin/produk/update/{kategori}/{id}', [ProductController::class, 'update'])
    ->name('produk.update');
Route::delete('/admin/produk/hapus/{id}', [ProductController::class, 'hapus'])
    ->name('produk.hapus');
Route::get('/cara-pemesanan', [CaraPemesananController::class, 'index'])->name('cara');
Route::post('/cara-pemesanan/update', [CaraPemesananController::class, 'update'])->name('cara.update');
