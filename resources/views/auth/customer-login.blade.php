@extends('layouts.app')

@section('title', 'Login Pelanggan')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-2xl shadow border border-stone-200">
    <div class="mb-4">
        <a href="{{ route('login.choice') }}" class="text-xs text-amber-800 hover:underline">&larr; Ganti pilihan peran login</a>
        <h1 class="text-xl font-bold text-stone-900 mt-1">Login Pelanggan</h1>
        <p class="text-sm text-stone-500">Masuk menggunakan email dan nomor HP yang terdaftar sebagai pelanggan.</p>
    </div>

    <form action="{{ route('customer.login.post') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Email Pelanggan</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   placeholder="contoh@email.com"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">No. HP / WhatsApp</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required
                   placeholder="081234567890"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white py-2.5 rounded-lg text-sm font-medium">
            Masuk sebagai Pelanggan
        </button>
        <p class="text-xs text-center text-stone-500 mt-4">
    Belum punya data pelanggan?
    <a href="{{ route('customer.register') }}" class="text-emerald-700 font-semibold hover:underline">
        Daftar Pelanggan Baru
    </a>
</p>
    </form>
</div>
@endsection