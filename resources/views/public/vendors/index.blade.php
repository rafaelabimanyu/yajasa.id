@extends('layouts.app')

@section('title', 'Direktori Mitra Aktif | YaJasa')
@section('meta_description', 'Daftar '.$totals['vendors'].' usaha mitra terverifikasi dengan total '.$totals['team_members'].' personel/tim di jaringan YaJasa. Filter berdasarkan kategori dan wilayah.')

@section('content')
    <section class="border-b border-slate-200 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <x-layout.breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Direktori Mitra'],
            ]" />

            <div class="mt-4 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-brand-navy">Direktori Mitra Terverifikasi</h1>
                    <p class="mt-2 text-sm text-ink-secondary sm:text-base">
                        Menampilkan <strong class="text-brand-navy num-tabular">{{ $totals['vendors'] }}</strong> usaha mitra terverifikasi &middot;
                        <strong class="text-brand-navy num-tabular">{{ $totals['team_members'] }}</strong> total personel/tim aktif.
                        @if ($totals['has_demo'])
                            <span class="ml-1 inline-flex rounded border border-border-strong bg-white px-1.5 py-0.5 text-[10px] font-semibold tracking-wide text-ink-muted">DATA SEED</span>
                        @endif
                    </p>
                </div>

                <x-ui.button href="{{ route('orders.create') }}" variant="accent" size="sm">
                    Pesan Melalui YaJasa
                </x-ui.button>
            </div>

            {{-- Filter Bar Horizontal --}}
            <form action="{{ route('vendors.index') }}" method="GET" class="mt-6 grid grid-cols-1 gap-3 rounded-2xl border border-border bg-white p-4 shadow-[var(--shadow-card)] sm:grid-cols-2 lg:grid-cols-4">
                <x-ui.select name="category" label="Kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </x-ui.select>

                <x-ui.select name="area" label="Wilayah Layanan">
                    <option value="">Semua wilayah</option>
                    @foreach ($areas as $area)
                        <option value="{{ $area->slug }}" @selected($areaSlug === $area->slug)>{{ $area->name }} — {{ $area->city }}</option>
                    @endforeach
                </x-ui.select>

                <x-ui.select name="sort" label="Urutkan">
                    <option value="rating" @selected($sort === 'rating')>Rating tertinggi</option>
                    <option value="pengalaman" @selected($sort === 'pengalaman')>Paling berpengalaman</option>
                    <option value="terbaru" @selected($sort === 'terbaru')>Baru diverifikasi</option>
                </x-ui.select>

                <div class="flex items-end gap-2">
                    <x-ui.button type="submit" variant="navy" class="flex-1">Terapkan Filter</x-ui.button>
                    @if ($categorySlug !== '' || $areaSlug !== '' || $sort !== 'rating')
                        <x-ui.button href="{{ route('vendors.index') }}" variant="outline" size="md">Reset</x-ui.button>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 md:py-14 lg:px-8">
            <x-ui.alert type="info" class="mb-6">
                Untuk menjaga privasi dan ketertiban pemesanan, nomor kontak pribadi mitra tidak ditampilkan di direktori publik. Seluruh pemesanan diproses melalui formulir <strong>Pesan Jasa</strong> atau WhatsApp resmi <span class="font-semibold num-tabular">{{ config('yajasa.brand.phone_display') }}</span>.
            </x-ui.alert>

            @if ($vendors->isNotEmpty())
                <div class="overflow-x-auto rounded-2xl border border-border shadow-[var(--shadow-card)]">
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
                    title="Belum ada mitra sesuai filter"
                    description="Coba ubah kategori atau wilayah layanan, atau ajukan pesanan agar admin membantu mencarikan mitra."
                >
                    <x-ui.button href="{{ route('vendors.index') }}" variant="outline" size="sm">Reset Filter</x-ui.button>
                    <x-ui.button href="{{ route('orders.create') }}" variant="accent" size="sm">Ajukan Pesanan</x-ui.button>
                </x-ui.empty-state>
            @endif
        </div>
    </section>
@endsection
