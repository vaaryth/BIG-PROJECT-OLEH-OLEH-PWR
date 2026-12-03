@extends('layouts.app')

@section('title', 'Katalog Oleh-Oleh Khas Purworejo')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-stone-900">Oleh-Oleh &amp; Camilan Khas Daerah Purworejo</h1>
    <p class="text-sm text-stone-600">Temukan camilan khas seperti Geblek, Lanting, Clorot, dan produk lokal Purworejo.</p>
</div>

<form action="{{ route('shop.index') }}" method="GET" class="mb-6 flex flex-col sm:flex-row gap-2">
    <input type="text" name="search" value="{{ $search ?? '' }}"
           placeholder="Cari nama camilan, asal daerah (Grabag, Kutoarjo, Kaligesing)..."
           class="flex-1 border border-stone-300 rounded-lg px-4 py-2 text-sm bg-white">
    <select name="category_id" class="border border-stone-300 rounded-lg px-3 py-2 text-sm bg-white">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @selected(($categoryId ?? '') == $cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-amber-800 hover:bg-amber-900 text-white px-5 py-2 rounded-lg text-sm font-medium">
        Cari
    </button>
    @if(!empty($search) || !empty($categoryId))
        <a href="{{ route('shop.index') }}" class="bg-stone-200 hover:bg-stone-300 text-stone-700 px-4 py-2 rounded-lg text-sm flex items-center justify-center">
            Reset
        </a>
    @endif
</form>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    @forelse ($products as $product)
        <div class="bg-white rounded-xl shadow border border-stone-200 p-4 flex flex-col justify-between">
            <div>
                <span class="inline-block text-xs bg-amber-100 text-amber-900 px-2 py-0.5 rounded mb-2">
                    {{ $product->category->name ?? 'Umum' }}
                </span>
                <h2 class="font-bold text-base text-stone-900">{{ $product->name }}</h2>
                <p class="text-xs text-stone-500 mt-0.5">Asal: {{ $product->origin_area }} • {{ $product->weight_gram }}g</p>
                <p class="text-sm text-stone-600 mt-2 line-clamp-2">{{ $product->description }}</p>
            </div>

            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between">
                <div>
                    <div class="font-bold text-amber-900">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <div class="text-xs text-stone-500">Stok: {{ $product->stock }}</div>
                </div>
                <a href="{{ route('shop.show', $product) }}"
                   class="bg-amber-700 hover:bg-amber-800 text-white px-3 py-1.5 rounded-lg text-xs font-medium">
                    Pesan
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white p-8 rounded-xl text-center text-stone-500 border border-stone-200">
            Produk oleh-oleh tidak ditemukan.
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $products->links() }}
</div>
@endsection