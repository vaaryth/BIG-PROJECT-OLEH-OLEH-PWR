@extends('layouts.auth')
@section('title', 'Lupa Password — PurwoRasa')
@section('content')
<p class="text-[11px] font-bold uppercase tracking-[.18em] text-burgundy">BANTUAN AKUN</p>
<h1 class="mt-2 font-serif text-3xl font-extrabold">Lupa password?</h1>
<p class="mt-2 text-sm text-muted leading-6">Masukkan email akun. Tautan untuk mengatur ulang password akan dikirim melalui email.</p>
<form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
    @csrf
    <div><label for="email" class="block text-sm font-semibold mb-1.5">Email akun</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm"></div>
    <button class="w-full rounded-full bg-burgundy hover:bg-burgundy-hover px-5 py-3 text-sm font-bold text-white">Kirim tautan reset</button>
</form>
<a href="{{ route('login') }}" class="mt-6 block text-center text-sm font-semibold text-muted hover:text-burgundy">← Kembali ke login</a>
@endsection
