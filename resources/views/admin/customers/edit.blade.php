@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@section('content')
<div class="bg-white rounded-2xl border border-line p-6 max-w-xl">
    <h1 class="text-2xl font-bold pb-4 border-b border-line">Edit Pelanggan</h1>
    <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="mt-5 space-y-4 text-sm">
        @csrf @method('PUT')
        <div><label class="block text-xs font-semibold mb-1">Nama Lengkap</label><input type="text" name="full_name" value="{{ old('full_name', $customer->full_name ?? $customer->name) }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        <div><label class="block text-xs font-semibold mb-1">Email</label><input type="email" name="email" value="{{ old('email', $customer->email) }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        <div><label class="block text-xs font-semibold mb-1">No. WhatsApp</label><input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $customer->whatsapp_number ?? $customer->phone) }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        <div><label class="block text-xs font-semibold mb-1">Kota</label><input type="text" name="city" value="{{ old('city', $customer->city) }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        <div><label class="block text-xs font-semibold mb-1">Alamat Pengiriman</label><textarea name="shipping_address" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-line">{{ old('shipping_address', $customer->shipping_address ?? $customer->address) }}</textarea></div>
        <div class="pt-4 flex items-center justify-end gap-3">
    <a href="{{ route('admin.customers.index') }}"
       class="px-5 py-2.5 rounded-full border border-stone-300 bg-white hover:bg-stone-50 text-stone-700 text-sm font-medium">
        Batal
    </a>
    <button type="submit"
            class="px-5 py-2.5 rounded-full bg-amber-800 hover:bg-amber-900 text-white text-sm font-semibold cursor-pointer">
        Simpan
    </button>
</div>
    </form>
</div>
@endsection