<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Oleh-Oleh Khas Purworejo')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-50 text-stone-800 min-h-screen flex flex-col">
    <nav class="bg-amber-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('shop.index') }}" class="font-bold text-lg tracking-wide">
                Oleh-Oleh Purworejo
            </a>

            <div class="flex flex-wrap items-center gap-4 text-sm">
                <a href="{{ route('shop.index') }}" class="hover:text-amber-200">Katalog Pembeli</a>

                @auth
                    <a href="{{ route('admin.categories.index') }}" class="hover:text-amber-200">CRUD Kategori</a>
                    <a href="{{ route('admin.products.index') }}" class="hover:text-amber-200">CRUD Produk</a>
                    <a href="{{ route('admin.customers.index') }}" class="hover:text-amber-200">CRUD Pelanggan</a>
                    <a href="{{ route('admin.orders.index') }}" class="hover:text-amber-200">CRUD Pesanan</a>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-amber-700 hover:bg-amber-600 px-3 py-1 rounded">
                            Logout ({{ auth()->user()->name }})
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-amber-600 hover:bg-amber-500 px-3 py-1.5 rounded font-medium">
                        Login Admin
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