<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PurwoRasa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-50 text-stone-800 min-h-screen flex flex-col">
    @php
        $cartQtyTotal = collect(session('cart', []))->sum('quantity');
    @endphp

    <nav class="bg-amber-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ auth()->check() ? route('admin.products.index') : route('login.choice') }}"
               class="font-bold text-lg tracking-wide">
                PurwoRasa
            </a>

            <div class="flex flex-wrap items-center gap-4 text-sm">
                @auth
                    <a href="{{ route('admin.categories.index') }}" class="hover:text-amber-200">Kategori</a>
                    <a href="{{ route('admin.products.index') }}" class="hover:text-amber-200">Produk</a>
                    <a href="{{ route('admin.customers.index') }}" class="hover:text-amber-200">Pelanggan</a>
                    <a href="{{ route('admin.orders.index') }}" class="hover:text-amber-200">Pesanan</a>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-amber-700 hover:bg-amber-600 px-3 py-1 rounded">
                            Logout ({{ auth()->user()->name }})
                        </button>
                    </form>
                @elseif (session('customer_id'))
                    <a href="{{ route('shop.index') }}" class="hover:text-amber-200 transition">
                        Katalog Pembeli
                    </a>
                    <a href="{{ route('shop.cart') }}" class="hover:text-amber-200 transition">
                        Keranjang ({{ $cartQtyTotal }})
                    </a>
                    <a href="{{ route('shop.checkout.page') }}" class="hover:text-amber-200 transition">
                        Checkout
                    </a>
                    <a href="{{ route('shop.orders') }}" class="hover:text-amber-200 transition">
                        Riwayat Pesanan
                    </a>

                    <span class="text-xs text-amber-100">
                        Pelanggan: <strong>{{ session('customer_name') }}</strong>
                    </span>
                    <a href="{{ route('login.choice') }}" class="bg-amber-600 hover:bg-amber-500 px-3 py-1.5 rounded font-medium">
                        Ganti Akun
                    </a>
                @else
                    <a href="{{ route('login.choice') }}" class="bg-amber-600 hover:bg-amber-500 px-3 py-1.5 rounded font-medium">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6">
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-100 border border-emerald-300 text-emerald-900 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-900 px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-900 px-4 py-3 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-stone-200 text-stone-600 text-center text-xs py-4">
        E-Commerce Toko Oleh-Oleh &amp; Camilan Khas Daerah Purworejo — Laravel 13 + Blade + Tailwind CSS
    </footer>
</body>
</html>