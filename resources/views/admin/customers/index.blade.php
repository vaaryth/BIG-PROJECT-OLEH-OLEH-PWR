@extends('layouts.app')

@section('title', 'CRUD Pelanggan')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">CRUD 3 — Data Pelanggan</h1>
    <a href="{{ route('admin.customers.create') }}" class="bg-amber-800 text-white px-4 py-2 rounded-lg text-sm">+ Tambah Pelanggan</a>
</div>

<form action="{{ route('admin.customers.index') }}" method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, email, HP, atau kota..."
           class="w-full sm:w-96 border rounded-lg px-3 py-2 text-sm bg-white">
    <button type="submit" class="bg-stone-800 text-white px-4 py-2 rounded-lg text-sm">Cari</button>
</form>

<div class="bg-white rounded-xl shadow border overflow-x-auto">
    <table class="min-w-full text-sm divide-y">
        <thead class="bg-stone-100 text-left">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email / HP</th>
                <th class="px-4 py-3">Kota</th>
                <th class="px-4 py-3">Total Order</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($customers as $customer)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $customer->name }}</td>
                    <td class="px-4 py-3">{{ $customer->email }}<br><span class="text-xs text-stone-500">{{ $customer->phone }}</span></td>
                    <td class="px-4 py-3">{{ $customer->city }}</td>
                    <td class="px-4 py-3">{{ $customer->orders_count }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.customers.edit', $customer) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pelanggan?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-stone-500">Data tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $customers->links() }}</div>
@endsection