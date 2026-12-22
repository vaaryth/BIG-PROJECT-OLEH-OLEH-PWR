@extends('layouts.admin')
@section('title', 'Manajemen Produk')
@section('content')
<div class="bg-white rounded-2xl border border-line p-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-line">
        <h1 class="text-2xl font-bold">Manajemen Produk</h1>
        <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">+ Tambah Produk</a>
    </div>

    {{-- Pencarian --}}
    <form method="GET" class="my-5 flex gap-2 max-w-md">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama produk atau UMKM..." class="w-full px-4 py-2 rounded-full border border-line text-sm">
        <button type="submit" class="px-4 py-2 rounded-full bg-burgundy-dark text-white text-xs font-semibold">Cari</button>
    </form>

    {{-- Tabel Seluruh Data Produk --}}
    <div class="overflow-x-auto border border-line rounded-xl">
        <table class="w-full text-left text-sm">
            <thead class="bg-sand text-xs font-semibold text-muted">
                <tr>
                    <th class="p-3.5">Foto</th>
                    <th class="p-3.5">Nama Produk</th>
                    <th class="p-3.5">Mitra UMKM</th>
                    <th class="p-3.5">Asal</th>
                    <th class="p-3.5 text-right">Harga</th>
                    <th class="p-3.5 text-right">Stok</th>
                    <th class="p-3.5 text-right">Berat</th>
                    <th class="p-3.5 text-right">Masa Simpan</th>
                    <th class="p-3.5">Deskripsi</th>
                    <th class="p-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach($items as $p)
                <tr>
                    <td class="p-3.5">
                        <img src="{{ asset($p->image ?: '/images/no-image.svg') }}" alt="{{ $p->name }}" class="w-16 h-16 rounded-xl object-cover border border-line">
                    </td>
                    <td class="p-3.5 font-semibold min-w-40">{{ $p->name }}</td>
                    <td class="p-3.5 text-xs min-w-36">{{ $p->umkm_name }}</td>
                    <td class="p-3.5 text-xs text-muted">{{ $p->origin }}</td>
                    <td class="p-3.5 text-right whitespace-nowrap tabular-nums">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right tabular-nums">{{ $p->stock }}</td>
                    <td class="p-3.5 text-right whitespace-nowrap">{{ $p->weight }} gr</td>
                    <td class="p-3.5 text-right whitespace-nowrap">{{ $p->shelf_life }} hari</td>
                    <td class="p-3.5 text-xs min-w-48 max-w-64 break-words">{{ $p->description }}</td>
                    <td class="p-3.5 text-right whitespace-nowrap space-x-1">
                        <a href="{{ route('admin.products.edit', $p) }}" class="px-3 py-1 rounded-full border border-line text-xs font-semibold">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 rounded-full bg-burgundy-soft text-burgundy text-xs font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
