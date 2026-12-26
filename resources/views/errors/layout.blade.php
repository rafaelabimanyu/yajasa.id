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
<body class="flex min-h-screen flex-col bg-surface-subtle text-ink antialiased">
    <header class="border-b border-border bg-white">
        <div class="mx-auto flex h-[68px] max-w-4xl items-center justify-between px-4 sm:px-6">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                <svg class="h-8 w-8 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <rect width="32" height="32" rx="7" fill="#0A2E63" />
                    <path d="M9 10L16 18.5L23 10" stroke="#FFFFFF" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M16 18.5V23.5" stroke="#FFFFFF" stroke-width="2.75" stroke-linecap="round" />
                    <circle cx="23.5" cy="22.5" r="3" fill="#F57C00" />
                </svg>
                <span class="text-xl font-extrabold tracking-tight text-brand-navy">Ya<span class="text-brand-blue">Jasa</span></span>
            </a>
            <a href="{{ url('/') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-blue-dark">Beranda &rarr;</a>
        </div>
    </header>

    <main class="mx-auto flex w-full max-w-4xl flex-1 items-center px-4 py-16 sm:px-6">
        <div class="w-full rounded-lg border border-border bg-white p-8 sm:p-10">
            <p class="inline-flex rounded border border-[#FED7AA] bg-brand-accent-soft px-2.5 py-1 text-xs font-bold tracking-wider text-brand-accent-text num-tabular">
                ERROR @yield('code')
            </p>
            <h1 class="mt-4 text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">@yield('title')</h1>
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-secondary sm:text-base">@yield('message')</p>

            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center rounded-md bg-brand-accent px-5 py-2.5 text-sm font-semibold text-brand-navy transition-colors hover:bg-brand-accent-dark">
                    Kembali ke Beranda
                </a>
                <a href="{{ url('/lacak') }}" class="inline-flex items-center justify-center rounded-md border border-border-strong bg-white px-5 py-2.5 text-sm font-semibold text-brand-navy transition-colors hover:bg-surface-subtle">
                    Lacak Tiket
                </a>
            </div>
        </div>
    </main>

    <footer class="border-t border-border bg-white">
        <div class="mx-auto flex max-w-4xl flex-col justify-between gap-2 px-4 py-6 text-xs text-ink-muted sm:flex-row sm:items-center sm:px-6">
            <span>{{ config('yajasa.brand.name') }} ({{ config('yajasa.brand.domain') }}) &middot; {{ config('yajasa.brand.address') }}</span>
            <a href="https://wa.me/{{ config('yajasa.brand.whatsapp_number') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-brand-blue hover:text-brand-blue-dark num-tabular">
                WhatsApp: {{ config('yajasa.brand.phone_display') }}
            </a>
        </div>
    </footer>
</body>
</html>
