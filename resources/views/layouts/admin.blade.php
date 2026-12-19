<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin PurwoRasa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>tailwind.config={theme:{extend:{colors:{cream:'#FAF6F7',sand:'#F3E7EA',ink:'#240E15',muted:'#6B4E57',line:'#E4CFD5',burgundy:{DEFAULT:'#7A1C38',hover:'#5E1329',soft:'#FBE8EE',dark:'#380B19'}},fontFamily:{serif:['Bricolage Grotesque','Plus Jakarta Sans','sans-serif'],sans:['Plus Jakarta Sans','system-ui','sans-serif']}}}};</script>
    <style>body{font-family:'Plus Jakarta Sans',sans-serif;-webkit-font-smoothing:antialiased}input:focus,select:focus,textarea:focus{outline:none;border-color:#7A1C38;box-shadow:0 0 0 3px rgba(122,28,56,.14)}</style>
</head>
<body class="min-h-screen flex flex-col bg-cream text-ink">
<header class="bg-burgundy-dark text-white border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-3.5 flex items-center justify-between gap-4 border-b border-white/10">
            <div class="flex items-center gap-3"><span class="font-serif font-extrabold text-xl">PurwoRasa</span><span class="text-xs text-rose-200/80 border-l border-white/20 pl-3">Pengelola • {{ auth()->user()->name }}</span></div>
            <div class="flex items-center gap-2 text-xs font-semibold"><form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button type="submit" class="px-3.5 py-1.5 rounded-full bg-burgundy hover:bg-burgundy-hover">Keluar</button></form></div>
        </div>
        <nav class="flex items-center gap-6 overflow-x-auto text-sm">
            <a href="{{ route('admin.products.index') }}" class="py-3 border-b-2 {{ request()->routeIs('admin.products.*') ? 'border-rose-300 font-bold' : 'border-transparent text-white/75 hover:text-white' }}">Produk</a>
            <a href="{{ route('admin.umkm.index') }}" class="py-3 border-b-2 {{ request()->routeIs('admin.umkm.*') ? 'border-rose-300 font-bold' : 'border-transparent text-white/75 hover:text-white' }}">Mitra UMKM</a>
            <a href="{{ route('admin.orders.index') }}" class="py-3 border-b-2 {{ request()->routeIs('admin.orders.*') ? 'border-rose-300 font-bold' : 'border-transparent text-white/75 hover:text-white' }}">Pesanan Masuk</a>
            <a href="{{ route('admin.customers.index') }}" class="py-3 border-b-2 {{ request()->routeIs('admin.customers.*') ? 'border-rose-300 font-bold' : 'border-transparent text-white/75 hover:text-white' }}">Pelanggan</a>
        </nav>
    </div>
</header>
<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if(session('success'))<div class="mb-5 p-3.5 rounded-xl bg-emerald-100 text-emerald-900 text-xs font-semibold">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="mb-5 p-3.5 rounded-xl bg-red-50 text-red-800 text-xs">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    @yield('content')
</main>
@stack('scripts')
</body>
</html>
