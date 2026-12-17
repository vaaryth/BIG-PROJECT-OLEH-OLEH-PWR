@extends('layouts.admin')
@section('title', 'Tambah Produk')
@section('content')
<div class="bg-white rounded-2xl border border-line p-6 max-w-2xl">
    <h1 class="text-2xl font-bold pb-4 border-b border-line">Tambah Produk</h1>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4 text-sm">
        @csrf

        <div>
            <label class="block text-xs font-semibold mb-1">Foto Produk</label>
            <input type="file" name="image_file" accept="image/*" class="block w-full text-xs">
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Nama Produk</label>
            <input type="text" name="name" required class="w-full px-3.5 py-2 rounded-xl border border-line">
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Mitra UMKM</label>
            <select name="umkm_partner_id" required class="w-full px-3.5 py-2 rounded-xl border border-line">
                @foreach($umkmPartners as $u)
                    <option value="{{ $u->id }}" {{ old("umkm_partner_id") == $u->id ? "selected" : "" }}>
                        {{ $u->business_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1">Harga</label>
                <input type="number" name="price" required class="w-full px-3.5 py-2 rounded-xl border border-line">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Stok</label>
                <input type="number" name="stock" required class="w-full px-3.5 py-2 rounded-xl border border-line">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Berat (gr)</label>
                <input type="number" name="weight" value="250" required class="w-full px-3.5 py-2 rounded-xl border border-line">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1">Masa Simpan (hari)</label>
                <input type="number" name="shelf_life" value="30" required class="w-full px-3.5 py-2 rounded-xl border border-line">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Asal</label>
                <input type="text" name="origin" value="Kec. Kutoarjo" required class="w-full px-3.5 py-2 rounded-xl border border-line">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Deskripsi</label>
            <textarea name="description" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-line"></textarea>
        </div>

        <div class="flex gap-2 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">Simpan</button>
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2.5 rounded-full border border-line text-xs font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
