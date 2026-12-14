<?php

use App\Http\Controllers\Admin\UmkmPartnerController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// HALAMAN AWAL (Pilih Mode Masuk Aplikasi)
Route::get('/', [AuthController::class, 'showChoice'])->name('home');
Route::get('/masuk', [AuthController::class, 'showChoice'])->name('login.choice');

// SISI PEMBELI (Katalog & Pemesanan — khusus pelanggan)
Route::get('/katalog', [ShopController::class, 'index'])->name('shop.index');
Route::get('/produk/{product}', [ShopController::class, 'show'])->name('shop.show');
Route::post('/produk/{product}/pesan', [ShopController::class, 'checkout'])->name('shop.checkout');

// KERANJANG, CHECKOUT & RIWAYAT PESANAN PELANGGAN
Route::get('/keranjang', [ShopController::class, 'cart'])->name('shop.cart');
Route::post('/keranjang/tambah/{product}', [ShopController::class, 'addToCart'])->name('shop.cart.add');
Route::patch('/keranjang/update/{product}', [ShopController::class, 'updateCart'])->name('shop.cart.update');
Route::delete('/keranjang/hapus/{product}', [ShopController::class, 'removeFromCart'])->name('shop.cart.remove');

Route::get('/checkout', [ShopController::class, 'checkoutPage'])->name('shop.checkout.page');
Route::post('/checkout', [ShopController::class, 'processCartCheckout'])->name('shop.checkout.process');

Route::get('/riwayat-pesanan', [ShopController::class, 'orderHistory'])->name('shop.orders');

// AUTH PELANGGAN
Route::get('/login/pelanggan', [AuthController::class, 'showCustomerLogin'])->name('customer.login');
Route::post('/login/pelanggan', [AuthController::class, 'customerLogin'])->name('customer.login.post');

Route::get('/daftar/pelanggan', [AuthController::class, 'showCustomerRegister'])->name('customer.register');
Route::post('/daftar/pelanggan', [AuthController::class, 'customerRegister'])->name('customer.register.post');

// AUTH ADMIN / PENJUAL
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// SISI ADMIN / PENJUAL (4 CRUD: Kategori, Produk, Pelanggan, Pesanan)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('umkm-partners', UmkmPartnerController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('customers', CustomerController::class)->except(['show']);
    Route::resource('orders', OrderController::class)->except(['show']);
});