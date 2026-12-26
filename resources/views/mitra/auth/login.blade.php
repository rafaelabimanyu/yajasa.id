@extends('layouts.app')

@section('title', 'Masuk Panel Mitra | YaJasa')
@section('meta_robots', 'noindex, nofollow')

@section('content')
    <section class="bg-surface-subtle py-12 sm:py-16">
        <div class="mx-auto max-w-md px-4 sm:px-6">
            <div class="rounded-lg border border-border bg-white p-7 sm:p-8">
                <h1 class="text-2xl font-bold tracking-tight text-brand-navy">Masuk Panel Mitra</h1>
                <p class="mt-1.5 text-sm text-ink-secondary">Kelola profil usaha dan pantau status verifikasi kemitraan Anda di YaJasa.</p>

                @if (session('success'))
                    <x-ui.alert type="success" class="mt-4">{{ session('success') }}</x-ui.alert>
                @endif

                <form action="{{ route('mitra.login.attempt') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <x-ui.input name="email" type="email" label="Alamat Email" required autocomplete="email" autofocus />
                    <x-ui.input name="password" type="password" label="Kata Sandi" required autocomplete="current-password" />

                    <label class="flex items-center gap-2 text-xs text-ink-secondary">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-border-strong text-brand-blue">
                        <span>Ingat sesi saya di perangkat ini</span>
                    </label>

                    <x-ui.button type="submit" variant="accent" class="w-full">Masuk ke Panel Mitra</x-ui.button>
                </form>

                <p class="mt-6 border-t border-border pt-4 text-center text-xs text-ink-muted">
                    Belum terdaftar sebagai mitra?
                    <a href="{{ route('partner.register') }}" class="font-semibold text-brand-blue hover:text-brand-blue-dark">Daftar di sini</a>
                </p>
            </div>
        </div>
    </section>
@endsection
