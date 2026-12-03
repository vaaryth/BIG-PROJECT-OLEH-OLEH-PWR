@extends('layouts.app')

@section('title', 'Edit Pesanan')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow border border-stone-200">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-bold">Edit Pesanan</h1>
            <p class="text-xs text-stone-500 font-mono">Kode: {{ $order->order_code }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-stone-600 hover:underline">Kembali</a>
    </div>

    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Pelanggan</label>
            <select name="customer_id" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm bg-white">
                <option value="">-- Pilih Pelanggan --</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" @selected(old('customer_id', $order->customer_id) == $customer->id)>
                        {{ $customer->name }} ({{ $customer->city }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Produk Oleh-Oleh</label>
            <select name="product_id" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm bg-white">
                <option value="">-- Pilih Produk --</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}" @selected(old('product_id', $order->product_id) == $product->id)>
                        {{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Jumlah (Quantity)</label>
                <input type="number" name="quantity" min="1" value="{{ old('quantity', $order->quantity) }}" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Status Pesanan</label>
                <select name="status" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm bg-white">
                    @foreach (['pending', 'diproses', 'dikirim', 'selesai'] as $st)
                        <option value="{{ $st }}" @selected(old('status', $order->status) == $st)>
                            {{ strtoupper($st) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Catatan (Opsional)</label>
            <textarea name="notes" rows="2" placeholder="Catatan pengiriman atau permintaan khusus..."
                      class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">{{ old('notes', $order->notes) }}</textarea>
        </div>

        <div class="pt-2 flex justify-end gap-2">
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-lg border text-sm">Batal</a>
            <button type="submit" class="bg-amber-800 hover:bg-amber-900 text-white px-5 py-2 rounded-lg text-sm font-medium">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection