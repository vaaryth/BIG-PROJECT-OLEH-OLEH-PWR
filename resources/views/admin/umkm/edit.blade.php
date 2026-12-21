@extends('layouts.admin')
@section('title', 'Edit Mitra UMKM')
@section('content')
<div class="bg-white rounded-2xl border border-line p-6 max-w-xl">
    <h1 class="text-2xl font-bold pb-4 border-b border-line">Edit Mitra UMKM</h1>

    <!-- Form untuk memperbarui data oleh admin -->
    <form method="POST" action="{{ route('admin.umkm.update', $umkm) }}" class="mt-5 space-y-4 text-sm">
        @csrf @method('PUT')

        <!-- menampilkan nama usaha, pemilik, kecamatan, dan whatsapp yang sebelumnya sudah tersimpan -->
        <div><label class="block text-xs font-semibold mb-1">Nama Usaha</label><input type="text" name="business_name" value="{{ $umkm->business_name }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        <div><label class="block text-xs font-semibold mb-1">Pemilik</label><input type="text" name="owner_name" value="{{ $umkm->owner_name }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        <div><label class="block text-xs font-semibold mb-1">Kecamatan</label><input type="text" name="origin_district" value="{{ $umkm->origin_district }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        <div><label class="block text-xs font-semibold mb-1">WhatsApp</label><input type="text" name="phone" value="{{ $umkm->phone }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        <div class="flex gap-2 pt-2">

        <!-- tombol button untuk mengirim perubahan data ke fungsi update() pada UmkmPartnerController -->
            <button type="submit" class="px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">Perbarui</button>
            <a href="{{ route('admin.umkm.index') }}" class="px-4 py-2.5 rounded-full border border-line text-xs font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection