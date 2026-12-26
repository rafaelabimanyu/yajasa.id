{{-- Kontak & Lokasi Cilangkap (5/7 persis prototipe) --}}
<section class="border-t border-slate-200 bg-slate-50 py-16 md:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-12">
            <div class="flex flex-col justify-center lg:col-span-5">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-accent-text">Hubungi Kami</span>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-brand-navy sm:text-4xl">Siap Membantu Kebutuhan Jasa Anda</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Kirimkan pertanyaan, permintaan jadwal khusus, atau konsultasi pendaftaran mitra melalui kontak resmi yajasa.id berikut.
                </p>

                <div class="mt-8 space-y-5">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-brand-navy shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657 13.414 20.9a1.998 1.998 0 0 1-2.827 0l-4.244-4.243a8 8 0 1 1 11.314 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-brand-navy">Alamat Operasional</h3>
                            <p class="mt-0.5 text-sm text-slate-600">{{ config('yajasa.brand.address') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-[#15803D] shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 0 1 2-2h3.28a1 1 0 0 1 .948.684l1.498 4.493a1 1 0 0 1-.502 1.21l-2.257 1.13a11.042 11.042 0 0 0 5.516 5.516l1.13-2.257a1 1 0 0 1 1.21-.502l4.493 1.498a1 1 0 0 1 .684.949V19a2 2 0 0 1-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-brand-navy">HP / WhatsApp</h3>
                            <a href="{{ 'https://wa.me/'.config('yajasa.brand.whatsapp_number') }}" target="_blank" rel="noopener noreferrer" class="mt-0.5 inline-block text-sm font-semibold text-brand-blue hover:text-brand-accent-text num-tabular">
                                {{ config('yajasa.brand.phone_display') }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-brand-accent-text shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" /></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-brand-navy">Jam Layanan Admin</h3>
                            <p class="mt-0.5 text-sm text-slate-600">{{ config('yajasa.brand.service_hours') }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <a
                        href="{{ 'https://wa.me/'.config('yajasa.brand.whatsapp_number').'?text='.rawurlencode('Halo Admin yajasa.id, saya ingin tanya layanan jasa.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-11 items-center gap-2.5 rounded-xl bg-[#15803D] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#166534]"
                    >
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2a9.92 9.92 0 0 0-8.49 15.08L2 22l5.06-1.5A9.93 9.93 0 1 0 12.04 2Zm0 18.14a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3 .89.88-2.92-.2-.3A8.22 8.22 0 1 1 12.04 20.14Zm4.51-6.15c-.25-.12-1.46-.72-1.69-.8-.22-.08-.39-.12-.55.12-.17.25-.64.8-.78.97-.15.16-.29.18-.53.06a6.72 6.72 0 0 1-1.98-1.22 7.45 7.45 0 0 1-1.37-1.7c-.15-.25-.02-.38.11-.5.11-.11.24-.29.37-.43.12-.15.16-.25.24-.41.09-.17.04-.31-.02-.43-.06-.13-.55-1.34-.76-1.83-.2-.48-.4-.42-.55-.42h-.47c-.16 0-.43.06-.65.3-.23.25-.86.84-.86 2.05s.88 2.38 1 2.54c.12.17 1.73 2.64 4.19 3.7.59.25 1.04.4 1.4.51.59.19 1.12.16 1.54.1.47-.07 1.46-.6 1.66-1.17.21-.58.21-1.07.15-1.17-.07-.11-.23-.17-.47-.29Z" /></svg>
                        <span>Chat WhatsApp Sekarang</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="flex h-full min-h-[280px] flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-[var(--shadow-card)] sm:p-8">
                    <div>
                        <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-brand-accent-soft px-3 py-1 text-xs font-bold text-brand-accent-text">
                            Titik Koordinasi
                        </div>
                        <h3 class="text-xl font-bold text-brand-navy">Cilangkap, Cipayung &mdash; Jakarta Timur</h3>
                        <p class="mt-2 text-sm text-slate-600">
                            {{ config('yajasa.brand.address') }}. Akses koordinasi cepat untuk wilayah Jakarta Timur, Depok, dan Bekasi.
                        </p>
                    </div>

                    <div class="mt-6 flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-slate-100 p-5 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Nomor Resmi</p>
                            <p class="text-lg font-extrabold text-brand-navy num-tabular">{{ config('yajasa.brand.phone_display') }}</p>
                        </div>
                        <button
                            type="button"
                            data-copy-phone="{{ config('yajasa.brand.phone_display') }}"
                            class="min-h-11 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-brand-navy transition-colors hover:bg-slate-50"
                        >
                            Salin Nomor
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
