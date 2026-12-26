@php
    $brandName = config('yajasa.brand.name', 'YaJasa');
    $brandDomain = config('yajasa.brand.domain', 'yajasa.id');
    $address = config('yajasa.brand.address', 'Jalan Waru No. 69, Cilangkap, Cipayung, Jakarta Timur');
    $phoneDisplay = config('yajasa.brand.phone_display', '0812-9205-9125');
    $whatsappNumber = config('yajasa.brand.whatsapp_number', '6281292059125');
    $email = config('yajasa.brand.email', 'halo@yajasa.id');
    $serviceHours = config('yajasa.brand.service_hours', 'Senin–Minggu, 08.00–20.00 WIB');
    $waLink = 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode('Halo YaJasa, saya ingin bertanya tentang layanan jasa di yajasa.id.');

    $logoLightSvgExists = file_exists(public_path('images/logo-yajasa-light.svg'));
    $logoLightPngExists = file_exists(public_path('images/logo-yajasa-light.png'));
@endphp

<footer class="mt-auto bg-brand-navy text-[#CBD5E1]">
    <div class="mx-auto max-w-7xl px-4 pb-24 pt-14 sm:px-6 lg:px-8 lg:pb-8">
        <div class="grid grid-cols-1 gap-10 border-b border-white/10 pb-12 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Kolom 1: Identitas YaJasa --}}
            <div class="space-y-4">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5" aria-label="Beranda {{ $brandName }}">
                    @if ($logoLightSvgExists)
                        <img src="{{ asset('images/logo-yajasa-light.svg') }}" alt="Logo {{ $brandName }}" width="148" height="36" loading="lazy" class="h-9 w-auto">
                    @elseif ($logoLightPngExists)
                        <img src="{{ asset('images/logo-yajasa-light.png') }}" alt="Logo {{ $brandName }}" width="148" height="36" loading="lazy" class="h-9 w-auto">
                    @else
                        <svg class="h-8 w-8 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <rect width="32" height="32" rx="7" fill="#FFFFFF" />
                            <path d="M9 10L16 18.5L23 10" stroke="#0A2E63" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M16 18.5V23.5" stroke="#0A2E63" stroke-width="2.75" stroke-linecap="round" />
                            <circle cx="23.5" cy="22.5" r="3" fill="#F57C00" />
                        </svg>
                        <span class="text-xl font-extrabold tracking-tight text-white">
                            Ya<span class="text-[#FDBA74]">Jasa</span>
                        </span>
                    @endif
                </a>
                <p class="text-sm leading-relaxed text-[#CBD5E1]">
                    Platform penghubung jasa lokal mandiri yang mengutamakan koordinasi rapi, mitra terkurasi, dan kenyamanan pelanggan tanpa spam.
                </p>
            </div>

            {{-- Kolom 2: Layanan --}}
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-white">Layanan</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ url('/kategori') }}" class="transition-colors hover:text-[#FDBA74]">Kategori Jasa</a></li>
                    <li><a href="{{ url('/mitra') }}" class="transition-colors hover:text-[#FDBA74]">Direktori Mitra</a></li>
                    <li><a href="{{ url('/cara-kerja') }}" class="transition-colors hover:text-[#FDBA74]">Cara Kerja</a></li>
                    <li><a href="{{ url('/lacak') }}" class="transition-colors hover:text-[#FDBA74]">Cek Status Pesanan</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Mitra & Bantuan --}}
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-white">Mitra &amp; Bantuan</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ url('/gabung-mitra') }}" class="transition-colors hover:text-[#FDBA74]">Gabung Mitra</a></li>
                    <li><a href="{{ url('/tentang-kami') }}" class="transition-colors hover:text-[#FDBA74]">Tentang Kami</a></li>
                    <li><a href="{{ url('/bantuan') }}" class="transition-colors hover:text-[#FDBA74]">Bantuan (FAQ)</a></li>
                    <li><a href="{{ url('/kontak') }}" class="transition-colors hover:text-[#FDBA74]">Kontak Admin</a></li>
                </ul>
            </div>

            {{-- Kolom 4: Kontak Resmi --}}
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-white">Kontak Resmi</h2>
                <p class="mt-4 text-sm leading-relaxed text-[#CBD5E1]">
                    {{ $address }}
                </p>
                <ul class="mt-3 space-y-1.5 text-sm">
                    <li>
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="font-bold text-[#FDBA74] transition-colors hover:text-white num-tabular">
                            WA: {{ $phoneDisplay }}
                        </a>
                    </li>
                    <li>
                        <a href="mailto:{{ $email }}" class="transition-colors hover:text-white">{{ $email }}</a>
                    </li>
                    <li class="text-xs text-[#CBD5E1]">{{ $serviceHours }}</li>
                </ul>
                <div class="mt-4 border-t border-white/10 pt-3">
                    <a href="{{ url('/mitra/login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#FDBA74] transition-colors hover:text-white">
                        <span>Masuk Panel Mitra</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-center justify-between gap-3 pt-6 text-xs text-[#CBD5E1] sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ $brandName }} ({{ $brandDomain }}) &mdash; Seluruh Hak Dilindungi.</p>
            <p>Operasional mandiri &middot; Jakarta Timur &amp; Jabodetabek</p>
        </div>
    </div>
</footer>
