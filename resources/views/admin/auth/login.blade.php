<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Panel Admin | YaJasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-surface-subtle px-4 py-12 text-ink antialiased">
    <div class="w-full max-w-md rounded-lg border border-border bg-white p-7 sm:p-8">
        <div class="mb-6 flex items-center gap-2.5">
            <svg class="h-8 w-8 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                <rect width="32" height="32" rx="7" fill="#0A2E63" />
                <path d="M9 10L16 18.5L23 10" stroke="#FFFFFF" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M16 18.5V23.5" stroke="#FFFFFF" stroke-width="2.75" stroke-linecap="round" />
                <circle cx="23.5" cy="22.5" r="3" fill="#F57C00" />
            </svg>
            <span class="text-lg font-extrabold tracking-tight text-brand-navy">YaJasa <span class="font-medium text-ink-muted">Admin</span></span>
        </div>

        <h1 class="text-xl font-bold text-brand-navy">Masuk Panel Operasional</h1>
        <p class="mt-1 text-sm text-ink-secondary">Akses terbatas untuk administrator YaJasa.</p>

        @if (session('success'))
            <x-ui.alert type="success" class="mt-4">{{ session('success') }}</x-ui.alert>
        @endif

        <form action="{{ route('admin.login.attempt') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <x-ui.input name="email" type="email" label="Email Admin" required autocomplete="email" autofocus />
            <x-ui.input name="password" type="password" label="Kata Sandi" required autocomplete="current-password" />
            <x-ui.button type="submit" variant="navy" class="w-full">Masuk Panel Admin</x-ui.button>
        </form>
    </div>
</body>
</html>
