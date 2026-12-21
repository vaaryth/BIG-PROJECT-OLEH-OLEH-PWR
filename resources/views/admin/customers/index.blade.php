@extends('layouts.admin')
@section('title', 'Data Pelanggan')
@section('content')
<div class="bg-white rounded-2xl border border-line p-6">
    <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-line">
        <h1 class="text-2xl font-bold">Data Pelanggan</h1>
        <a href="{{ route('admin.customers.create') }}" class="px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">+ Tambah Pelanggan</a>
    </div>
    <form method="GET" class="my-5 flex gap-2 max-w-md">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, kota, atau WhatsApp..." class="w-full px-4 py-2 rounded-full border border-line text-sm">
        <button type="submit" class="px-4 py-2 rounded-full bg-burgundy-dark text-white text-xs font-semibold">Cari</button>
    </form>
    <div class="overflow-x-auto border border-line rounded-xl">
        <table class="w-full text-left text-sm">
            <thead class="bg-sand text-xs font-semibold text-muted">
                <tr>
                    <th class="p-3.5">Nama</th>
                    <th class="p-3.5">Email &amp; WA</th>
                    <th class="p-3.5">Kota</th>
                    <th class="p-3.5">Alamat</th>
                    <th class="p-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach($items as $c)
                <tr>
                    <td class="p-3.5 font-semibold">{{ $c->full_name }}</td>
                    <td class="p-3.5 text-xs">{{ $c->email }} • {{ $c->whatsapp_number }}</td>
                    <td class="p-3.5">{{ $c->city }}</td>
                    <td class="p-3.5 text-xs text-muted">{{ $c->shipping_address }}</td>
                    <td class="p-3.5 text-right whitespace-nowrap space-x-1">
                        <a href="{{ route('admin.customers.edit', $c) }}" class="px-3 py-1 rounded-full border border-line text-xs font-semibold">Edit</a>
                        <form method="POST" action="{{ route('admin.customers.destroy', $c) }}" class="inline">@csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1 rounded-full bg-burgundy-soft text-burgundy text-xs font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection