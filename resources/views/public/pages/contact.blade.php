@extends('layouts.app')

@section('title', 'Kontak Resmi YaJasa | yajasa.id')
@section('meta_description', 'Hubungi YaJasa melalui WhatsApp 0812-9205-9125 atau kunjungi Jalan Waru No. 69, Cilangkap, Cipayung, Jakarta Timur.')

@push('head')
    <x-seo.json-ld :data="[
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => config('yajasa.brand.name'),
        'url' => url('/'),
        'telephone' => '+62-812-9205-9125',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jalan Waru No. 69, Cilangkap, Cipayung',
            'addressLocality' => 'Jakarta Timur',
            'addressRegion' => 'DKI Jakarta',
            'addressCountry' => 'ID',
        ],
    ]" />
@endpush

@section('content')
    <section class="border-b border-slate-200 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <x-layout.breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Kontak'],
            ]" />
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">Kontak Resmi YaJasa</h1>
            <p class="mt-2 max-w-2xl text-sm text-ink-secondary sm:text-base">
                Sampaikan pertanyaan layanan, kendala tiket, atau informasi kemitraan melalui kanal resmi kami.
            </p>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 py-12 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="space-y-6 lg:col-span-5">
                <div class="rounded-2xl border border-border bg-white p-6 shadow-[var(--shadow-card)]">
                    <h2 class="text-base font-bold text-brand-navy">Informasi Kantor &amp; Layanan</h2>
                    <dl class="mt-4 space-y-4 text-sm">
                        <div>
                            <dt class="font-medium text-ink-muted">Alamat Resmi</dt>
                            <dd class="mt-0.5 text-ink">{{ config('yajasa.brand.address') }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-ink-muted">Telepon / WhatsApp</dt>
                            <dd class="mt-1 flex flex-wrap items-center gap-2">
                                <a
                                    href="{{ 'https://wa.me/'.config('yajasa.brand.whatsapp_number').'?text='.rawurlencode('Halo YaJasa, saya ingin bertanya tentang layanan jasa di yajasa.id.') }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="font-semibold text-brand-blue hover:text-brand-blue-dark num-tabular"
                                >
                                    {{ config('yajasa.brand.phone_display') }}
                                </a>
                                <button
                                    type="button"
                                    data-copy-phone="{{ config('yajasa.brand.phone_display') }}"
                                    class="rounded-lg border border-border-strong bg-surface-subtle px-2.5 py-1 text-xs font-semibold text-brand-navy transition-colors hover:bg-white"
                                >
                                    Salin Nomor
                                </button>
                            </dd>
                        </div>
                        <div>
                            <dt class="font-medium text-ink-muted">Email Operasional</dt>
                            <dd class="mt-0.5">
                                <a href="mailto:{{ config('yajasa.brand.email') }}" class="text-ink hover:text-brand-blue">{{ config('yajasa.brand.email') }}</a>
                            </dd>
                        </div>
                        <div>
                            <dt class="font-medium text-ink-muted">Jam Operasional</dt>
                            <dd class="mt-0.5 text-ink">{{ config('yajasa.brand.service_hours') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="rounded-2xl border border-border bg-white p-6 shadow-[var(--shadow-card)] lg:col-span-7">
                <h2 class="text-lg font-bold text-brand-navy">Kirim Pesan</h2>

                @if (session('success'))
                    <x-ui.alert type="success" class="mt-4" title="Pesan Terkirim">
                        {{ session('success') }}
                    </x-ui.alert>
                @endif

                <form action="{{ route('pages.contact.store') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div class="hidden" aria-hidden="true">
                        <label for="contact-website">Jangan diisi</label>
                        <input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-ui.input name="name" label="Nama Lengkap" required autocomplete="name" />
                        <x-ui.input name="phone" label="Nomor WhatsApp" required placeholder="0812xxxxxxxx" inputmode="tel" />
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-ui.input name="email" type="email" label="Email (Opsional)" autocomplete="email" />
                        <x-ui.input name="subject" label="Subjek" required placeholder="Mis. Tanya jadwal layanan" />
                    </div>

                    <x-ui.textarea name="message" label="Pesan" rows="5" required placeholder="Tuliskan pertanyaan atau kebutuhan Anda..." />

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <x-ui.button type="submit" variant="accent">Kirim Pesan</x-ui.button>
                        <x-ui.button
                            href="{{ 'https://wa.me/'.config('yajasa.brand.whatsapp_number').'?text='.rawurlencode('Halo YaJasa, saya ingin menghubungi tim yajasa.id.') }}"
                            variant="outline"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Chat WhatsApp
                        </x-ui.button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
