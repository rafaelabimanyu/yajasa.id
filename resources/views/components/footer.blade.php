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

<footer class="mt-auto border-t border-[#1E447A] bg-brand-navy text-white">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Kolom 1: Identitas YaJasa --}}
            <div class="space-y-4">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5" aria-label="Beranda {{ $brandName }}">
                    @if ($logoLightSvgExists)
                        <img src="{{ asset('images/logo-yajasa-light.svg') }}" alt="Logo {{ $brandName }}" width="136" height="36" loading="lazy" class="h-9 w-auto">
                    @elseif ($logoLightPngExists)
                        <img src="{{ asset('images/logo-yajasa-light.png') }}" alt="Logo {{ $brandName }}" width="136" height="36" loading="lazy" class="h-9 w-auto">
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
                    Platform direktori dan penghubung jasa lokal mandiri yang mengutamakan verifikasi mitra, penugasan satu mitra bergilir, dan pelacakan tiket transparan.
                </p>
                <p class="text-xs leading-relaxed text-[#CBD5E1]">
                    {{ $address }}
                </p>
            </div>

            {{-- Kolom 2: Layanan & Jelajah --}}
            <div>
                <h2 class="text-sm font-semibold tracking-wide text-white">Layanan & Jelajah</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-[#CBD5E1]">
                    <li><a href="{{ url('/kategori') }}" class="transition-colors hover:text-white">Semua Kategori</a></li>
                    <li><a href="{{ url('/mitra') }}" class="transition-colors hover:text-white">Direktori Mitra</a></li>
                    <li><a href="{{ url('/pesan') }}" class="transition-colors hover:text-white">Pesan Jasa</a></li>
                    <li><a href="{{ url('/lacak') }}" class="transition-colors hover:text-white">Lacak Tiket</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Informasi & Kemitraan --}}
            <div>
                <h2 class="text-sm font-semibold tracking-wide text-white">Informasi & Kemitraan</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-[#CBD5E1]">
                    <li><a href="{{ url('/cara-kerja') }}" class="transition-colors hover:text-white">Cara Kerja</a></li>
                    <li><a href="{{ url('/tentang-kami') }}" class="transition-colors hover:text-white">Tentang Kami</a></li>
                    <li><a href="{{ url('/gabung-mitra') }}" class="transition-colors hover:text-white">Gabung Mitra</a></li>
                    <li><a href="{{ url('/bantuan') }}" class="transition-colors hover:text-white">Bantuan (FAQ)</a></li>
                    <li><a href="{{ url('/kontak') }}" class="transition-colors hover:text-white">Kontak</a></li>
                </ul>
            </div>

            {{-- Kolom 4: Kontak Resmi & Akses Panel --}}
            <div>
                <h2 class="text-sm font-semibold tracking-wide text-white">Kontak Resmi</h2>
                <ul class="mt-4 space-y-3 text-sm text-[#CBD5E1]">
                    <li>
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 font-medium text-white transition-colors hover:text-[#FDBA74] num-tabular">
                            <span>WhatsApp: {{ $phoneDisplay }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:{{ $email }}" class="transition-colors hover:text-white">{{ $email }}</a>
                    </li>
                    <li class="text-xs text-[#CBD5E1]">{{ $serviceHours }}</li>
                </ul>
                <div class="mt-5 border-t border-[#1E447A] pt-4">
                    <a href="{{ url('/mitra/login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#FDBA74] transition-colors hover:text-white">
                        <span>Masuk Panel Mitra</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-start justify-between gap-3 border-t border-[#1E447A] pt-6 text-xs text-[#CBD5E1] sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} {{ $brandName }} ({{ $brandDomain }}). Seluruh hak cipta dilindungi.</p>
            <p>Operasional mandiri &middot; Jakarta Timur</p>
        </div>
    </div>
</footer>
