<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\UmkmPartnerController;
use Illuminate\Support\Facades\Route;

// Halaman awal menampilkan katalog untuk pengunjung dan pelanggan.
// Admin diarahkan ke panel pengelolaan melalui StorefrontController.
Route::get('/', [StorefrontController::class, 'index'])->name('storefront');

// Keranjang, checkout, dan riwayat pesanan hanya dapat digunakan pelanggan yang login.
Route::middleware(['auth', 'customer'])->group(function () {
    Route::get('/keranjang', [StorefrontController::class, 'cartPage'])->name('cart');
    Route::get('/checkout', [StorefrontController::class, 'checkoutPage'])->name('checkout');
    Route::post('/checkout', [StorefrontController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/pesanan-saya', [StorefrontController::class, 'myOrders'])->name('my_orders');
});

// Redirect alias dashboard ke halaman utama pengelolaan admin (produk).
Route::get('/dashboard', function () {
    return redirect()->route('admin.products.index');
})->middleware(['auth', 'admin'])->name('dashboard');

// Grup CRUD admin (/admin/*) khusus pengguna terautentikasi dengan peran admin.
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('umkm', UmkmPartnerController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('orders', OrderController::class)->except('show');
    Route::resource('customers', CustomerController::class)->except('show');
});

// Memuat route autentikasi (login, register, reset password, logout).
require __DIR__.'/auth.php';