@extends('layouts.admin')
@section('title', 'Tambah Pesanan')
@section('content')
<div class="bg-white rounded-2xl border border-line p-6 max-w-2xl">
    <h1 class="text-2xl font-bold pb-4 border-b border-line">Tambah Pesanan</h1>
    <form method="POST" action="{{ route('admin.orders.store') }}" class="mt-5 space-y-4 text-sm">
        @csrf
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Nama Pembeli</label><input type="text" name="customer_name" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
            <div><label class="block text-xs font-semibold mb-1">No. HP</label><input type="text" name="customer_phone" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Kota</label><input type="text" name="city" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
            <div><label class="block text-xs font-semibold mb-1">Status</label><select name="status" class="w-full px-3.5 py-2 rounded-xl border border-line"><option value="pending">pending</option><option value="diproses">diproses</option><option value="dikirim">dikirim</option><option value="selesai">selesai</option></select></div>
        </div>
        <div><label class="block text-xs font-semibold mb-1">Alamat</label><textarea name="shipping_address" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-line"></textarea></div>
        <div><label class="block text-xs font-semibold mb-1">Ringkasan Item</label><input type="text" name="items_summary" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Kurir</label><input type="text" name="shipping_method" value="Kurir Lokal Purworejo" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
            <div><label class="block text-xs font-semibold mb-1">Metode Bayar</label><select name="payment_method" class="w-full px-3.5 py-2 rounded-xl border border-line"><option value="Transfer Bank">Transfer Bank</option><option value="COD">COD</option></select></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Subtotal</label><input type="number" name="subtotal" value="20000" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
            <div><label class="block text-xs font-semibold mb-1">Ongkir</label><input type="number" name="shipping_cost" value="10000" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        </div>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">Simpan</button>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2.5 rounded-full border border-line text-xs font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection