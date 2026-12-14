@extends('layouts.app')

@section('title', 'CRUD Produk Oleh-Oleh')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">CRUD 2 — Produk &amp; Camilan Khas Purworejo</h1>
    <a href="{{ route('admin.products.create') }}" class="bg-amber-800 text-white px-4 py-2 rounded-lg text-sm">+ Tambah Produk</a>
</div>

<form action="{{ route('admin.products.index') }}" method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama produk, asal daerah, atau UMKM..."
           class="w-full sm:w-96 border rounded-lg px-3 py-2 text-sm bg-white">
    <button type="submit" class="bg-stone-800 text-white px-4 py-2 rounded-lg text-sm">Cari</button>
</form>

<div class="bg-white rounded-xl shadow border overflow-x-auto">
    <table class="min-w-full text-sm divide-y">
        <thead class="bg-stone-100 text-left">
            <tr>
                <th class="px-4 py-3">Produk</th>
                <th class="px-4 py-3">UMKM</th>
                <th class="px-4 py-3">Asal Daerah</th>
                <th class="px-4 py-3">Harga</th>
                <th class="px-4 py-3">Stok</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($products as $product)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                    <td class="px-4 py-3">{{ $product->umkmPartner->business_name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $product->origin_area }}</td>
                    <td class="px-4 py-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">{{ $product->stock }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-stone-500">Data tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection