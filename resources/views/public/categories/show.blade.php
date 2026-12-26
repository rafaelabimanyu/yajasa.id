@extends('layouts.app')

@section('title', 'Jasa '.$category->name.' Terverifikasi | YaJasa')
@section('meta_description', 'Pesan jasa '.$category->name.' melalui YaJasa. '.$category->short_description)
@section('wa_message', 'Halo YaJasa, saya membutuhkan jasa '.$category->name.'. Mohon informasi ketersediaan mitra dan estimasinya.')

@push('head')
    <x-seo.json-ld :data="[
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Jasa '.$category->name,
        'serviceType' => $category->name,
        'description' => $category->short_description,
        'provider' => [
            '@type' => 'Organization',
            'name' => config('yajasa.brand.name'),
            'url' => url('/'),
        ],
        'areaServed' => $activeAreaNames ?: ['Jakarta Timur'],
    ]" />
@endpush

@section('content')
    <section class="border-b border-slate-200 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <x-layout.breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Kategori', 'url' => route('categories.index')],
                ['label' => $category->name],
            ]" />

            <div class="mt-4 grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <h1 class="text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">Jasa {{ $category->name }}</h1>
                    <p class="mt-3 max-w-2xl text-base leading-relaxed text-ink-secondary">
                        {{ $category->description ?? $category->short_description }}
                    </p>
                </div>
                <div class="rounded-2xl border border-border bg-white p-5 shadow-[var(--shadow-card)] lg:col-span-4">
                    @if ($category->estimate_note)
                        <p class="text-xs font-semibold uppercase tracking-wide text-ink-muted">Catatan Estimasi</p>
                        <p class="mt-1 text-sm text-ink-secondary">{{ $category->estimate_note }}</p>
                    @endif
                    <div class="mt-4">
                        <x-ui.button href="{{ route('orders.create', ['category' => $category->slug]) }}" variant="accent" class="w-full">
                            Pesan {{ $category->name }}
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 md:py-14 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-xl font-bold tracking-tight text-brand-navy">Mitra Terverifikasi untuk {{ $category->name }}</h2>
                    <p class="mt-1 text-sm text-ink-muted num-tabular">Menampilkan {{ $vendors->total() }} usaha mitra aktif</p>
                </div>

                <form action="{{ route('categories.show', $category->slug) }}" method="GET" class="flex items-center gap-2">
                    <label for="area-filter" class="sr-only">Filter area</label>
                    <select
                        id="area-filter"
                        name="area"
                        class="rounded-md border border-border-strong bg-white px-3 py-2 text-sm text-ink focus:border-brand-blue focus:outline-none"
                    >
                        <option value="">Semua area</option>
                        @foreach ($areas as $area)
                            <option value="{{ $area->slug }}" @selected($areaSlug === $area->slug)>{{ $area->name }} — {{ $area->city }}</option>
                        @endforeach
                    </select>
                    <x-ui.button type="submit" variant="navy" size="sm">Filter</x-ui.button>
                </form>
            </div>

            @if ($vendors->isNotEmpty())
                <div class="mt-6 overflow-x-auto rounded-2xl border border-border shadow-[var(--shadow-card)]">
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
                            @foreach ($vendors as $vendor)
                                <x-vendor.directory-row :vendor="$vendor" />
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <x-ui.pagination :paginator="$vendors" />
            @else
                <x-ui.empty-state
                    class="mt-6"
                    title="Belum ada mitra aktif di area ini"
                    description="Ajukan pesanan terlebih dahulu agar tim admin YaJasa membantu menjadwalkan mitra terdekat."
                >
                    @if ($areaSlug !== '')
                        <x-ui.button href="{{ route('categories.show', $category->slug) }}" variant="outline" size="sm">Reset Filter</x-ui.button>
                    @endif
                    <x-ui.button href="{{ route('orders.create', ['category' => $category->slug]) }}" variant="accent" size="sm">Ajukan Pesanan</x-ui.button>
                </x-ui.empty-state>
            @endif
        </div>
    </section>
@endsection
