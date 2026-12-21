@extends('layouts.admin')
@section('title', 'Edit Pelanggan')
@section('content')
<div class="bg-white rounded-2xl border border-line p-6 max-w-xl">
    <h1 class="text-2xl font-bold pb-4 border-b border-line">Edit Pelanggan</h1>
    <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="mt-5 space-y-4 text-sm">
        @csrf @method('PUT')
        <div>
            <label class="block text-xs font-semibold mb-1">Nama Lengkap</label>
            <input type="text" name="full_name" value="{{ $customer->full_name }}" required class="w-full px-3.5 py-2 rounded-xl border border-line">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Email</label>
            <input type="email" name="email" value="{{ $customer->email }}" required class="w-full px-3.5 py-2 rounded-xl border border-line">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">No. WhatsApp</label>
            <input type="text" name="whatsapp_number" value="{{ $customer->whatsapp_number }}" required class="w-full px-3.5 py-2 rounded-xl border border-line">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Kota</label>
            <input type="text" name="city" value="{{ $customer->city }}" required class="w-full px-3.5 py-2 rounded-xl border border-line">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Alamat Pengiriman</label>
            <textarea name="shipping_address" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-line">{{ $customer->shipping_address }}</textarea>
        </div>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">Perbarui</button>
            <a href="{{ route('admin.customers.index') }}" class="px-4 py-2.5 rounded-full border border-line text-xs font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection