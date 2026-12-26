@extends('layouts.app')

@section('title', 'Tentang YaJasa | yajasa.id')
@section('meta_description', 'YaJasa adalah platform direktori dan penghubung jasa lokal mandiri yang berlokasi di Cilangkap, Cipayung, Jakarta Timur.')

@section('content')
    <section class="border-b border-slate-200 bg-slate-50">
        <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
            <x-layout.breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Tentang Kami'],
            ]" />
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">Tentang YaJasa</h1>
            <p class="mt-2 text-base text-ink-secondary">Platform direktori dan penghubung jasa lokal mandiri di yajasa.id.</p>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-4xl space-y-8 px-4 py-12 sm:px-6 lg:px-8">
            <div class="space-y-4 text-base leading-relaxed text-ink-secondary">
                <p>
                    <strong class="text-brand-navy">YaJasa (yajasa.id)</strong> membantu pelanggan rumah tangga maupun usaha menemukan mitra jasa lokal yang telah melalui verifikasi admin, sekaligus memberi ruang yang adil bagi pemilik usaha jasa untuk menerima pekerjaan secara bergilir.
                </p>
                <p>
                    Seluruh operasional kami dijalankan secara mandiri dengan tiga prinsip utama: <strong>kejelasan alur</strong> (setiap permintaan memiliki kode tiket), <strong>perlindungan privasi</strong> (kontak pelanggan disamarkan sebelum penugasan diterima), dan <strong>keadilan giliran</strong> (satu pesanan ditawarkan ke satu mitra pada satu waktu).
                </p>
            </div>

            <div class="rounded-2xl border border-border bg-surface-subtle p-6 shadow-[var(--shadow-card)]">
                <h2 class="text-lg font-bold text-brand-navy">Identitas &amp; Alamat Resmi</h2>
                <dl class="mt-4 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="font-medium text-ink-muted">Nama Brand</dt>
                        <dd class="mt-0.5 font-semibold text-ink">{{ config('yajasa.brand.name') }} ({{ config('yajasa.brand.domain') }})</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-ink-muted">Telepon / WhatsApp</dt>
                        <dd class="mt-0.5 font-semibold text-ink num-tabular">{{ config('yajasa.brand.phone_display') }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-ink-muted">Alamat Operasional</dt>
                        <dd class="mt-0.5 text-ink">{{ config('yajasa.brand.address') }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-ink-muted">Email Operasional</dt>
                        <dd class="mt-0.5 text-ink">{{ config('yajasa.brand.email') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="flex flex-wrap gap-3">
                <x-ui.button href="{{ route('orders.create') }}" variant="accent" class="rounded-xl">Pesan Jasa</x-ui.button>
                <x-ui.button href="{{ route('partner.register') }}" variant="navy" class="rounded-xl">Daftar Jadi Mitra</x-ui.button>
                <x-ui.button href="{{ route('pages.contact') }}" variant="outline" class="rounded-xl">Hubungi Kami</x-ui.button>
            </div>
        </div>
    </section>
@endsection
