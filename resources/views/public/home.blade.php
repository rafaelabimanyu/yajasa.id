@extends('layouts.app')

@section('title', 'YaJasa (yajasa.id) — Pesan & Direktori Jasa Lokal Terverifikasi')
@section('meta_description', 'Temukan dan pesan mitra jasa lokal terverifikasi melalui YaJasa. Proses rotasi satu mitra, pelacakan tiket transparan, dan layanan cepat di Jakarta Timur dan sekitarnya.')

@push('head')
    <x-seo.json-ld :data="[
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => config('yajasa.brand.name'),
        'url' => url('/'),
        'logo' => asset('images/logo-yajasa.png'),
        'telephone' => '+62-812-9205-9125',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jalan Waru No. 69, Cilangkap, Cipayung',
            'addressLocality' => 'Jakarta Timur',
            'addressRegion' => 'DKI Jakarta',
            'addressCountry' => 'ID',
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => '+62-812-9205-9125',
            'contactType' => 'customer service',
            'areaServed' => 'ID',
            'availableLanguage' => 'Indonesian',
        ],
    ]" />
@endpush

@section('content')
    {{-- 1. Split Hero Fungsional + Quick-Request Form --}}
    <section class="border-b border-border bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-10 px-4 py-12 sm:px-6 md:py-16 lg:grid-cols-12 lg:gap-12 lg:px-8 lg:py-20">
            <div class="lg:col-span-7">
                <h1 class="max-w-2xl text-3xl font-bold leading-[1.15] tracking-tight text-brand-navy sm:text-4xl lg:text-[44px]">
                    Pesan Jasa Lokal Terverifikasi, Cepat dan Terpantau
                </h1>

                <p class="mt-4 max-w-xl text-base leading-relaxed text-ink-secondary sm:text-lg">
                    Pilih kategori dan area layanan Anda. YaJasa menugaskan satu mitra sesuai giliran agar komunikasi rapi, kontak pelanggan tetap terjaga sebelum deal, dan setiap pesanan tercatat dalam tiket.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <x-ui.button href="{{ route('orders.create') }}" variant="accent" size="lg">
                        Pesan Jasa Sekarang
                    </x-ui.button>
                    <x-ui.button href="{{ route('tracking.index') }}" variant="outline" size="lg">
                        Lacak Status Tiket
                    </x-ui.button>
                </div>

                <p class="mt-6 text-xs text-ink-muted">
                    Layanan pelanggan resmi: <span class="font-semibold text-ink num-tabular">{{ config('yajasa.brand.phone_display') }}</span> &middot; {{ config('yajasa.brand.service_hours') }}
                </p>
            </div>

            {{-- Quick-Request Form menuju /pesan --}}
            <aside class="rounded-lg border border-border bg-surface-subtle p-6 lg:col-span-5" aria-label="Formulir permintaan cepat">
                <h2 class="text-base font-semibold text-brand-navy">Mulai Permintaan Cepat</h2>
                <p class="mt-1 text-xs text-ink-muted">Pilih kategori dan lokasi untuk mengisi formulir pemesanan lebih cepat.</p>

                <form action="{{ route('orders.create') }}" method="GET" class="mt-5 space-y-4">
                    <x-ui.select name="category" label="Kategori Layanan">
                        <option value="">Pilih kategori jasa...</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}">{{ $category->name }}</option>
                        @endforeach
                    </x-ui.select>

                    <x-ui.select name="area" label="Area Layanan">
                        <option value="">Pilih wilayah / kecamatan...</option>
                        @foreach ($areas as $area)
                            <option value="{{ $area->slug }}">{{ $area->name }} — {{ $area->city }}</option>
                        @endforeach
                    </x-ui.select>

                    <x-ui.button type="submit" variant="navy" class="w-full">
                        Lanjut ke Formulir Pesanan &rarr;
                    </x-ui.button>
                </form>

                <div class="mt-4 border-t border-border pt-4 text-xs text-ink-muted">
                    Pemilik usaha jasa? <a href="{{ route('partner.register') }}" class="font-semibold text-brand-blue hover:text-brand-blue-dark">Daftar sebagai mitra &rarr;</a>
                </div>
            </aside>
        </div>
    </section>

    {{-- 2. Strip Ringkasan Operasional (Data Aktual DB) --}}
    <section class="border-b border-border bg-surface-subtle" aria-label="Ringkasan ketersediaan jaringan">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <dl class="grid grid-cols-2 gap-6 lg:grid-cols-4">
                <div>
                    <dt class="text-xs font-medium text-ink-muted">Kategori Jasa Aktif</dt>
                    <dd class="mt-1 text-2xl font-bold text-brand-navy num-tabular">{{ $stats['categories_count'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-ink-muted">Area Layanan</dt>
                    <dd class="mt-1 text-2xl font-bold text-brand-navy num-tabular">{{ $stats['areas_count'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-ink-muted">
                        Usaha Mitra Terverifikasi
                        @if ($stats['has_demo_data'])
                            <span class="ml-1 rounded border border-border-strong bg-white px-1 py-0.5 text-[10px] font-semibold text-ink-muted">DATA SEED</span>
                        @endif
                    </dt>
                    <dd class="mt-1 text-2xl font-bold text-brand-navy num-tabular">{{ $stats['vendors_count'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-ink-muted">Total Personel / Tim</dt>
                    <dd class="mt-1 text-2xl font-bold text-brand-navy num-tabular">{{ $stats['team_total'] }} orang</dd>
                </div>
            </dl>
        </div>
    </section>

    {{-- 3. Indeks Kategori Jasa (Daftar Ringkas Terstruktur) --}}
    <section class="border-b border-border bg-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">Kategori Layanan</h2>
                    <p class="mt-1.5 text-sm text-ink-secondary sm:text-base">Pilih jenis pekerjaan untuk melihat cakupan layanan dan mitra aktif.</p>
                </div>
                <a href="{{ route('categories.index') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-blue-dark">
                    Lihat semua kategori &rarr;
                </a>
            </div>

            @if ($categories->isNotEmpty())
                <div class="mt-8 divide-y divide-border overflow-hidden rounded-lg border border-border">
                    @foreach ($categories as $category)
                        <a href="{{ route('categories.show', $category->slug) }}" class="group flex flex-col justify-between gap-3 bg-white px-5 py-4 transition-colors hover:bg-surface-subtle sm:flex-row sm:items-center">
                            <div class="min-w-0">
                                <h3 class="text-base font-semibold text-brand-navy group-hover:text-brand-blue">
                                    {{ $category->name }}
                                </h3>
                                <p class="mt-0.5 text-sm text-ink-secondary">{{ $category->short_description }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-4 text-xs sm:text-sm">
                                <span class="text-ink-muted num-tabular">{{ $category->verified_vendors_count }} mitra aktif</span>
                                <span class="font-semibold text-brand-blue group-hover:translate-x-0.5 transition-transform" aria-hidden="true">&rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <x-ui.empty-state
                    class="mt-8"
                    title="Kategori layanan belum tersedia"
                    description="Tim YaJasa sedang menyiapkan daftar kategori layanan."
                />
            @endif
        </div>
    </section>

    {{-- 4. Alur Kerja 4 Langkah (Horizontal Timeline) --}}
    <section class="border-b border-border bg-surface-subtle">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">Cara Kerja YaJasa</h2>
                    <p class="mt-1.5 text-sm text-ink-secondary sm:text-base">Alur terstruktur dari tiket masuk hingga pekerjaan selesai.</p>
                </div>
                <a href="{{ route('pages.how-it-works') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-blue-dark">
                    Pelajari detail alur &rarr;
                </a>
            </div>

            @php
                $steps = [
                    ['no' => '01', 'title' => 'Buat Tiket Pesanan', 'desc' => 'Isi kategori, area, jadwal pilihan, dan uraian pekerjaan untuk mendapatkan kode tiket unik.'],
                    ['no' => '02', 'title' => 'Rotasi Satu Mitra', 'desc' => 'Admin menugaskan satu mitra terverifikasi berdasarkan urutan giliran yang adil.'],
                    ['no' => '03', 'title' => 'Terima & Buka Kontak', 'desc' => 'Nomor telepon dan alamat detail hanya terbuka setelah mitra resmi menerima penugasan.'],
                    ['no' => '04', 'title' => 'Selesai & Ulasan', 'desc' => 'Pantau status di halaman lacak dan beri ulasan setelah pekerjaan dinyatakan selesai.'],
                ];
            @endphp
            <ol class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $step)
                    <li class="border-t-2 border-brand-navy bg-white p-5">
                        <span class="text-xs font-bold tracking-wider text-brand-accent-text num-tabular">{{ $step['no'] }}</span>
                        <h3 class="mt-2 text-base font-semibold text-brand-navy">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-secondary">{{ $step['desc'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- 5. Cuplikan Direktori Mitra (Tabel Ringkas Tanpa Kontak Pribadi) --}}
    <section class="border-b border-border bg-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">Mitra Terverifikasi</h2>
                    <p class="mt-1.5 text-sm text-ink-secondary sm:text-base">
                        Seluruh komunikasi awal dikoordinasikan melalui YaJasa untuk menjaga privasi dan pencatatan pesanan.
                    </p>
                </div>
                <a href="{{ route('vendors.index') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-blue-dark">
                    Lihat direktori lengkap &rarr;
                </a>
            </div>

            @if ($featuredVendors->isNotEmpty())
                <div class="mt-8 overflow-x-auto rounded-lg border border-border">
                    <table class="min-w-full divide-y divide-border text-left text-sm">
                        <thead class="bg-surface-subtle text-xs font-semibold uppercase tracking-wider text-ink-muted">
                            <tr>
                                <th scope="col" class="px-4 py-3">Bisnis &amp; Pemilik</th>
                                <th scope="col" class="px-4 py-3">Kategori</th>
                                <th scope="col" class="px-4 py-3">Wilayah</th>
                                <th scope="col" class="px-4 py-3">Tim</th>
                                <th scope="col" class="px-4 py-3">Rating</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @foreach ($featuredVendors as $vendor)
                                <x-vendor.directory-row :vendor="$vendor" />
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-ui.empty-state
                    class="mt-8"
                    title="Belum ada mitra terverifikasi"
                    description="Daftarkan usaha jasa Anda atau hubungi admin YaJasa untuk pemesanan manual."
                >
                    <x-ui.button href="{{ route('partner.register') }}" variant="navy" size="sm">Gabung Mitra</x-ui.button>
                </x-ui.empty-state>
            @endif
        </div>
    </section>

    {{-- 6. Blok Editorial Kemitraan (Split 2 Kolom) --}}
    <section class="bg-surface-subtle">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-12 sm:px-6 md:py-16 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-7">
                <h2 class="text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">Punya Usaha Jasa Lokal? Bergabung ke Jaringan YaJasa</h2>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-ink-secondary sm:text-base">
                    Kami tidak menyebarkan satu pesanan ke banyak penyedia sekaligus. Setiap pesanan ditawarkan secara bergilir ke satu mitra terverifikasi agar persaingan sehat, jadwal lebih pasti, dan kualitas kerja tetap terjaga.
                </p>
            </div>
            <div class="flex flex-col justify-center gap-3 rounded-lg border border-border bg-white p-6 lg:col-span-5">
                <p class="text-sm font-semibold text-brand-navy">Keunggulan Mitra Terdaftar</p>
                <ul class="space-y-2 text-sm text-ink-secondary">
                    <li class="flex items-start gap-2"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-accent"></span><span>Penugasan satu mitra bergilir tanpa perang harga</span></li>
                    <li class="flex items-start gap-2"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-accent"></span><span>Profil bisnis &amp; ukuran tim tampil di direktori publik</span></li>
                    <li class="flex items-start gap-2"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-accent"></span><span>Riwayat ulasan pelanggan terverifikasi</span></li>
                </ul>
                <div class="mt-2 flex flex-wrap gap-3">
                    <x-ui.button href="{{ route('partner.register') }}" variant="accent" size="sm">Daftar Mitra</x-ui.button>
                    <x-ui.button href="{{ route('pages.contact') }}" variant="outline" size="sm">Hubungi Kami</x-ui.button>
                </div>
            </div>
        </div>
    </section>
@endsection
