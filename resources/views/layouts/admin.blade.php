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
<body class="min-h-screen bg-surface-subtle text-ink antialiased">
    <header class="border-b border-[#1E447A] bg-brand-navy text-white">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2">
                    <svg class="h-7 w-7 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <rect width="32" height="32" rx="7" fill="#FFFFFF" />
                        <path d="M9 10L16 18.5L23 10" stroke="#0A2E63" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M16 18.5V23.5" stroke="#0A2E63" stroke-width="2.75" stroke-linecap="round" />
                        <circle cx="23.5" cy="22.5" r="3" fill="#F57C00" />
                    </svg>
                    <span class="text-base font-extrabold tracking-tight text-white">YaJasa <span class="font-medium text-[#CBD5E1]">Admin</span></span>
                </a>

                <nav class="flex flex-wrap items-center gap-1" aria-label="Navigasi panel admin">
                    <a href="{{ route('admin.dashboard') }}" @class([
                        'rounded-md px-3 py-1.5 text-sm font-medium transition-colors',
                        'bg-white/15 text-white' => request()->routeIs('admin.dashboard'),
                        'text-[#CBD5E1] hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.dashboard'),
                    ])>Dashboard</a>
                    <a href="{{ route('admin.router.index') }}" @class([
                        'rounded-md px-3 py-1.5 text-sm font-medium transition-colors',
                        'bg-white/15 text-white' => request()->routeIs('admin.router.*'),
                        'text-[#CBD5E1] hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.router.*'),
                    ])>Router</a>
                    <a href="{{ route('admin.orders.index') }}" @class([
                        'rounded-md px-3 py-1.5 text-sm font-medium transition-colors',
                        'bg-white/15 text-white' => request()->routeIs('admin.orders.*'),
                        'text-[#CBD5E1] hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.orders.*'),
                    ])>Pesanan</a>
                    <a href="{{ route('admin.vendors.index') }}" @class([
                        'rounded-md px-3 py-1.5 text-sm font-medium transition-colors',
                        'bg-white/15 text-white' => request()->routeIs('admin.vendors.*'),
                        'text-[#CBD5E1] hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.vendors.*'),
                    ])>Kurasi Mitra</a>
                    <a href="{{ route('admin.logs.index') }}" @class([
                        'rounded-md px-3 py-1.5 text-sm font-medium transition-colors',
                        'bg-white/15 text-white' => request()->routeIs('admin.logs.*'),
                        'text-[#CBD5E1] hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.logs.*'),
                    ])>Audit Log</a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="hidden text-xs font-medium text-[#CBD5E1] hover:text-white sm:inline">Lihat Situs &nearr;</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-md border border-white/25 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-white/20">
                        Keluar
                    </button>
                </form>
            </div>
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
