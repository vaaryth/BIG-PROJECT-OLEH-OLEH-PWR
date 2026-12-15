@extends('layouts.auth-portal')

@section('title', 'Pilih Mode Masuk — PurwoRasa')

@section('content')
<div class="mb-9 text-center sm:mb-10">
    <span class="inline-flex items-center rounded-full bg-[#fff3c4] px-4 py-1.5 text-xs font-semibold uppercase tracking-[.04em] text-[#70410d]">
        PORTAL AKSES APLIKASI
    </span>
    <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-[#171717] sm:text-[38px] sm:leading-tight">
        Pilih Mode Masuk Aplikasi
    </h1>
    <p class="mt-1 text-sm text-[#666] sm:text-base">
        E-Commerce Toko Oleh-Oleh &amp; Camilan Khas Daerah Purworejo
    </p>
</div>

<div class="grid grid-cols-1 gap-6 md:grid-cols-2 md:gap-7">
    <section class="portal-card rounded-[20px] border border-[#dedede] bg-white p-6 shadow-[0_2px_5px_rgba(0,0,0,.08)] sm:p-[30px]">
        <div class="portal-card-content">
            <div class="grid h-[60px] w-[60px] place-items-center rounded-[14px] bg-[#813b0b] text-2xl font-extrabold text-white">A</div>
            <h2 class="mt-6 text-xl font-extrabold leading-snug text-[#202020] sm:text-[23px]">
                Login sebagai Admin / Penjual
            </h2>
            <p class="mt-3 text-sm leading-[1.65] text-[#666] sm:text-base">
                Masuk ke panel pengelolaan toko untuk mengelola 4 modul CRUD (Produk Oleh-Oleh, Mitra UMKM, Pelanggan, dan Pesanan).
            </p>
            <ul class="mt-4 space-y-2 text-[13px] leading-relaxed text-[#777] sm:text-sm">
                <li>• Autentikasi akun admin terdaftar di tabel <code class="rounded bg-[#f3f3f3] px-1.5 py-0.5 text-xs">users</code></li>
                <li>• Kelola katalog camilan khas Purworejo &amp; data transaksi</li>
            </ul>
        </div>
        <div class="mt-6 border-t border-[#ededed] pt-5">
            <a href="{{ route('login', ['role' => 'admin']) }}" class="flex min-h-[51px] w-full items-center justify-center rounded-[13px] bg-[#813b0b] px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-[#6d3008] focus:outline-none focus:ring-4 focus:ring-[#813b0b]/20">
                Lanjut Login Admin
            </a>
        </div>
    </section>

    <section class="portal-card rounded-[20px] border border-[#dedede] bg-white p-6 shadow-[0_2px_5px_rgba(0,0,0,.08)] sm:p-[30px]">
        <div class="portal-card-content">
            <div class="grid h-[60px] w-[60px] place-items-center rounded-[14px] bg-[#008267] text-2xl font-extrabold text-white">P</div>
            <h2 class="mt-6 text-xl font-extrabold leading-snug text-[#202020] sm:text-[23px]">
                Login sebagai Pelanggan
            </h2>
            <p class="mt-3 text-sm leading-[1.65] text-[#666] sm:text-base">
                Masuk menggunakan akun pelanggan terdaftar untuk melihat profil dan riwayat pesanan. Katalog produk juga dapat dilihat tanpa login.
            </p>
            <ul class="mt-4 space-y-2 text-[13px] leading-relaxed text-[#777] sm:text-sm">
                <li>• Autentikasi menggunakan akun pelanggan terdaftar</li>
                <li>• Akses katalog produk &amp; riwayat pesanan</li>
            </ul>
        </div>
        <div class="mt-6 space-y-2.5 border-t border-[#ededed] pt-5">
            <a href="{{ route('login', ['role' => 'customer']) }}" class="flex min-h-[50px] w-full items-center justify-center rounded-[13px] bg-[#008267] px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-[#006f58] focus:outline-none focus:ring-4 focus:ring-[#008267]/20">
                Lanjut Login Pelanggan
            </a>
            <a href="{{ route('storefront') }}" class="flex min-h-[40px] w-full items-center justify-center rounded-[13px] bg-[#f3f3f3] px-5 py-2.5 text-center text-sm font-medium text-[#444] transition hover:bg-[#e9e9e9]">
                Langsung ke Katalog Belanja
            </a>
        </div>
    </section>
</div>
@endsection
