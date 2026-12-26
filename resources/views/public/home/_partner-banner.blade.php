{{-- Banner Rekrutmen Mitra (clean navy, tanpa glow berlebihan) --}}
<section class="bg-white py-16 md:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-brand-navy px-6 py-12 text-white shadow-[var(--shadow-soft)] sm:px-12 sm:py-16">
            <div class="flex flex-col justify-between gap-8 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <span class="mb-4 inline-block rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#FDBA74]">
                        Peluang Kemitraan
                    </span>
                    <h2 class="text-2xl font-extrabold leading-tight tracking-tight sm:text-4xl">
                        Punya Keahlian Jasa? Gabung Jadi Mitra <span class="text-[#FDBA74]">yajasa.id</span>
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-200 sm:text-base">
                        Dapatkan alur pesanan yang lebih teratur melalui rotasi adil 1:1—bebas perang harga, kendali jadwal sendiri, dan profil usaha terverifikasi untuk teknisi mandiri maupun tim vendor lokal.
                    </p>
                </div>

                <div class="flex shrink-0 flex-col gap-3 sm:flex-row">
                    <x-ui.button href="{{ route('partner.register') }}" variant="accent" size="lg" class="rounded-xl px-7 shadow-sm">
                        Daftar Jadi Mitra
                    </x-ui.button>
                    <a href="{{ route('mitra.login') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-white/25 bg-white/10 px-6 py-3 text-sm font-bold text-white transition-colors hover:bg-white/20 sm:text-base">
                        Masuk Panel Mitra
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
