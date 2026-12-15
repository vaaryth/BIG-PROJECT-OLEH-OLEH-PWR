@extends('layouts.auth')
@section('title', 'Atur Ulang Password — PurwoRasa')
@section('content')
<p class="text-[11px] font-bold uppercase tracking-[.18em] text-burgundy">KEAMANAN AKUN</p>
<h1 class="mt-2 font-serif text-3xl font-extrabold">Atur ulang password</h1>
<form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div><label for="email" class="block text-sm font-semibold mb-1.5">Email</label><input id="email" name="email" type="email" value="{{ old('email', $email) }}" required class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm"></div>
    <div><label for="password" class="block text-sm font-semibold mb-1.5">Password baru</label><input id="password" name="password" type="password" required autocomplete="new-password" class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm"></div>
    <div><label for="password_confirmation" class="block text-sm font-semibold mb-1.5">Ulangi password baru</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm"></div>
    <button class="w-full rounded-full bg-burgundy hover:bg-burgundy-hover px-5 py-3 text-sm font-bold text-white">Simpan password baru</button>
</form>
@endsection
