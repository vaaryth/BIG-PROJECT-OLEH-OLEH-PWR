@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="mb-4">
    <a href="{{ route('shop.index') }}" class="text-sm text-amber-800 hover:underline">&larr; Kembali ke Katalog</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-xl shadow border border-stone-200">
        <span class="text-xs bg-amber-100 text-amber-900 px-2 py-0.5 rounded">{{ $product->category->name ?? '-' }}</span>
        <h1 class="text-2xl font-bold mt-2">{{ $product->name }}</h1>
        <p class="text-sm text-stone-500 mt-1">Asal Daerah: {{ $product->origin_area }} | Berat: {{ $product->weight_gram }} gram</p>
        <p class="text-xl font-bold text-amber-900 mt-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        <p class="text-sm text-stone-600 mt-1">Tersedia: {{ $product->stock }} item</p>
        <p class="text-sm text-stone-700 mt-4 leading-relaxed">{{ $product->description }}</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow border border-stone-200">
        <h2 class="text-lg font-bold mb-4">Form Pemesanan Pembeli</h2>

        @if ($errors->any())
            <div class="mb-3 p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if ($product->stock < 1)
            <p class="text-sm text-red-600">Stok produk sedang habis.</p>
        @else
            <form action="{{ route('shop.checkout', $product) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $activeCustomer?->name) }}" required
                           class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $activeCustomer?->email) }}" required
                               class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">No. HP / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $activeCustomer?->phone) }}" required
                               class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium mb-1">Kota / Kabupaten</label>
                        <input type="text" name="city" value="{{ old('city', $activeCustomer?->city ?? 'Purworejo') }}" required
                               class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Jumlah Beli</label>
                        <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="{{ old('quantity', 1) }}" required
                               class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Alamat Pengiriman</label>
                    <textarea name="address" rows="2" required
                              class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('address', $activeCustomer?->address) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Catatan (Opsional)</label>
                    <input type="text" name="notes" value="{{ old('notes') }}"
                           class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full bg-amber-800 hover:bg-amber-900 text-white py-2.5 rounded-lg text-sm font-medium">
                    Buat Pesanan Sekarang
                </button>
            </form>
        @endif
    </div>
</div>
@endsection