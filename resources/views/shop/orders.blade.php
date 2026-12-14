@extends('layouts.app')

@section('title', 'Riwayat Pesanan — PurwoRasa')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-stone-900">Riwayat Pesanan Saya</h1>
        <p class="text-sm text-stone-600">Daftar transaksi camilan &amp; oleh-oleh Purworejo yang telah Anda buat.</p>
    </div>
    <a href="{{ route('shop.index') }}" class="px-4 py-2 rounded-lg bg-amber-800 hover:bg-amber-900 text-white text-sm font-medium">
        Belanja Lagi
    </a>
</div>

<div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm divide-y divide-stone-200">
        <thead class="bg-stone-100 text-left">
            <tr>
                <th class="px-4 py-3">Kode Pesanan</th>
                <th class="px-4 py-3">Produk</th>
                <th class="px-4 py-3">Jumlah</th>
                <th class="px-4 py-3">Total Harga</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Tanggal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-200">
            @forelse ($orders as $order)
                <tr>
                    <td class="px-4 py-3 font-mono font-semibold text-stone-900">{{ $order->order_code }}</td>
                    <td class="px-4 py-3">{{ $order->product->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $order->quantity }}</td>
                    <td class="px-4 py-3 font-semibold text-amber-900">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-900">
                            {{ strtoupper($order->status ?? 'pending') }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-stone-500">
                        {{ optional($order->created_at)->format('d M Y H:i') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-stone-500">
                        Belum ada riwayat pesanan untuk akun ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $orders->links() }}</div>
@endsection