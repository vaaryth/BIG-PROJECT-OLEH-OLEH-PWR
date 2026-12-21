@extends('layouts.admin')
@section('title', 'Mitra UMKM')
@section('content')
<div class="bg-white rounded-2xl border border-line p-6">
    <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-line">
        <h1 class="text-2xl font-bold">Mitra UMKM</h1>
        <a href="{{ route('admin.umkm.create') }}" class="px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">+ Tambah Mitra UMKM</a>
    </div>

    <!-- Form pencarian umkm berdasarkan nama usaha, pemilik, atau kecamatan -->
    <form method="GET" class="my-5 flex gap-2 max-w-md">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari usaha, pemilik, atau kecamatan..." class="w-full px-4 py-2 rounded-full border border-line text-sm">
        <button type="submit" class="px-4 py-2 rounded-full bg-burgundy-dark text-white text-xs font-semibold">Cari</button>
    </form>

    <!-- Tabel daftar umkm -->
    <div class="overflow-x-auto border border-line rounded-xl">
        <table class="w-full text-left text-sm">
            <thead class="bg-sand text-xs font-semibold text-muted">
                <tr><th class="p-3.5">Nama Usaha</th><th class="p-3.5">Pemilik</th><th class="p-3.5">Kecamatan</th><th class="p-3.5">WhatsApp</th><th class="p-3.5 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach($items as $u)
                <tr>
                    <!-- Menampilkan informasi umkm dari tabel umkm_partner -->
                    <td class="p-3.5 font-semibold">{{ $u->business_name }}</td>
                    <td class="p-3.5 text-muted">{{ $u->owner_name }}</td>
                    <td class="p-3.5">{{ $u->origin_district }}</td>
                    <td class="p-3.5 text-xs tabular-nums">{{ $u->phone }}</td>
                    <td class="p-3.5 text-right whitespace-nowrap space-x-1">

                    <!-- Aksi edit dan hapus pesanan -->
                        <a href="{{ route('admin.umkm.edit', $u) }}" class="px-3 py-1 rounded-full border border-line text-xs font-semibold">Edit</a>
                        <form method="POST" action="{{ route('admin.umkm.destroy', $u) }}" class="inline">@csrf @method('DELETE')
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