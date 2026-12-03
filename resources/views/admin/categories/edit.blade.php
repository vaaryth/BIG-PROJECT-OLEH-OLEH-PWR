@extends('layouts.app')

@section('title', 'Edit Kategori Oleh-Oleh')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow border border-stone-200">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold">Edit Kategori Oleh-Oleh</h1>
        <a href="{{ route('admin.categories.index') }}" class="text-sm text-stone-600 hover:underline">Kembali</a>
    </div>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea name="description" rows="3" placeholder="Deskripsi singkat kategori..."
                      class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="pt-2 flex justify-end gap-2">
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded-lg border text-sm">Batal</a>
            <button type="submit" class="bg-amber-800 hover:bg-amber-900 text-white px-5 py-2 rounded-lg text-sm font-medium">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection