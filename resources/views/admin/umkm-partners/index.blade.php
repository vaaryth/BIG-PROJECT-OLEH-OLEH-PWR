@extends('layouts.app')

@section('title', 'Data UMKM')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">Data UMKM</h1>
    <a href="{{ route('admin.umkm-partners.create') }}" class="bg-amber-800 text-white px-4 py-2 rounded-lg text-sm">+ Tambah UMKM</a>
</div>

<form action="{{ route('admin.umkm-partners.index') }}" method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama UMKM..."
           class="w-full sm:w-80 border rounded-lg px-3 py-2 text-sm bg-white">
    <button type="submit" class="bg-stone-800 text-white px-4 py-2 rounded-lg text-sm">Cari</button>
</form>

<div class="bg-white rounded-xl shadow border overflow-x-auto">
    <table class="min-w-full text-sm divide-y">
        <thead class="bg-stone-100 text-left">
            <tr>
                <th class="px-4 py-3">Nama Usaha</th>
                <th class="px-4 py-3">Nama Pemilik</th>
                <th class="px-4 py-3">Asal Kecamatan</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Nomor Telepon</th>
                <th class="px-4 py-3">Jumlah Produk</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($umkmPartners as $umkmPartner)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $umkmPartner->business_name }}</td>
                    <td class="px-4 py-3">{{ $umkmPartner->owner_name }}</td>
                    <td class="px-4 py-3">{{ $umkmPartner->origin_district }}</td>
                    <td class="px-4 py-3">{{ $umkmPartner->category }}</td>
                    <td class="px-4 py-3">{{ $umkmPartner->phone }}</td>
                    <td class="px-4 py-3">{{ $umkmPartner->products_count }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.umkm-partners.edit', $umkmPartner) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.umkm-partners.destroy', $umkmPartner) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data UMKM?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-stone-500">Data tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $umkmPartners->links() }}</div>
@endsection
