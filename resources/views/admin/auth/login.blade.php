<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <title>Masuk Panel Admin | YaJasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 py-12 text-ink antialiased">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-7 shadow-[var(--shadow-soft)] sm:p-8">
        <div class="mb-6">
            @if (file_exists(public_path('images/logo-yajasa.png')))
                <img src="{{ asset('images/logo-yajasa.png') }}" alt="Logo YaJasa" width="136" height="34" class="h-8 w-auto">
            @else
                <span class="text-xl font-extrabold tracking-tight"><span class="text-brand-navy">yajasa</span><span class="text-brand-accent">.id</span></span>
            @endif
            <p class="mt-4 inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-brand-navy">Panel Admin</p>
            <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-brand-navy">Masuk Panel Operasional</h1>
            <p class="mt-1 text-sm text-slate-600">Akses terbatas untuk administrator YaJasa.</p>
        </div>

        @if (session('success'))
            <x-ui.alert type="success" class="mb-4">{{ session('success') }}</x-ui.alert>
        @endif

        <form action="{{ route('admin.login.attempt') }}" method="POST" class="space-y-4">
            @csrf
            <x-ui.input name="email" type="email" label="Email Admin" required autocomplete="email" autofocus />
            <x-ui.input name="password" type="password" label="Kata Sandi" required autocomplete="current-password" />
            <x-ui.button type="submit" variant="navy" class="w-full">Masuk Panel Admin</x-ui.button>
        </form>

        <div class="mt-6 border-t border-slate-100 pt-4 text-center text-xs text-slate-500">
            <a href="{{ route('home') }}" class="font-semibold text-slate-600 hover:text-brand-navy">&larr; Kembali ke Beranda yajasa.id</a>
        </div>
    </div>
</body>
</html>
