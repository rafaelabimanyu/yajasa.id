<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <title>@yield('title', 'Panel Admin') | YaJasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-ink antialiased">
    <header class="sticky top-0 z-40 border-b border-white/10 bg-brand-navy text-white">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex shrink-0 items-center gap-2.5" aria-label="Dashboard Admin YaJasa">
                    @if (file_exists(public_path('images/logo-yajasa-light.png')))
                        <img src="{{ asset('images/logo-yajasa-light.png') }}" alt="Logo YaJasa" width="128" height="32" class="h-7 w-auto sm:h-8">
                    @else
                        <span class="text-lg font-extrabold tracking-tight"><span class="text-white">yajasa</span><span class="text-[#FDBA74]">.id</span></span>
                    @endif
                    <span class="hidden rounded-full bg-white/15 px-2.5 py-0.5 text-[11px] font-bold text-[#FDBA74] sm:inline-flex">Admin</span>
                </a>

                <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi panel admin">
                    <a href="{{ route('admin.dashboard') }}" @class([
                        'rounded-xl px-3 py-2 text-sm font-semibold transition-colors',
                        'bg-white/15 text-white' => request()->routeIs('admin.dashboard'),
                        'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.dashboard'),
                    ])>Dashboard</a>
                    <a href="{{ route('admin.router.index') }}" @class([
                        'rounded-xl px-3 py-2 text-sm font-semibold transition-colors',
                        'bg-white/15 text-white' => request()->routeIs('admin.router.*'),
                        'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.router.*'),
                    ])>Router</a>
                    <a href="{{ route('admin.orders.index') }}" @class([
                        'rounded-xl px-3 py-2 text-sm font-semibold transition-colors',
                        'bg-white/15 text-white' => request()->routeIs('admin.orders.*'),
                        'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.orders.*'),
                    ])>Pesanan</a>
                    <a href="{{ route('admin.vendors.index') }}" @class([
                        'rounded-xl px-3 py-2 text-sm font-semibold transition-colors',
                        'bg-white/15 text-white' => request()->routeIs('admin.vendors.*'),
                        'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.vendors.*'),
                    ])>Mitra</a>
                    <a href="{{ route('admin.logs.index') }}" @class([
                        'rounded-xl px-3 py-2 text-sm font-semibold transition-colors',
                        'bg-white/15 text-white' => request()->routeIs('admin.logs.*'),
                        'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.logs.*'),
                    ])>Audit Log</a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="hidden text-xs font-semibold text-slate-200 hover:text-white sm:inline">Lihat Situs &nearr;</a>
                <form action="{{ route('admin.logout') }}" method="POST" class="hidden md:block">
                    @csrf
                    <button type="submit" class="inline-flex min-h-10 items-center rounded-xl border border-white/25 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-white/20">
                        Keluar
                    </button>
                </form>

                <button
                    type="button"
                    data-nav-toggle
                    aria-expanded="false"
                    aria-controls="admin-nav-drawer"
                    aria-label="Buka menu panel admin"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl text-white transition-colors hover:bg-white/10 md:hidden"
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

        <div id="admin-nav-drawer" data-nav-drawer class="hidden border-t border-white/10 bg-brand-navy md:hidden">
            <nav class="mx-auto max-w-7xl space-y-1 px-4 py-3 sm:px-6" aria-label="Navigasi seluler admin">
                <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold text-white hover:bg-white/10">Dashboard</a>
                <a href="{{ route('admin.router.index') }}" class="flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold text-white hover:bg-white/10">Router</a>
                <a href="{{ route('admin.orders.index') }}" class="flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold text-white hover:bg-white/10">Pesanan</a>
                <a href="{{ route('admin.vendors.index') }}" class="flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold text-white hover:bg-white/10">Mitra</a>
                <a href="{{ route('admin.logs.index') }}" class="flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold text-white hover:bg-white/10">Audit Log</a>
                <form action="{{ route('admin.logout') }}" method="POST" class="border-t border-white/10 pt-2">
                    @csrf
                    <button type="submit" class="flex min-h-11 w-full items-center justify-center rounded-xl border border-white/25 bg-white/10 text-sm font-semibold text-white">
                        Keluar
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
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
