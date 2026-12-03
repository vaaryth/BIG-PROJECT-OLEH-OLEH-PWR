@extends('layouts.app')

@section('title', 'CRUD Kategori Oleh-Oleh')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">CRUD 1 — Kategori Oleh-Oleh</h1>
    <a href="{{ route('admin.categories.create') }}" class="bg-amber-800 text-white px-4 py-2 rounded-lg text-sm">+ Tambah Kategori</a>
</div>

<form action="{{ route('admin.categories.index') }}" method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama kategori..."
           class="w-full sm:w-80 border rounded-lg px-3 py-2 text-sm bg-white">
    <button type="submit" class="bg-stone-800 text-white px-4 py-2 rounded-lg text-sm">Cari</button>
</form>

<div class="bg-white rounded-xl shadow border overflow-x-auto">
    <table class="min-w-full text-sm divide-y">
        <thead class="bg-stone-100 text-left">
            <tr>
                <th class="px-4 py-3">Nama Kategori</th>
                <th class="px-4 py-3">Deskripsi</th>
                <th class="px-4 py-3">Jumlah Produk</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($categories as $category)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                    <td class="px-4 py-3">{{ $category->description ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $category->products_count }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-stone-500">Data tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection