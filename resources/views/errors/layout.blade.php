<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <title>@yield('code') — @yield('title') | YaJasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-ink antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 max-w-4xl items-center justify-between px-4 sm:px-6 md:h-20">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5" aria-label="Beranda YaJasa">
                @if (file_exists(public_path('images/logo-yajasa.png')))
                    <img src="{{ asset('images/logo-yajasa.png') }}" alt="Logo YaJasa" width="140" height="34" class="h-8 w-auto sm:h-9">
                @else
                    <span class="text-xl font-extrabold tracking-tight"><span class="text-brand-navy">yajasa</span><span class="text-brand-accent">.id</span></span>
                @endif
            </a>
            <a href="{{ url('/') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-navy">Beranda &rarr;</a>
        </div>
    </header>

    <main class="mx-auto flex w-full max-w-4xl flex-1 items-center px-4 py-16 sm:px-6">
        <div class="w-full rounded-2xl border border-slate-200 bg-white p-8 shadow-[var(--shadow-soft)] sm:p-10">
            <p class="inline-flex rounded-full border border-orange-200 bg-brand-accent-soft px-3 py-1 text-xs font-bold tracking-wider text-brand-accent-text num-tabular">
                ERROR @yield('code')
            </p>
            <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl">@yield('title')</h1>
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">@yield('message')</p>

            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-brand-accent-btn px-5 py-2.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-brand-accent-btn-hover">
                    Kembali ke Beranda
                </a>
                <a href="{{ url('/lacak') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-brand-navy transition-colors hover:bg-slate-50">
                    Cek Pesanan
                </a>
            </div>
        </div>
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-4xl flex-col justify-between gap-2 px-4 py-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:px-6">
            <span>{{ config('yajasa.brand.name') }} ({{ config('yajasa.brand.domain') }}) &middot; {{ config('yajasa.brand.address') }}</span>
            <a href="https://wa.me/{{ config('yajasa.brand.whatsapp_number') }}" target="_blank" rel="noopener noreferrer" class="font-bold text-brand-blue hover:text-brand-accent-text num-tabular">
                WA: {{ config('yajasa.brand.phone_display') }}
            </a>
        </div>
    </footer>
</body>
</html>
