@extends('layouts.app')

@section('title', 'Pilih Jenis Login — Oleh-Oleh Purworejo')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <div class="text-center mb-8">
        <span class="inline-block text-xs font-semibold uppercase tracking-wider bg-amber-100 text-amber-900 px-3 py-1 rounded-full mb-2">
            Portal Akses Aplikasi
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-stone-900">
            Pilih Mode Masuk Aplikasi
        </h1>
        <p class="text-sm text-stone-600 mt-1">
            E-Commerce Toko Oleh-Oleh &amp; Camilan Khas Daerah Purworejo
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Kartu 1: Login Admin / Penjual -->
        <div class="bg-white rounded-2xl shadow border border-stone-200 p-6 flex flex-col justify-between hover:border-amber-700 transition">
            <div>
                <div class="w-12 h-12 rounded-xl bg-amber-900 text-white flex items-center justify-center font-bold text-lg mb-4">
                    A
                </div>
                <h2 class="text-xl font-bold text-stone-900">Login sebagai Admin / Penjual</h2>
                <p class="text-sm text-stone-600 mt-2">
                    Masuk ke panel pengelolaan toko untuk mengelola 4 modul CRUD (Kategori, Produk Oleh-Oleh, Pelanggan, dan Pesanan).
                </p>
                <ul class="mt-4 space-y-1.5 text-xs text-stone-500">
                    <li>• Autentikasi akun terdaftar di tabel <code class="bg-stone-100 px-1 rounded">users</code></li>
                    <li>• Kelola katalog camilan khas Purworejo &amp; status transaksi</li>
                </ul>
            </div>

            <div class="mt-6 pt-4 border-t border-stone-100">
                <a href="{{ route('login') }}"
                   class="block w-full text-center bg-amber-900 hover:bg-amber-800 text-white font-medium py-2.5 px-4 rounded-xl text-sm transition">
                    Lanjut Login Admin
                </a>
            </div>
        </div>

        <!-- Kartu 2: Login / Akses Pelanggan -->
        <div class="bg-white rounded-2xl shadow border border-stone-200 p-6 flex flex-col justify-between hover:border-emerald-700 transition">
            <div>
                <div class="w-12 h-12 rounded-xl bg-emerald-700 text-white flex items-center justify-center font-bold text-lg mb-4">
                    P
                </div>
                <h2 class="text-xl font-bold text-stone-900">Login sebagai Pelanggan</h2>
                <p class="text-sm text-stone-600 mt-2">
                    Masuk menggunakan data pelanggan terdaftar untuk melihat profil/riwayat pesanan atau langsung berbelanja camilan khas Purworejo.
                </p>
                <ul class="mt-4 space-y-1.5 text-xs text-stone-500">
                    <li>• Verifikasi data email / no. HP pada tabel <code class="bg-stone-100 px-1 rounded">customers</code></li>
                    <li>• Akses katalog produk &amp; pemesanan oleh-oleh</li>
                </ul>
            </div>

            <div class="mt-6 pt-4 border-t border-stone-100 space-y-2">
                <a href="{{ route('customer.login') }}"
                   class="block w-full text-center bg-emerald-700 hover:bg-emerald-800 text-white font-medium py-2.5 px-4 rounded-xl text-sm transition">
                    Lanjut Login Pelanggan
                </a>
                <a href="{{ route('shop.index') }}"
                   class="block w-full text-center bg-stone-100 hover:bg-stone-200 text-stone-700 font-medium py-2 px-4 rounded-xl text-xs transition">
                    Langsung ke Katalog Belanja
                </a>
            </div>
        </div>
    </div>
</div>
@endsection