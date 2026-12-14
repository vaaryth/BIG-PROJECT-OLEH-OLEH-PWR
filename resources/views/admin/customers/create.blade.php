@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-stone-200 p-6 shadow-sm">
    <div class="pb-4 mb-6 border-b border-stone-200">
        <h1 class="text-2xl font-bold text-stone-800">Tambah Pelanggan</h1>
    </div>

    <form action="{{ route('admin.customers.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="full_name" class="block text-sm font-medium text-stone-700 mb-1">Nama Lengkap</label>
            <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required
                   class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:border-amber-800 focus:outline-none">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-stone-700 mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:border-amber-800 focus:outline-none">
        </div>

        <div>
            <label for="whatsapp_number" class="block text-sm font-medium text-stone-700 mb-1">No. WhatsApp</label>
            <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required
                   class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:border-amber-800 focus:outline-none">
        </div>

        <div>
            <label for="city" class="block text-sm font-medium text-stone-700 mb-1">Kota</label>
            <input type="text" id="city" name="city" value="{{ old('city') }}" required
                   class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:border-amber-800 focus:outline-none">
        </div>

        <div>
            <label for="shipping_address" class="block text-sm font-medium text-stone-700 mb-1">Alamat Pengiriman</label>
            <textarea id="shipping_address" name="shipping_address" rows="3" required
                      class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:border-amber-800 focus:outline-none">{{ old('shipping_address') }}</textarea>
        </div>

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
            </a>
        </div>
    </form>
</div>
@endsection