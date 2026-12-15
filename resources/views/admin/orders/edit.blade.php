@extends('layouts.admin')
@section('title', 'Edit Pesanan')
@section('content')
<div class="bg-white rounded-2xl border border-line p-6 max-w-2xl">
    <h1 class="text-2xl font-bold pb-4 border-b border-line">Edit Pesanan {{ $order->order_code }}</h1>
    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-5 space-y-4 text-sm">
        @csrf @method('PUT')
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Nama Pembeli</label><input type="text" name="customer_name" value="{{ $order->customer_name }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
            <div><label class="block text-xs font-semibold mb-1">No. HP</label><input type="text" name="customer_phone" value="{{ $order->customer_phone }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Kota</label><input type="text" name="city" value="{{ $order->city }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
            <div><label class="block text-xs font-semibold mb-1">Status</label><select name="status" class="w-full px-3.5 py-2 rounded-xl border border-line"><option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>pending</option><option value="diproses" {{ $order->status === 'diproses' ? 'selected' : '' }}>diproses</option><option value="dikirim" {{ $order->status === 'dikirim' ? 'selected' : '' }}>dikirim</option><option value="selesai" {{ $order->status === 'selesai' ? 'selected' : '' }}>selesai</option></select></div>
        </div>
        <div><label class="block text-xs font-semibold mb-1">Alamat</label><textarea name="shipping_address" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-line">{{ $order->shipping_address }}</textarea></div>
        <div><label class="block text-xs font-semibold mb-1">Ringkasan Item</label><input type="text" name="items_summary" value="{{ $order->items_summary }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Kurir</label><input type="text" name="shipping_method" value="{{ $order->shipping_method }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
            <div><label class="block text-xs font-semibold mb-1">Metode Bayar</label><input type="text" name="payment_method" value="{{ $order->payment_method }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Subtotal</label><input type="number" name="subtotal" value="{{ $order->subtotal }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
            <div><label class="block text-xs font-semibold mb-1">Ongkir</label><input type="number" name="shipping_cost" value="{{ $order->shipping_cost }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        </div>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">Perbarui</button>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2.5 rounded-full border border-line text-xs font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection