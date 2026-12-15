<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PurwoRasa — Oleh-Oleh Khas Purworejo')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: { colors: {
            cream: '#FAF6F7', sand: '#F3E7EA', ink: '#240E15', muted: '#6B4E57', line: '#E4CFD5',
            burgundy: { DEFAULT: '#7A1C38', hover: '#5E1329', soft: '#FBE8EE', dark: '#380B19' }
        }, fontFamily: { serif: ['Bricolage Grotesque', 'Plus Jakarta Sans', 'sans-serif'], sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'] } } } };
    </script>
    <style>body{font-family:'Plus Jakarta Sans',sans-serif;-webkit-font-smoothing:antialiased}input:focus,select:focus,textarea:focus{outline:none;border-color:#7A1C38;box-shadow:0 0 0 3px rgba(122,28,56,.14)}</style>
</head>
<body class="min-h-screen flex flex-col bg-cream text-ink">
    @if(!empty($showHeader))
    <header class="sticky top-0 z-30 bg-white border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('storefront') }}" class="flex items-center gap-3 shrink-0">
                <span class="grid w-10 h-10 place-items-center rounded-xl bg-burgundy text-white font-serif text-xl font-extrabold">P</span>
                <span class="font-serif text-xl font-extrabold tracking-tight">PurwoRasa</span>
            </a>
            <div class="flex items-center gap-2.5">
                @auth
                    @if(auth()->user()->role === 'customer')
                        <a href="{{ route('cart') }}" title="Keranjang" aria-label="Keranjang" class="relative grid w-10 h-10 place-items-center rounded-xl border border-line bg-white hover:border-burgundy hover:text-burgundy text-ink">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            <span id="cart-total-qty" class="absolute -right-1.5 -top-1.5 hidden min-w-[18px] rounded-full bg-burgundy px-1 py-0.5 text-center text-[10px] font-bold leading-none text-white">0</span>
                        </a>
                        <a href="{{ route('my_orders') }}" title="Pesanan" aria-label="Pesanan" class="grid w-10 h-10 place-items-center rounded-xl border border-line bg-white hover:border-burgundy hover:text-burgundy text-ink">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 4H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2"/><rect x="9" y="2" width="6" height="4" rx="1"/><path d="M8 11h8M8 15h8"/></svg>
                        </a>
                        <span class="hidden sm:inline-flex px-3 py-1.5 rounded-lg bg-burgundy-soft text-burgundy text-xs font-semibold">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button type="submit" class="px-3.5 py-2 rounded-lg border border-line text-xs font-semibold">Keluar</button></form>
                    @else
                        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-lg bg-burgundy hover:bg-burgundy-hover text-white text-xs font-semibold">Panel Admin</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button type="submit" class="px-3.5 py-2 rounded-lg border border-line text-xs font-semibold">Keluar</button></form>
                    @endif
                @else
                    <a href="{{ route('cart') }}" title="Keranjang" aria-label="Keranjang" class="grid w-10 h-10 place-items-center rounded-xl border border-line bg-white hover:border-burgundy hover:text-burgundy text-ink">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    </a>
                    <a href="{{ route('my_orders') }}" title="Pesanan" aria-label="Pesanan" class="grid w-10 h-10 place-items-center rounded-xl border border-line bg-white hover:border-burgundy hover:text-burgundy text-ink">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 4H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2"/><rect x="9" y="2" width="6" height="4" rx="1"/><path d="M8 11h8M8 15h8"/></svg>
                    </a>
                    <a href="{{ route('login') }}" title="Akun" aria-label="Akun" class="grid w-10 h-10 place-items-center rounded-xl bg-burgundy-dark text-white hover:bg-burgundy">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="8" r="4"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </header>
    @endif

    <div class="flex-1 flex flex-col">
        @if(session('success'))
            <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="p-3.5 rounded-xl bg-emerald-100 text-emerald-900 text-xs font-semibold">{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4"><div class="p-3.5 rounded-xl bg-red-50 text-red-800 text-xs font-semibold">{{ session('error') }}</div></div>
        @endif
        @if($errors->any())
            <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4"><div class="p-3.5 rounded-xl bg-red-50 text-red-800 text-xs">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div></div>
        @endif
        @yield('content')
    </div>
    @stack('scripts')
    @auth
        @if(auth()->user()->role === 'customer')
            <script>
                (function () {
                    const badge = document.getElementById('cart-total-qty');
                    if (!badge) return;
                    function updateCartBadge() {
                        let cart = [];
                        try { cart = JSON.parse(localStorage.getItem('purworasa_cart_items') || '[]'); } catch (error) { cart = []; }
                        const total = Array.isArray(cart) ? cart.reduce((sum, item) => sum + Math.max(0, Number(item.qty || 0)), 0) : 0;
                        badge.textContent = total;
                        badge.classList.toggle('hidden', total < 1);
                    }
                    updateCartBadge();
                    window.addEventListener('storage', updateCartBadge);
                    window.addEventListener('purworasa-cart-updated', updateCartBadge);
                })();
            </script>
        @endif
    @endauth
</body>
</html>
