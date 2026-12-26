<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <title>@yield('title', 'Panel Mitra') | YaJasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-subtle text-ink antialiased">
    <header class="border-b border-border bg-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a href="{{ route('mitra.dashboard') }}" class="inline-flex items-center gap-2">
                    <svg class="h-7 w-7 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <rect width="32" height="32" rx="7" fill="#0A2E63" />
                        <path d="M9 10L16 18.5L23 10" stroke="#FFFFFF" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M16 18.5V23.5" stroke="#FFFFFF" stroke-width="2.75" stroke-linecap="round" />
                        <circle cx="23.5" cy="22.5" r="3" fill="#F57C00" />
                    </svg>
                    <span class="text-base font-extrabold tracking-tight text-brand-navy">YaJasa <span class="font-medium text-ink-muted">Mitra</span></span>
                </a>

                <nav class="hidden items-center gap-1 sm:flex" aria-label="Navigasi panel mitra">
                    <a href="{{ route('mitra.dashboard') }}" @class([
                        'rounded-md px-3 py-1.5 text-sm font-medium transition-colors',
                        'bg-brand-blue-soft text-brand-blue' => request()->routeIs('mitra.dashboard'),
                        'text-ink-secondary hover:bg-surface-subtle hover:text-brand-navy' => ! request()->routeIs('mitra.dashboard'),
                    ])>Dashboard</a>
                    <a href="{{ route('mitra.profile') }}" @class([
                        'rounded-md px-3 py-1.5 text-sm font-medium transition-colors',
                        'bg-brand-blue-soft text-brand-blue' => request()->routeIs('mitra.profile'),
                        'text-ink-secondary hover:bg-surface-subtle hover:text-brand-navy' => ! request()->routeIs('mitra.profile'),
                    ])>Profil Usaha</a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                @if (auth()->user()?->vendor)
                    <x-vendor.verification-badge :status="auth()->user()->vendor->verification_status" class="hidden sm:inline-flex" />
                @endif
                <form action="{{ route('mitra.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-md border border-border-strong bg-white px-3 py-1.5 text-xs font-semibold text-brand-navy transition-colors hover:bg-surface-subtle">
                        Keluar
                    </button>
                </form>
            </div>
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
