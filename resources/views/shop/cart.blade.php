@extends('layouts.app')

@section('title', 'Keranjang Belanja — PurwoRasa')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-stone-900">Keranjang Belanja</h1>
        <p class="text-sm text-stone-600">Atur jumlah oleh-oleh sebelum lanjut ke halaman checkout.</p>
    </div>
    <a href="{{ route('shop.index') }}" class="px-4 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-sm font-medium">
        + Tambah Camilan Lain
    </a>
</div>

@if (empty($items))
    <div class="bg-white rounded-xl border border-stone-200 p-8 text-center">
        <p class="text-stone-600 mb-4">Keranjang belanja Anda masih kosong.</p>
        <a href="{{ route('shop.index') }}" class="inline-block px-5 py-2.5 rounded-lg bg-amber-800 hover:bg-amber-900 text-white text-sm font-semibold">
            Jelajahi Katalog
        </a>
    </div>
@else
    <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm divide-y divide-stone-200">
            <thead class="bg-stone-100 text-left">
                <tr>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3">Harga Satuan</th>
                    <th class="px-4 py-3">Jumlah</th>
                    <th class="px-4 py-3">Subtotal</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @foreach ($items as $row)
                    @php $product = $row['product']; @endphp
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-stone-900">{{ $product->name }}</div>
                            <div class="text-xs text-stone-500">Asal: {{ $product->origin_area }} • Stok tersedia: {{ $product->stock }}</div>
                        </td>
                        <td class="px-4 py-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <form action="{{ route('shop.cart.update', $product) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="{{ $row['quantity'] }}"
                                       class="w-20 border border-stone-300 rounded-lg px-2.5 py-1 text-sm">
                                <button type="submit" class="px-3 py-1 rounded-lg bg-stone-800 hover:bg-stone-900 text-white text-xs font-medium">
                                    Update
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 font-semibold text-amber-900">
                            Rp {{ number_format($row['line_total'], 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form action="{{ route('shop.cart.remove', $product) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-xs font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 bg-white rounded-xl border border-stone-200 p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="text-xs text-stone-500">Total Belanja</div>
            <div class="text-xl font-bold text-amber-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</div>
        </div>
        <a href="{{ route('shop.checkout.page') }}"
           class="px-6 py-2.5 rounded-lg bg-amber-800 hover:bg-amber-900 text-white text-sm font-semibold">
            Lanjut ke Checkout
        </a>
    </div>
@endif
@endsection