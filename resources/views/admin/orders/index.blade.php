@extends('layouts.app')

@section('title', 'CRUD Pesanan')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">CRUD 4 — Pesanan &amp; Transaksi</h1>
    <a href="{{ route('admin.orders.create') }}" class="bg-amber-800 text-white px-4 py-2 rounded-lg text-sm">+ Tambah Pesanan</a>
</div>

<form action="{{ route('admin.orders.index') }}" method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari kode pesanan, pelanggan, produk, atau status..."
           class="w-full sm:w-96 border rounded-lg px-3 py-2 text-sm bg-white">
    <button type="submit" class="bg-stone-800 text-white px-4 py-2 rounded-lg text-sm">Cari</button>
</form>

<div class="bg-white rounded-xl shadow border overflow-x-auto">
    <table class="min-w-full text-sm divide-y">
        <thead class="bg-stone-100 text-left">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Pelanggan</th>
                <th class="px-4 py-3">Produk &amp; Qty</th>
                <th class="px-4 py-3">Total</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($orders as $order)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $order->order_code }}</td>
                    <td class="px-4 py-3">{{ $order->customer->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $order->product->name ?? '-' }} ({{ $order->quantity }})</td>
                    <td class="px-4 py-3 font-medium">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 uppercase text-xs font-semibold">{{ $order->status }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.orders.edit', $order) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pesanan?')">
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
<div class="mt-4">{{ $orders->links() }}</div>
@endsection