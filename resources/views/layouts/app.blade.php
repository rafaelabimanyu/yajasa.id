<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0A2E63">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

    <title>@yield('title', config('yajasa.brand.name').' ('.config('yajasa.brand.domain').') — Direktori & Pemesanan Jasa Lokal')</title>
    <meta name="description" content="@yield('meta_description', 'Temukan dan pesan mitra jasa lokal terverifikasi melalui YaJasa. Proses rotasi satu mitra, pelacakan tiket transparan, dan layanan cepat.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">

    <meta property="og:site_name" content="{{ config('yajasa.brand.name') }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', config('yajasa.brand.name').' — Direktori & Pemesanan Jasa Lokal')">
    <meta property="og:description" content="@yield('meta_description', 'Temukan dan pesan mitra jasa lokal terverifikasi melalui YaJasa.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/og-yajasa.png'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-yajasa.png'))">

    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col overflow-x-hidden bg-surface text-ink antialiased selection:bg-brand-accent/20 selection:text-brand-navy">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-brand-navy focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Lewati ke konten utama
    </a>

    <x-navbar />

    <main id="main-content" class="flex-1 pb-6 sm:pb-0">
        @yield('content')
    </main>

    <x-footer />

    @unless (request()->is('admin/*', 'mitra/dashboard', 'mitra/penugasan*', 'mitra/profil'))
        <x-wa-floating :message="trim($__env->yieldContent('wa_message'))" />
    @endunless

    @stack('scripts')
</body>
</html>
