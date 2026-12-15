@extends('layouts.auth')

@php($isAdmin = $role === 'admin')

@section('title', $isAdmin ? 'Login Admin — PurwoRasa' : 'Login Pelanggan — PurwoRasa')

@section('content')
<p class="text-[11px] font-bold uppercase tracking-[.18em] text-burgundy">{{ $isAdmin ? 'AKSES ADMIN / PENJUAL' : 'AKSES PELANGGAN' }}</p>
<h1 class="mt-2 font-serif text-3xl font-extrabold">{{ $isAdmin ? 'Login Admin / Penjual' : 'Login Pelanggan' }}</h1>
<p class="mt-2 text-sm text-muted leading-6">Masukkan email dan password akun {{ $isAdmin ? 'admin' : 'pelanggan' }} untuk melanjutkan.</p>

<form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
    @csrf
    <input type="hidden" name="role" value="{{ $role }}">
    <div><label for="email" class="block text-sm font-semibold mb-1.5">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm"></div>
    <div><label for="password" class="block text-sm font-semibold mb-1.5">Password</label><input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm"></div>
    <label class="flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="remember" value="1" class="rounded border-line text-burgundy"> Ingat saya</label>
    <button class="w-full rounded-full bg-burgundy hover:bg-burgundy-hover px-5 py-3 text-sm font-bold text-white">{{ $isAdmin ? 'Masuk sebagai Admin' : 'Masuk sebagai Pelanggan' }}</button>
</form>

<div class="mt-5 flex justify-between gap-3 text-xs font-semibold">
    <a href="{{ route('password.request') }}" class="text-burgundy hover:underline">Lupa password?</a>
    @unless($isAdmin)
        <a href="{{ route('register') }}" class="text-burgundy hover:underline">Buat akun pelanggan</a>
    @endunless
</div>

<p class="mt-6 text-[11px] text-muted leading-5">
    Akun demo admin: admin@purworasa.id / admin123<br>
    Akun demo pelanggan: nadia@purworasa.id / beli123
</p>

<a href="{{ route('login') }}" class="mt-6 block text-center text-sm font-semibold text-muted hover:text-burgundy">← Kembali ke pilihan mode masuk</a>
@endsection