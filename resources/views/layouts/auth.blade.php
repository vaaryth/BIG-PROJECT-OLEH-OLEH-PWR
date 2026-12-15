<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akun PurwoRasa')</title>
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
</head>
<body class="min-h-screen bg-cream text-ink font-sans flex items-center justify-center p-4 sm:p-6">
    <main class="w-full max-w-md bg-white rounded-3xl border border-line p-7 sm:p-9 shadow-sm">
        <a href="{{ route('storefront') }}" class="inline-flex items-center gap-3 mb-7">
            <span class="grid w-11 h-11 place-items-center rounded-xl bg-burgundy text-white font-serif text-xl font-extrabold">P</span>
            <span><strong class="block font-serif text-xl font-extrabold">PurwoRasa</strong><small class="text-muted text-xs">Oleh-Oleh Khas Purworejo</small></span>
        </a>
        @if (session('status'))
            <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
