@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow border border-stone-200">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold">Tambah Pelanggan</h1>
        <a href="{{ route('admin.customers.index') }}" class="text-sm text-stone-600 hover:underline">Kembali</a>
    </div>

    <form action="{{ route('admin.customers.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   placeholder="Contoh: Budi Santoso"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       placeholder="contoh@email.com"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">No. HP / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                       placeholder="Contoh: 081234567890"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Kota / Kabupaten</label>
            <input type="text" name="city" value="{{ old('city', 'Purworejo') }}" required
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="3" required placeholder="Masukkan alamat pengiriman pelanggan..."
                      class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">{{ old('address') }}</textarea>
        </div>

        <div class="pt-2 flex justify-end gap-2">
            <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 rounded-lg border text-sm">Batal</a>
            <button type="submit" class="bg-amber-800 hover:bg-amber-900 text-white px-5 py-2 rounded-lg text-sm font-medium">
                Simpan Pelanggan
            </button>
        </div>
    </form>
</div>
@endsection