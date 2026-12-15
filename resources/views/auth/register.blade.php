@extends('layouts.auth')
@section('title', 'Daftar — PurwoRasa')
@section('content')
<p class="text-[11px] font-bold uppercase tracking-[.18em] text-burgundy">GABUNG BERSAMA KAMI</p>
<h1 class="mt-2 font-serif text-3xl font-extrabold">Buat akun pelanggan</h1>
<p class="mt-2 text-sm text-muted">Daftar untuk menyimpan dan memantau pesanan oleh-oleh.</p>
<form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
    @csrf
    <div><label class="block text-sm font-semibold mb-1.5" for="name">Nama lengkap</label><input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm"></div>
    <div><label class="block text-sm font-semibold mb-1.5" for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm"></div>
    <div><label class="block text-sm font-semibold mb-1.5" for="password">Password</label><input id="password" name="password" type="password" required autocomplete="new-password" class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm"></div>
    <div><label class="block text-sm font-semibold mb-1.5" for="password_confirmation">Ulangi password</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm"></div>
    <button class="w-full rounded-full bg-burgundy hover:bg-burgundy-hover px-5 py-3 text-sm font-bold text-white">Daftar sekarang</button>
</form>
<p class="mt-5 text-center text-sm text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-burgundy">Masuk</a></p>
@endsection
