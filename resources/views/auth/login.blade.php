@extends('layouts.app')

@section('title', 'Login Admin / Penjual')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow border border-stone-200">
    <h1 class="text-xl font-bold mb-1">Login Admin / Penjual</h1>
    <p class="text-sm text-stone-500 mb-5">Masuk menggunakan akun terdaftar di database.</p>

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', 'admin@purworejo-oleh2.test') }}" required
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <button type="submit" class="w-full bg-amber-800 hover:bg-amber-900 text-white py-2 rounded-lg text-sm font-medium">
            Masuk ke Panel Admin
        </button>
    </form>
</div>
@endsection