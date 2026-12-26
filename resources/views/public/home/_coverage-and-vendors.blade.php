{{-- Area Layanan Chips, 4 Kotak Metrik Aktual DB & Tautan Ringkas Direktori Mitra --}}
<section class="border-t border-slate-200 bg-slate-50 py-16 md:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto mb-10 max-w-2xl text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-accent-text">Jangkauan Layanan</span>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl">Area Layanan Jabodetabek</h2>
            <p class="mt-2 text-sm text-slate-600 sm:text-base">Melayani permintaan rumah tangga, ruko, dan operasional kantor di wilayah berikut:</p>
        </div>

        {{-- Chips Area Layanan (dinamis dari DB -> /pesan?area=...) --}}
        <div class="mx-auto mb-12 flex max-w-4xl flex-wrap justify-center gap-2.5 sm:gap-3">
            @foreach ($areas as $area)
                <a
                    href="{{ route('orders.create', ['area' => $area->slug]) }}"
                    class="inline-flex min-h-11 items-center rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-brand-navy shadow-sm transition-colors hover:border-brand-blue hover:text-brand-blue"
                >
                    {{ $area->name }}
                </a>
            @endforeach
        </div>

        {{-- 4 Kotak Putih Metrik Aktual DB/Config --}}
        <div class="mx-auto grid max-w-5xl grid-cols-2 gap-4 sm:gap-6 md:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-[var(--shadow-card)]">
                <div class="text-2xl font-extrabold text-brand-navy num-tabular sm:text-3xl">{{ $stats['categories_count'] }}</div>
                <div class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">Kategori Layanan</div>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-[var(--shadow-card)]">
                <div class="text-2xl font-extrabold text-brand-accent-text num-tabular sm:text-3xl">
                    {{ $stats['vendors_count'] }}
                    @if ($stats['has_demo_data'])
                        <span class="ml-1 inline-block rounded border border-slate-300 bg-slate-50 px-1 py-0.5 align-middle text-[9px] font-semibold text-slate-500">DATA SEED</span>
                    @endif
                </div>
                <div class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">Mitra Terverifikasi</div>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-[var(--shadow-card)]">
                <div class="text-2xl font-extrabold text-brand-navy num-tabular sm:text-3xl">{{ $stats['areas_count'] }}</div>
                <div class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">Area Layanan</div>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-[var(--shadow-card)]">
                <div class="text-2xl font-extrabold text-brand-navy num-tabular sm:text-3xl">1:1</div>
                <div class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">Sistem Penugasan</div>
            </div>
        </div>

        {{-- Cuplikan Ringkas Maks 3 Mitra + Tautan ke Direktori Publik --}}
        @if ($featuredVendors->isNotEmpty())
            <div class="mx-auto mt-12 max-w-5xl">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    @foreach ($featuredVendors->take(3) as $vendor)
                        <a href="{{ route('vendors.show', $vendor->slug) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)] transition-all hover:border-brand-blue">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-brand-navy">{{ $vendor->business_name }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $vendor->owner_name }}</p>
                                </div>
                                @if ($vendor->is_demo)
                                    <span class="shrink-0 rounded border border-slate-200 bg-slate-50 px-1.5 py-0.5 text-[10px] font-semibold text-slate-500">DATA SEED</span>
                                @endif
                            </div>
                            <p class="mt-3 text-xs text-slate-600 num-tabular">
                                Tim {{ $vendor->team_size }} orang &middot; {{ $vendor->categories->pluck('name')->take(2)->implode(', ') }}
                            </p>
                        </a>
                    @endforeach
                </div>

                <p class="mt-6 text-center text-sm">
                    <a href="{{ route('vendors.index') }}" class="font-bold text-brand-blue hover:text-brand-navy">
                        Lihat Daftar Mitra Terverifikasi &rarr;
                    </a>
                </p>
            </div>
        @endif
    </div>
</section>
