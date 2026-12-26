{{-- Hero Tengah Simpel & Tenang + Quick Request Bar --}}
<section class="relative overflow-hidden border-b border-slate-200 bg-slate-50">
    <div class="hero-dot-grid pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 md:py-20 lg:px-8 lg:py-24">
        <div class="mx-auto max-w-3xl text-center">
            <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-brand-navy shadow-sm sm:text-sm">
                <span class="h-2 w-2 rounded-full bg-brand-accent" aria-hidden="true"></span>
                <span>Platform Penghubung Jasa Terpercaya</span>
            </div>

            <h1 class="text-3xl font-extrabold leading-[1.15] tracking-tight text-brand-navy sm:text-5xl lg:text-[54px]">
                Cari Jasa Apa Saja, Lebih Cepat &amp; <span class="text-brand-accent">Terkoordinasi</span>
            </h1>

            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                Menghubungkan pelanggan dengan mitra jasa terkurasi tanpa ribet rebutan penawaran. Cukup kirim kebutuhan Anda, admin kami jadwalkan 1 mitra sesuai lokasi dan giliran.
            </p>
        </div>

        {{-- Quick Request Bar -> GET /pesan?category=...&area=... --}}
        <div class="mx-auto mt-10 max-w-4xl rounded-2xl border border-slate-200 bg-white p-4 shadow-[var(--shadow-soft)] sm:p-5">
            <form action="{{ route('orders.create') }}" method="GET" class="grid grid-cols-1 items-end gap-3 sm:gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <label for="quick-category" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Kategori Jasa</label>
                    <select
                        id="quick-category"
                        name="category"
                        class="h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 text-sm font-semibold text-slate-800 outline-none transition focus:border-brand-blue focus:bg-white focus:ring-2 focus:ring-brand-blue/20"
                    >
                        <option value="">Pilih kategori...</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-5">
                    <label for="quick-area" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Area / Kecamatan</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657 13.414 20.9a1.998 1.998 0 0 1-2.827 0l-4.244-4.243a8 8 0 1 1 11.314 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <select
                            id="quick-area"
                            name="area"
                            class="h-12 w-full rounded-xl border border-slate-200 bg-slate-50 pl-11 pr-3.5 text-sm font-semibold text-slate-800 outline-none transition focus:border-brand-blue focus:bg-white focus:ring-2 focus:ring-brand-blue/20"
                        >
                            <option value="">Pilih wilayah layanan...</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area->slug }}">{{ $area->name }} — {{ $area->city }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="md:col-span-3">
                    <x-ui.button type="submit" variant="accent" class="h-12 w-full rounded-xl shadow-sm">
                        <span>Minta Bantuan</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0-5 5m5-5H6" />
                        </svg>
                    </x-ui.button>
                </div>
            </form>
        </div>

        {{-- Baris 3 Centang Ringkas --}}
        <div class="mt-8 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm font-semibold text-slate-600">
            <span class="inline-flex items-center gap-2">
                <svg class="h-5 w-5 text-brand-accent" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.707-9.293a1 1 0 0 0-1.414-1.414L9 10.586 7.707 9.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4Z" clip-rule="evenodd" /></svg>
                Mitra Terkurasi
            </span>
            <span class="inline-flex items-center gap-2">
                <svg class="h-5 w-5 text-brand-accent" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.707-9.293a1 1 0 0 0-1.414-1.414L9 10.586 7.707 9.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4Z" clip-rule="evenodd" /></svg>
                1 Mitra Terfokus
            </span>
            <span class="inline-flex items-center gap-2">
                <svg class="h-5 w-5 text-brand-accent" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.707-9.293a1 1 0 0 0-1.414-1.414L9 10.586 7.707 9.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4Z" clip-rule="evenodd" /></svg>
                Koordinasi Admin
            </span>
        </div>

        {{-- Tautan Halus Sisi Mitra --}}
        <p class="mt-5 text-center text-sm text-slate-600">
            Punya keahlian atau usaha jasa?
            <a href="{{ route('partner.register') }}" class="font-bold text-brand-blue hover:text-brand-navy">Daftar Jadi Mitra &rarr;</a>
        </p>
    </div>
</section>
