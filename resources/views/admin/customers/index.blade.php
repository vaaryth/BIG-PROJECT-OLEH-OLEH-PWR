@extends('layouts.app')

@section('title', 'CRUD Pelanggan')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">CRUD 3 — Data Pelanggan</h1>
    <a href="{{ route('admin.customers.create') }}" class="bg-amber-800 hover:bg-amber-900 text-white px-4 py-2 rounded-lg text-sm">
        + Tambah Pelanggan
    </a>
</div>

<form action="{{ route('admin.customers.index') }}" method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ $search ?? $q ?? '' }}"
           placeholder="Cari nama pelanggan, email, WhatsApp, atau kota..."
           class="w-full sm:w-96 border rounded-lg px-3 py-2 text-sm bg-white">
    <button type="submit" class="bg-stone-800 hover:bg-stone-900 text-white px-4 py-2 rounded-lg text-sm">Cari</button>
    @if (!empty($search ?? $q ?? ''))
        <a href="{{ route('admin.customers.index') }}" class="border bg-white hover:bg-stone-50 text-stone-700 px-3 py-2 rounded-lg text-sm">
            Reset
        </a>
    @endif
</form>

<div class="bg-white rounded-xl shadow border overflow-x-auto">
    <table class="min-w-full text-sm divide-y">
        <thead class="bg-stone-100 text-left">
            <tr>
                <th class="px-4 py-3">Nama Pelanggan</th>
                <th class="px-4 py-3">Email &amp; WA</th>
                <th class="px-4 py-3">Kota</th>
                <th class="px-4 py-3">Alamat</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($items ?? $customers as $customer)
                @php
                    $customerName = $customer->full_name ?? $customer->name ?? '-';
                    $customerWa = $customer->whatsapp_number ?? $customer->phone ?? '-';
                    $customerAddress = $customer->shipping_address ?? $customer->address ?? '-';
                @endphp
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $customerName }}</td>
                    <td class="px-4 py-3">
                        <div>{{ $customer->email ?? '-' }}</div>
                        <div class="text-xs text-stone-500">{{ $customerWa }}</div>
                    </td>
                    <td class="px-4 py-3">{{ $customer->city ?? '-' }}</td>
                    <td class="px-4 py-3 text-stone-600">{{ $customerAddress }}</td>
                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('admin.customers.edit', $customer) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus data pelanggan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-stone-500">Data tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ ($items ?? $customers)->links() }}</div>
@endsection