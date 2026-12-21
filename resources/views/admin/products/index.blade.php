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

    {{-- Tabel Produk --}}
    <div class="overflow-x-auto border border-line rounded-xl">
        <table class="w-full text-left text-sm">
            <thead class="bg-sand text-xs font-semibold text-muted">
                <tr>
                    <th class="p-3.5">Produk</th>
                    <th class="p-3.5">Asal</th>
                    <th class="p-3.5 text-right">Harga</th>
                    <th class="p-3.5 text-right">Stok</th>
                    <th class="p-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach($items as $p)
                <tr>
                    <td class="p-3.5 font-semibold">{{ $p->name }}</td>
                    <td class="p-3.5 text-xs text-muted">{{ $p->origin }}</td>
                    <td class="p-3.5 text-right tabular-nums">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right tabular-nums">{{ $p->stock }}</td>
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
