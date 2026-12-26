@extends('layouts.app')

@section('title', 'Kategori Layanan Jasa | YaJasa')
@section('meta_description', 'Jelajahi seluruh kategori jasa aktif di YaJasa beserta jumlah mitra terverifikasi yang siap menangani kebutuhan rumah dan usaha Anda.')

@section('content')
    <section class="border-b border-slate-200 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <x-layout.breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Kategori Layanan'],
            ]" />

            <div class="mt-4 flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-brand-navy">Kategori Layanan Jasa</h1>
                    <p class="mt-2 max-w-2xl text-sm text-ink-secondary sm:text-base">
                        Pilih kategori pekerjaan yang sesuai untuk melihat mitra terverifikasi dan estimasi mekanisme layanan.
                    </p>
                </div>

                <form action="{{ route('categories.index') }}" method="GET" class="flex w-full gap-2 md:max-w-sm">
                    <label for="category-search" class="sr-only">Cari kategori layanan</label>
                    <input
                        id="category-search"
                        type="search"
                        name="q"
                        value="{{ $keyword }}"
                        placeholder="Cari kategori jasa..."
                        class="block w-full rounded-md border border-border-strong bg-white px-3.5 py-2 text-sm text-ink placeholder:text-ink-muted/70 focus:border-brand-blue focus:outline-none focus:ring-2 focus:ring-brand-blue/20"
                    >
                    <x-ui.button type="submit" variant="navy" size="sm">Cari</x-ui.button>
                </form>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 md:py-14 lg:px-8">
            @if ($categories->isNotEmpty())
                <div class="overflow-hidden rounded-2xl border border-border shadow-[var(--shadow-card)]">
                    <table class="min-w-full divide-y divide-border text-left text-sm">
                        <thead class="bg-surface-subtle text-xs font-semibold uppercase tracking-wider text-ink-muted">
                            <tr>
                                <th scope="col" class="px-5 py-3">Kategori</th>
                                <th scope="col" class="hidden px-5 py-3 md:table-cell">Cakupan Ringkas</th>
                                <th scope="col" class="px-5 py-3">Mitra Aktif</th>
                                <th scope="col" class="px-5 py-3 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border bg-white">
                            @foreach ($categories as $category)
                                <tr class="transition-colors hover:bg-surface-subtle">
                                    <td class="px-5 py-4 align-top">
                                        <a href="{{ route('categories.show', $category->slug) }}" class="font-semibold text-brand-navy hover:text-brand-blue">
                                            {{ $category->name }}
                                        </a>
                                        <p class="mt-1 text-xs text-ink-secondary md:hidden">{{ $category->short_description }}</p>
                                    </td>
                                    <td class="hidden px-5 py-4 align-top text-ink-secondary md:table-cell">
                                        {{ $category->short_description }}
                                    </td>
                                    <td class="px-5 py-4 align-top font-medium text-ink num-tabular whitespace-nowrap">
                                        {{ $category->verified_vendors_count }} mitra
                                    </td>
                                    <td class="px-5 py-4 text-right align-top whitespace-nowrap">
                                        <a href="{{ route('categories.show', $category->slug) }}" class="font-semibold text-brand-blue hover:text-brand-blue-dark">
                                            Lihat &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-ui.empty-state
                    title="Kategori tidak ditemukan"
                    description="Tidak ada kategori yang cocok dengan kata kunci pencarian Anda."
                >
                    <x-ui.button href="{{ route('categories.index') }}" variant="outline" size="sm">Tampilkan Semua</x-ui.button>
                    <x-ui.button href="{{ route('orders.create') }}" variant="accent" size="sm">Ajukan Pesanan</x-ui.button>
                </x-ui.empty-state>
            @endif

            <div class="mt-10 flex flex-col items-start justify-between gap-4 rounded-lg border border-border bg-surface-subtle p-6 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-base font-semibold text-brand-navy">Kategori layanan belum tercantum?</h2>
                    <p class="mt-1 text-sm text-ink-secondary">Sampaikan kebutuhan spesifik Anda melalui formulir pesanan atau WhatsApp resmi YaJasa.</p>
                </div>
                <div class="flex shrink-0 flex-wrap gap-3">
                    <x-ui.button href="{{ route('orders.create') }}" variant="accent" size="sm">Ajukan Pesanan</x-ui.button>
                    <x-ui.button href="{{ route('pages.contact') }}" variant="outline" size="sm">Kontak Kami</x-ui.button>
                </div>
            </div>
        </div>
    </section>
@endsection
