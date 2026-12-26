@php
    $brandName = config('yajasa.brand.name', 'YaJasa');
    $logoSvgExists = file_exists(public_path('images/logo-yajasa.svg'));
    $logoPngExists = file_exists(public_path('images/logo-yajasa.png'));

    $navItems = [
        ['label' => 'Kategori', 'href' => url('/kategori'), 'active' => request()->is('kategori*')],
        ['label' => 'Direktori Mitra', 'href' => url('/mitra'), 'active' => request()->is('mitra') || (request()->is('mitra/*') && ! request()->is('mitra/login', 'mitra/dashboard', 'mitra/profil', 'mitra/penugasan*'))],
        ['label' => 'Cara Kerja', 'href' => url('/cara-kerja'), 'active' => request()->is('cara-kerja')],
        ['label' => 'Lacak Tiket', 'href' => url('/lacak'), 'active' => request()->is('lacak*')],
        ['label' => 'Bantuan', 'href' => url('/bantuan'), 'active' => request()->is('bantuan')],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-border bg-white/95 backdrop-blur-sm">
    <div class="mx-auto flex h-[70px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        {{-- Brand Logo --}}
        <a href="{{ url('/') }}" class="inline-flex shrink-0 items-center gap-2.5 focus-visible:rounded-md" aria-label="Beranda {{ $brandName }}">
            @if ($logoSvgExists)
                <img src="{{ asset('images/logo-yajasa.svg') }}" alt="Logo {{ $brandName }}" width="136" height="36" class="h-9 w-auto">
            @elseif ($logoPngExists)
                <img src="{{ asset('images/logo-yajasa.png') }}" alt="Logo {{ $brandName }}" width="136" height="36" class="h-9 w-auto">
            @else
                <svg class="h-8 w-8 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <rect width="32" height="32" rx="7" fill="#0A2E63" />
                    <path d="M9 10L16 18.5L23 10" stroke="#FFFFFF" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M16 18.5V23.5" stroke="#FFFFFF" stroke-width="2.75" stroke-linecap="round" />
                    <circle cx="23.5" cy="22.5" r="3" fill="#F57C00" />
                </svg>
                <span class="text-xl font-extrabold tracking-tight text-brand-navy">
                    Ya<span class="text-brand-blue">Jasa</span>
                </span>
            @endif
        </a>

        {{-- Navigasi Desktop --}}
        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                        'bg-brand-blue-soft text-brand-blue' => $item['active'],
                        'text-ink-secondary hover:bg-surface-subtle hover:text-brand-navy' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Aksi Kanan Desktop --}}
        <div class="hidden items-center gap-3 lg:flex">
            <a href="{{ url('/gabung-mitra') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-brand-navy transition-colors hover:bg-surface-subtle hover:text-brand-blue">
                Gabung Mitra
            </a>
            <x-ui.button href="{{ url('/pesan') }}" variant="accent" size="sm">
                Pesan Jasa
            </x-ui.button>
        </div>

        {{-- Aksi Mobile --}}
        <div class="flex items-center gap-2 lg:hidden">
            <x-ui.button href="{{ url('/pesan') }}" variant="accent" size="sm">
                Pesan
            </x-ui.button>
            <button
                type="button"
                data-nav-toggle
                aria-expanded="false"
                aria-controls="mobile-nav-drawer"
                aria-label="Buka menu navigasi"
                class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-border bg-white text-brand-navy transition-colors hover:bg-surface-subtle"
            >
                <svg data-icon-open class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg data-icon-close class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Drawer Mobile --}}
    <div id="mobile-nav-drawer" data-nav-drawer class="hidden border-t border-border bg-white lg:hidden">
        <nav class="mx-auto max-w-7xl space-y-1 px-4 py-4 sm:px-6" aria-label="Navigasi seluler">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @class([
                        'block rounded-md px-3 py-2.5 text-sm font-medium transition-colors',
                        'bg-brand-blue-soft text-brand-blue' => $item['active'],
                        'text-ink-secondary hover:bg-surface-subtle hover:text-brand-navy' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            <div class="mt-3 grid grid-cols-2 gap-2 border-t border-border pt-3">
                <x-ui.button href="{{ url('/gabung-mitra') }}" variant="outline" size="sm" class="w-full justify-center">
                    Gabung Mitra
                </x-ui.button>
                <x-ui.button href="{{ url('/mitra/login') }}" variant="navy" size="sm" class="w-full justify-center">
                    Masuk Mitra
                </x-ui.button>
            </div>
        </nav>
    </div>
</header>
