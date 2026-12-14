@extends('layouts.app')

@section('title', 'Edit Data UMKM')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow border border-stone-200">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold">Edit Data UMKM</h1>
    </div>

    <form action="{{ route('admin.umkm-partners.update', $umkmPartner) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Nama Usaha</label>
            <input type="text" name="business_name"
                   value="{{ old('business_name', $umkmPartner->business_name) }}" required
                   placeholder="Contoh: Keripik Singkong Bu Siti"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            @error('business_name')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Nama Pemilik</label>
            <input type="text" name="owner_name"
                   value="{{ old('owner_name', $umkmPartner->owner_name) }}" required
                   placeholder="Masukkan nama pemilik usaha"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            @error('owner_name')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Asal Kecamatan</label>
            <input type="text" name="origin_district"
                   value="{{ old('origin_district', $umkmPartner->origin_district) }}" required
                   placeholder="Contoh: Purworejo"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            @error('origin_district')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Kategori Usaha</label>
            <input type="text" name="category"
                   value="{{ old('category', $umkmPartner->category) }}" required
                   placeholder="Contoh: Makanan Ringan"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            @error('category')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Nomor Telepon</label>
            <input type="text" name="phone"
                   value="{{ old('phone', $umkmPartner->phone) }}" required
                   placeholder="Contoh: 081234567890"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            @error('phone')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2 flex justify-end gap-2">
            <a href="{{ route('admin.umkm-partners.index') }}" class="px-4 py-2 rounded-lg border text-sm">Batal</a>
            <button type="submit" class="bg-amber-800 hover:bg-amber-900 text-white px-5 py-2 rounded-lg text-sm font-medium">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection