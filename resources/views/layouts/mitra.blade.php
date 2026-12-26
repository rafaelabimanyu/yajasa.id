<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <title>@yield('title', 'Portal Mitra') | YaJasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-ink antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur-sm">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a href="{{ route('mitra.dashboard') }}" class="inline-flex shrink-0 items-center gap-2.5" aria-label="Dashboard Mitra YaJasa">
                    @if (file_exists(public_path('images/logo-yajasa.png')))
                        <img src="{{ asset('images/logo-yajasa.png') }}" alt="Logo YaJasa" width="128" height="32" class="h-7 w-auto sm:h-8">
                    @else
                        <span class="text-lg font-extrabold tracking-tight"><span class="text-brand-navy">yajasa</span><span class="text-brand-accent">.id</span></span>
                    @endif
                    <span class="hidden rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-600 sm:inline-flex">Mitra</span>
                </a>

                <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi portal mitra">
                    <a href="{{ route('mitra.dashboard') }}" @class([
                        'rounded-xl px-3.5 py-2 text-sm font-semibold transition-colors',
                        'bg-blue-50 text-brand-blue' => request()->routeIs('mitra.dashboard', 'mitra.assignments.*'),
                        'text-slate-600 hover:bg-slate-100 hover:text-brand-navy' => ! request()->routeIs('mitra.dashboard', 'mitra.assignments.*'),
                    ])>Dashboard</a>
                    <a href="{{ route('mitra.profile') }}" @class([
                        'rounded-xl px-3.5 py-2 text-sm font-semibold transition-colors',
                        'bg-blue-50 text-brand-blue' => request()->routeIs('mitra.profile'),
                        'text-slate-600 hover:bg-slate-100 hover:text-brand-navy' => ! request()->routeIs('mitra.profile'),
                    ])>Profil Usaha</a>
                </nav>
            </div>

            <div class="flex items-center gap-2.5">
                @if (auth()->user()?->vendor)
                    <x-vendor.verification-badge :status="auth()->user()->vendor->verification_status" class="hidden sm:inline-flex" />
                @endif
                <form action="{{ route('mitra.logout') }}" method="POST" class="hidden md:block">
                    @csrf
                    <button type="submit" class="inline-flex min-h-10 items-center rounded-xl border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-semibold text-brand-navy transition-colors hover:bg-slate-50">
                        Keluar
                    </button>
                </form>

                <button
                    type="button"
                    data-nav-toggle
                    aria-expanded="false"
                    aria-controls="mitra-nav-drawer"
                    aria-label="Buka menu portal mitra"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl text-brand-navy transition-colors hover:bg-slate-100 md:hidden"
                >
                    <svg data-icon-open class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg data-icon-close class="hidden h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mitra-nav-drawer" data-nav-drawer class="hidden border-t border-slate-200 bg-white md:hidden">
            <nav class="mx-auto max-w-6xl space-y-1 px-4 py-3 sm:px-6" aria-label="Navigasi seluler mitra">
                <a href="{{ route('mitra.dashboard') }}" @class([
                    'flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold',
                    'bg-blue-50 text-brand-blue' => request()->routeIs('mitra.dashboard', 'mitra.assignments.*'),
                    'text-slate-700 hover:bg-slate-50' => ! request()->routeIs('mitra.dashboard', 'mitra.assignments.*'),
                ])>Dashboard</a>
                <a href="{{ route('mitra.profile') }}" @class([
                    'flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold',
                    'bg-blue-50 text-brand-blue' => request()->routeIs('mitra.profile'),
                    'text-slate-700 hover:bg-slate-50' => ! request()->routeIs('mitra.profile'),
                ])>Profil Usaha</a>
                <form action="{{ route('mitra.logout') }}" method="POST" class="border-t border-slate-100 pt-2">
                    @csrf
                    <button type="submit" class="flex min-h-11 w-full items-center justify-center rounded-xl border border-slate-300 bg-white text-sm font-semibold text-brand-navy">
                        Keluar
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <x-ui.alert type="success" class="mb-6">{{ session('success') }}</x-ui.alert>
        @endif
        @if (session('warning'))
            <x-ui.alert type="warning" class="mb-6">{{ session('warning') }}</x-ui.alert>
        @endif
        @if (session('error'))
            <x-ui.alert type="danger" class="mb-6">{{ session('error') }}</x-ui.alert>
        @endif

        @yield('content')
    </main>
</body>
</html>
