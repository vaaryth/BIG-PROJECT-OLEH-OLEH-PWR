@extends('layouts.admin')
@section('title', 'Tambah Produk')
@section('content')

<div class="bg-white rounded-2xl border border-line p-6 max-w-2xl">
    <h1 class="text-2xl font-bold pb-4 border-b border-line">Tambah Produk</h1>

    <form method="POST"
          action="{{ route('admin.products.store') }}"
          enctype="multipart/form-data"
          class="mt-5 space-y-4 text-sm">

        @csrf

        {{-- Foto Produk --}}
        <div>
            <label class="block text-xs font-semibold mb-1">
                Foto Produk <span class="text-red-600">*</span>
            </label>

            <input
                type="file"
                name="image_file"
                accept=".jpg,.jpeg,.png,.webp"
                required
                class="block w-full text-xs"
            >

            <p class="text-xs text-gray-500 mt-1">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </p>

            @error('image_file')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nama Produk --}}
        <div>
            <label class="block text-xs font-semibold mb-1">
                Nama Produk <span class="text-red-600">*</span>
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                maxlength="150"
                class="w-full px-3.5 py-2 rounded-xl border border-line"
            >

            @error('name')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Mitra UMKM --}}
        <div>
            <label class="block text-xs font-semibold mb-1">
                Mitra UMKM <span class="text-red-600">*</span>
            </label>

            <select
                name="umkm_partner_id"
                required
                class="w-full px-3.5 py-2 rounded-xl border border-line"
            >
                <option value="" disabled
                    {{ old('umkm_partner_id') ? '' : 'selected' }}>
                    -- Pilih Mitra UMKM --
                </option>

                @foreach($umkmPartners as $u)
                    <option
                        value="{{ $u->id }}"
                        {{ old('umkm_partner_id') == $u->id ? 'selected' : '' }}
                    >
                        {{ $u->business_name }}
                    </option>
                @endforeach
            </select>

            @error('umkm_partner_id')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Harga, Stok, Berat --}}
        <div class="grid grid-cols-3 gap-3">

            <div>
                <label class="block text-xs font-semibold mb-1">
                    Harga <span class="text-red-600">*</span>
                </label>

                <input
                    type="number"
                    name="price"
                    value="{{ old('price') }}"
                    min="1000"
                    step="1"
                    required
                    class="w-full px-3.5 py-2 rounded-xl border border-line"
                >

                @error('price')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1">
                    Stok <span class="text-red-600">*</span>
                </label>

                <input
                    type="number"
                    name="stock"
                    value="{{ old('stock') }}"
                    min="0"
                    step="1"
                    required
                    class="w-full px-3.5 py-2 rounded-xl border border-line"
                >

                @error('stock')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1">
                    Berat (gr) <span class="text-red-600">*</span>
                </label>

                <input
                    type="number"
                    name="weight"
                    value="{{ old('weight') }}"
                    min="50"
                    step="1"
                    required
                    class="w-full px-3.5 py-2 rounded-xl border border-line"
                >

                @error('weight')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Masa Simpan dan Asal --}}
        <div class="grid grid-cols-2 gap-3">

            <div>
                <label class="block text-xs font-semibold mb-1">
                    Masa Simpan (hari) <span class="text-red-600">*</span>
                </label>

                <input
                    type="number"
                    name="shelf_life"
                    value="{{ old('shelf_life') }}"
                    min="1"
                    step="1"
                    required
                    class="w-full px-3.5 py-2 rounded-xl border border-line"
                >

                @error('shelf_life')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1">
                    Asal <span class="text-red-600">*</span>
                </label>

                <input
                    type="text"
                    name="origin"
                    value="{{ old('origin') }}"
                    maxlength="100"
                    required
                    class="w-full px-3.5 py-2 rounded-xl border border-line"
                >

                @error('origin')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Deskripsi --}}
        <div>
            <label class="block text-xs font-semibold mb-1">
                Deskripsi <span class="text-red-600">*</span>
            </label>

            <textarea
                name="description"
                rows="2"
                required
                class="w-full px-3.5 py-2 rounded-xl border border-line"
            >{{ old('description') }}</textarea>

            @error('description')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol --}}
        <div class="flex gap-2 pt-2">

            <button
                type="submit"
                class="px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold"
            >
                Simpan
            </button>

            <a
                href="{{ route('admin.products.index') }}"
                class="px-4 py-2.5 rounded-full border border-line text-xs font-semibold"
            >
                Batal
            </a>

        </div>

    </form>
</div>

@endsection
