@extends('layouts.admin')
@section('title', 'Pesanan Masuk')
@section('content')
<div class="bg-white rounded-2xl border border-line p-6">
    {{-- Header halaman dan tombol tambah pesanan manual oleh admin --}}
    <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-line">
        <h1 class="text-2xl font-bold">Pesanan Masuk</h1>
        <a href="{{ route('admin.orders.create') }}" class="px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">+ Tambah Pesanan</a>
    </div>

    {{-- Form pencarian pesanan berdasarkan kode invoice atau nama pembeli --}}
    <form method="GET" class="my-5 flex gap-2 max-w-md">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari invoice atau nama pembeli..." class="w-full px-4 py-2 rounded-full border border-line text-sm">
        <button type="submit" class="px-4 py-2 rounded-full bg-burgundy-dark text-white text-xs font-semibold">Cari</button>
    </form>

    {{-- Tabel daftar pesanan masuk --}}
    <div class="overflow-x-auto border border-line rounded-xl">
        <table class="w-full text-left text-sm">
            <thead class="bg-sand text-xs font-semibold text-muted">
                <tr><th class="p-3.5">Invoice</th><th class="p-3.5">Pembeli</th><th class="p-3.5">Item</th><th class="p-3.5 text-right">Total</th><th class="p-3.5">Status</th><th class="p-3.5 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach($items as $o)
                <tr>
                    {{-- Kode invoice dan informasi singkat pembeli --}}
                    <td class="p-3.5 font-bold">{{ $o->order_code }}</td>
                    <td class="p-3.5">{{ $o->customer_name }} ({{ $o->city }})</td>

                    {{-- Ringkasan item, total tagihan (termasuk ongkir), dan status proses --}}
                    <td class="p-3.5 text-xs text-muted">{{ $o->items_summary }}</td>
                    <td class="p-3.5 text-right font-bold tabular-nums">Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
                    <td class="p-3.5 text-xs font-bold uppercase">{{ $o->status }}</td>

                    {{-- Aksi edit dan hapus pesanan --}}
                    <td class="p-3.5 text-right whitespace-nowrap space-x-1">
                        <a href="{{ route('admin.orders.edit', $o) }}" class="px-3 py-1 rounded-full border border-line text-xs font-semibold">Edit</a>
                        <form method="POST" action="{{ route('admin.orders.destroy', $o) }}" class="inline">@csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1 rounded-full bg-burgundy-soft text-burgundy text-xs font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Navigasi paginasi dengan query pencarian tetap terjaga --}}
    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection