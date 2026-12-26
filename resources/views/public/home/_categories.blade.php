{{-- Kategori Jasa Populer (grid-cols-2 md:grid-cols-4 simpel & bersih) --}}
<section class="bg-white py-16 md:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-12 flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-accent-text">Lintas Bidang</span>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-brand-navy sm:text-4xl">Kategori Jasa Populer</h2>
                <p class="mt-3 text-sm text-slate-600 sm:text-base">Pilih kategori yang Anda butuhkan untuk melihat mitra aktif atau langsung mengisi formulir permintaan jasa.</p>
            </div>
            <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-1.5 self-start text-sm font-bold text-brand-blue hover:text-brand-navy md:self-auto">
                <span>Lihat semua kategori</span>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-4">
            @foreach ($categories as $category)
                @php
                    $iconPath = match ($category->icon) {
                        'snowflake' => 'M12 3v18m0-18-3 3m3-3 3 3m-3 15-3-3m3 3 3-3M3 12h18M3 12l3-3m-3 3 3 3m15-3-3-3m3 3-3 3',
                        'bolt' => 'M13 10V3L4 14h7v7l9-11h-7z',
                        'droplet' => 'M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z',
                        'hammer' => 'M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z',
                        'sparkles' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z',
                        'gauge' => 'M12 14a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm0 0 3.5-3.5M4.5 18a9 9 0 1 1 15 0',
                        'key' => 'M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z',
                        default => 'M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03',
                    };
                @endphp
                <a href="{{ route('categories.show', $category->slug) }}" class="group rounded-2xl border border-slate-200 bg-white p-5 text-left transition-all hover:border-brand-blue hover:shadow-[var(--shadow-soft)] sm:p-6">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-brand-blue transition-colors group-hover:bg-brand-navy group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="{{ $iconPath }}" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-brand-navy transition-colors group-hover:text-brand-accent-text sm:text-lg">{{ $category->name }}</h3>
                    <p class="mt-1.5 line-clamp-2 text-xs text-slate-500 sm:text-sm">{{ $category->short_description }}</p>
                </a>
            @endforeach

            <a href="{{ route('orders.create') }}" class="group rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-5 text-left transition-all hover:border-brand-accent hover:bg-brand-accent-soft/60 sm:p-6">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl border border-slate-200 bg-white text-brand-accent-text transition-colors group-hover:border-brand-accent-btn group-hover:bg-brand-accent-btn group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-brand-navy transition-colors group-hover:text-brand-accent-text sm:text-lg">Lainnya</h3>
                <p class="mt-1.5 text-xs text-slate-500 sm:text-sm">Kebutuhan khusus? Ceritakan pada admin kami.</p>
            </a>
        </div>
    </div>
</section>
