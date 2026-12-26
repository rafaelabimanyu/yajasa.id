@extends('layouts.app')

@section('title', 'Masuk Portal Mitra | YaJasa')
@section('meta_robots', 'noindex, nofollow')

@section('content')
    <section class="bg-slate-50 py-14 sm:py-20">
        <div class="mx-auto max-w-md px-4 sm:px-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-[var(--shadow-soft)] sm:p-8">
                <div class="mb-5">
                    @if (file_exists(public_path('images/logo-yajasa.png')))
                        <img src="{{ asset('images/logo-yajasa.png') }}" alt="Logo YaJasa" width="136" height="34" class="h-8 w-auto">
                    @endif
                    <p class="mt-4 inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-brand-blue">Portal Mitra</p>
                    <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-brand-navy">Masuk Panel Mitra</h1>
                    <p class="mt-1 text-sm text-slate-600">Kelola profil usaha, ketersediaan, dan penugasan Anda di YaJasa.</p>
                </div>

                @if (session('success'))
                    <x-ui.alert type="success" class="mb-4">{{ session('success') }}</x-ui.alert>
                @endif

                <form action="{{ route('mitra.login.attempt') }}" method="POST" class="space-y-4">
                    @csrf
                    <x-ui.input name="email" type="email" label="Alamat Email" required autocomplete="email" autofocus />
                    <x-ui.input name="password" type="password" label="Kata Sandi" required autocomplete="current-password" />

                    <label class="flex min-h-10 items-center gap-2 text-xs font-medium text-slate-600">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-brand-blue">
                        <span>Ingat sesi saya di perangkat ini</span>
                    </label>

                    <x-ui.button type="submit" variant="accent" class="w-full">Masuk ke Portal Mitra</x-ui.button>
                </form>

                <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs text-slate-500">
                    <a href="{{ route('home') }}" class="font-semibold text-slate-600 hover:text-brand-navy">&larr; Beranda</a>
                    <a href="{{ route('partner.register') }}" class="font-bold text-brand-blue hover:text-brand-navy">Daftar jadi mitra</a>
                </div>
            </div>
        </div>
    </section>
@endsection
