@extends('layouts.app')

@section('title', 'Edit Produk Oleh-Oleh')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow border border-stone-200">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold">Edit Produk &amp; Camilan Khas Purworejo</h1>
        <a href="{{ route('admin.products.index') }}" class="text-sm text-stone-600 hover:underline">Kembali</a>
    </div>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">UMKM</label>
            <select name="umkm_partner_id" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm bg-white">
                <option value="">-- Pilih UMKM --</option>
                @foreach ($umkmPartners as $umkmPartner)
                    <option value="{{ $umkmPartner->id }}" @selected(old('umkm_partner_id', $product->umkm_partner_id) == $umkmPartner->id)>
                        {{ $umkmPartner->business_name }}
                    </option>
                @endforeach
            </select>
            @error('umkm_partner_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Asal Daerah</label>
                <input type="text" name="origin_area" value="{{ old('origin_area', $product->origin_area) }}" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Berat (gram)</label>
                <input type="number" name="weight_gram" min="1" value="{{ old('weight_gram', $product->weight_gram) }}" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Harga (Rp)</label>
                <input type="number" name="price" min="0" step="100" value="{{ old('price', $product->price) }}" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Stok</label>
                <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock) }}" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea name="description" rows="3"
                      class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="pt-2 flex justify-end gap-2">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-lg border text-sm">Batal</a>
            <button type="submit" class="bg-amber-800 hover:bg-amber-900 text-white px-5 py-2 rounded-lg text-sm font-medium">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection