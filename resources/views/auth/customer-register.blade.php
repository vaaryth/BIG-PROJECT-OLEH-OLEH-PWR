@extends('layouts.app')

@section('title', 'Daftar Pelanggan Baru')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-2xl shadow border border-stone-200">
    <div class="mb-4">
        <a href="{{ route('customer.login') }}" class="text-xs text-emerald-700 hover:underline">&larr; Kembali ke Login Pelanggan</a>
        <h1 class="text-xl font-bold text-stone-900 mt-1">Daftar Akun Pelanggan Baru</h1>
        <p class="text-sm text-stone-500">Lengkapi data di bawah ini untuk mendaftar sebagai pelanggan dan langsung masuk.</p>
    </div>

    <form action="{{ route('customer.register.post') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   placeholder="Contoh: Rina Wijaya"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       placeholder="rina@example.com"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">No. HP / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                       placeholder="081234567890"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Kota / Kabupaten</label>
            <input type="text" name="city" value="{{ old('city', 'Purworejo') }}" required
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="3" required placeholder="Masukkan alamat pengiriman..."
                      class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">{{ old('address') }}</textarea>
        </div>

        <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white py-2.5 rounded-lg text-sm font-medium">
            Daftar &amp; Masuk Pelanggan
        </button>
    </form>
</div>
@endsection