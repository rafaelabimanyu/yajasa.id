{{-- Mengapa yajasa.id? (5/7 dengan grid 2x2 simpel menyeimbangkan pelanggan & mitra) --}}
<section class="bg-white py-16 md:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-accent-text">Mengapa yajasa.id?</span>
                <h2 class="mt-2 text-2xl font-extrabold leading-tight tracking-tight text-brand-navy sm:text-4xl">
                    Lebih Teratur, Nyaman, dan Bebas Rebutan Penawaran
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Berbeda dari direktori bebas yang membuat nomor Anda tersebar ke banyak pihak, yajasa.id mengelola setiap pesanan secara terpusat agar komunikasi rapi bagi pelanggan maupun mitra.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-ui.button href="{{ route('orders.create') }}" variant="accent" class="rounded-xl px-6 shadow-sm">
                        Pesan Jasa Sekarang
                    </x-ui.button>
                    <x-ui.button href="{{ route('partner.register') }}" variant="outline" class="rounded-xl bg-slate-100 border-slate-200 px-6 hover:bg-slate-200">
                        Gabung Jadi Mitra
                    </x-ui.button>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:col-span-7">
                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-6">
                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-brand-navy text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0 1 12 2.944a11.955 11.955 0 0 1-8.618 3.04A12.02 12.02 0 0 0 3 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    </div>
                    <h3 class="text-lg font-bold text-brand-navy">Rotasi 1 Mitra Terfokus</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Pelanggan bebas spam pesan, dan mitra tidak perlu berebut lead yang sama.</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-6">
                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-brand-accent-btn text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z" /></svg>
                    </div>
                    <h3 class="text-lg font-bold text-brand-navy">Penjadwalan Terpusat &amp; Adil</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Admin membantu jadwal kunjungan; mitra mendapat giliran adil tanpa perang harga.</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-6">
                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-brand-blue text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9l2 2 4-4" /></svg>
                    </div>
                    <h3 class="text-lg font-bold text-brand-navy">Transparansi Status Pesanan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Setiap tiket dapat dipantau dari awal hingga selesai dan ditutup dengan ulasan terverifikasi.</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-6">
                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-[#15803D] text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                    </div>
                    <h3 class="text-lg font-bold text-brand-navy">Dukungan Responsif WhatsApp</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Butuh bantuan cepat atau ubah jadwal? Tim kami mudah dijangkau di <span class="font-semibold text-brand-navy num-tabular">{{ config('yajasa.brand.phone_display') }}</span>.</p>
                </div>
            </div>
        </div>
    </div>
</section>
