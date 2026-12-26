@extends('layouts.app')

@section('title', $vendor->business_name.' — Mitra Terverifikasi | YaJasa')
@section('meta_description', 'Profil mitra terverifikasi '.$vendor->business_name.' ('.$vendor->owner_name.') di YaJasa. Ukuran tim '.$vendor->team_size.' personel.')

@section('content')
    <section class="border-b border-slate-200 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <x-layout.breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Direktori Mitra', 'url' => route('vendors.index')],
                ['label' => $vendor->business_name],
            ]" />

            <div class="mt-5 grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <x-vendor.verification-badge :status="$vendor->verification_status" />
                        @if ($vendor->is_demo)
                            <span class="rounded border border-border-strong bg-white px-2 py-0.5 text-[11px] font-semibold tracking-wide text-ink-muted">DATA SEED</span>
                        @endif
                    </div>

                    <h1 class="mt-3 text-3xl font-bold tracking-tight text-brand-navy">{{ $vendor->business_name }}</h1>
                    <p class="mt-1 text-sm text-ink-secondary">Pemilik / Penanggung Jawab: <strong class="text-ink">{{ $vendor->owner_name }}</strong></p>

                    <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-border pt-5 sm:grid-cols-3">
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Ukuran Tim</dt>
                            <dd class="mt-1 text-lg font-bold text-brand-navy num-tabular">{{ $vendor->team_size }} orang</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Pekerjaan Selesai</dt>
                            <dd class="mt-1 text-lg font-bold text-brand-navy num-tabular">{{ $vendor->completed_orders_count }}</dd>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <dt class="text-xs font-medium text-ink-muted">Rating Pelanggan</dt>
                            <dd class="mt-1">
                                <x-vendor.rating-stars :average="$vendor->rating_avg" :count="$vendor->rating_count" />
                            </dd>
                        </div>
                    </dl>
                </div>

                <aside class="rounded-2xl border border-border bg-white p-6 shadow-[var(--shadow-card)] lg:col-span-4">
                    <h2 class="text-base font-semibold text-brand-navy">Pesan Melalui YaJasa</h2>
                    <p class="mt-1.5 text-sm leading-relaxed text-ink-secondary">
                        Komunikasi dan penjadwalan dikoordinasikan melalui YaJasa untuk jaminan pencatatan tiket dan privasi kedua belah pihak.
                    </p>
                    @if ($vendor->service_hours)
                        <p class="mt-4 border-t border-border pt-3 text-xs text-ink-muted">
                            Jam layanan: <span class="font-medium text-ink">{{ $vendor->service_hours }}</span>
                        </p>
                    @endif
                    <div class="mt-5">
                        <x-ui.button href="{{ route('orders.create', ['vendor_ref' => $vendor->slug]) }}" variant="accent" class="w-full">
                            Ajukan Pesanan
                        </x-ui.button>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 py-10 sm:px-6 md:py-14 lg:grid-cols-12 lg:px-8">
            <div class="space-y-8 lg:col-span-7">
                <div>
                    <h2 class="text-lg font-bold text-brand-navy">Tentang Usaha</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-secondary sm:text-base">
                        {{ $vendor->bio ?: 'Mitra terverifikasi jaringan YaJasa.' }}
                    </p>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-brand-navy">Kategori Layanan</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($vendor->categories as $category)
                            <a href="{{ route('categories.show', $category->slug) }}" class="rounded-md border border-border bg-surface-subtle px-3 py-1.5 text-sm font-medium text-brand-navy hover:border-brand-blue hover:text-brand-blue">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-brand-navy">Wilayah Jangkauan</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($vendor->serviceAreas as $area)
                            <span class="rounded-md border border-border bg-white px-3 py-1.5 text-sm text-ink-secondary">
                                {{ $area->name }}, {{ $area->city }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <h2 class="text-lg font-bold text-brand-navy">Ulasan Pelanggan Terverifikasi</h2>

                @if ($vendor->publishedReviews->isNotEmpty())
                    <ul class="mt-4 divide-y divide-border rounded-lg border border-border">
                        @foreach ($vendor->publishedReviews as $review)
                            <li class="p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm font-semibold text-ink">{{ $review->reviewer_name }}</span>
                                    <span class="text-xs font-semibold text-brand-navy num-tabular">{{ $review->rating }}/5</span>
                                </div>
                                @if ($review->comment)
                                    <p class="mt-1.5 text-sm leading-relaxed text-ink-secondary">{{ $review->comment }}</p>
                                @endif
                                <p class="mt-2 text-xs text-ink-muted num-tabular">{{ $review->created_at->translatedFormat('d M Y') }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-ui.empty-state
                        class="mt-4"
                        title="Belum ada ulasan terbit"
                        description="Ulasan akan muncul otomatis setelah pesanan berstatus selesai dan dinilai pelanggan."
                    />
                @endif
            </div>
        </div>
    </section>
@endsection
