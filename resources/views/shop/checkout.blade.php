@extends('layouts.app')

@section('title', 'Checkout — PurwoRasa')

@section('content')
@php
    $prefillName = old('name', $activeCustomer->full_name ?? $activeCustomer->name ?? '');
    $prefillEmail = old('email', $activeCustomer->email ?? '');
    $prefillPhone = old('phone', $activeCustomer->whatsapp_number ?? $activeCustomer->phone ?? '');
    $prefillCity = old('city', $activeCustomer->city ?? '');
    $prefillAddress = old('address', $activeCustomer->shipping_address ?? $activeCustomer->address ?? '');
@endphp

<div class="mb-6">
    <h1 class="text-2xl font-bold text-stone-900">Checkout Pesanan</h1>
    <p class="text-sm text-stone-600">Lengkapi data penerima dan konfirmasi pesanan oleh-oleh khas Purworejo.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-stone-200 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-stone-800 mb-4">Data Penerima</h2>

        <form action="{{ route('shop.checkout.process') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-stone-700 mb-1">Nama Penerima</label>
                <input type="text" id="name" name="name" value="{{ $prefillName }}" required
                       class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ $prefillEmail }}" required
                           class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-stone-700 mb-1">No. WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="{{ $prefillPhone }}" required
                           class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div>
                <label for="city" class="block text-sm font-medium text-stone-700 mb-1">Kota / Kabupaten</label>
                <input type="text" id="city" name="city" value="{{ $prefillCity }}" required
                       class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-stone-700 mb-1">Alamat Lengkap</label>
                <textarea id="address" name="address" rows="3" required
                          class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm">{{ $prefillAddress }}</textarea>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-stone-700 mb-1">Catatan Pesanan (Opsional)</label>
                <textarea id="notes" name="notes" rows="2"
                          class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm">{{ old('notes') }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-lg bg-amber-800 hover:bg-amber-900 text-white text-sm font-semibold">
                    Buat Pesanan Sekarang
                </button>
                <a href="{{ route('shop.cart') }}" class="px-4 py-2.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-stone-700 text-sm font-medium">
                    Kembali ke Keranjang
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-stone-200 p-6 shadow-sm h-fit">
        <h2 class="text-lg font-bold text-stone-800 mb-4">Ringkasan Item</h2>
        <div class="divide-y divide-stone-200 text-sm">
            @foreach ($items as $row)
                <div class="py-2.5 flex items-center justify-between gap-2">
                    <div>
                        <div class="font-medium text-stone-900">{{ $row['product']->name }}</div>
                        <div class="text-xs text-stone-500">{{ $row['quantity'] }} x Rp {{ number_format($row['product']->price, 0, ',', '.') }}</div>
                    </div>
                    <div class="font-semibold text-stone-800">
                        Rp {{ number_format($row['line_total'], 0, ',', '.') }}
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4 pt-4 border-t border-stone-200 flex items-center justify-between">
            <span class="font-semibold text-stone-700">Total Pembayaran</span>
            <span class="text-lg font-bold text-amber-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
        </div>
    </div>
</div>
@endsection