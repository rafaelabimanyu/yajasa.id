@php
    $brandName = config('yajasa.brand.name', 'YaJasa');
    $logoSvgExists = file_exists(public_path('images/logo-yajasa.svg'));
    $logoPngExists = file_exists(public_path('images/logo-yajasa.png'));

    $navItems = [
        ['label' => 'Kategori Jasa', 'href' => url('/kategori'), 'active' => request()->is('kategori*')],
        ['label' => 'Direktori Mitra', 'href' => url('/mitra'), 'active' => request()->is('mitra') || (request()->is('mitra/*') && ! request()->is('mitra/login', 'mitra/dashboard', 'mitra/profil', 'mitra/penugasan*'))],
        ['label' => 'Cara Kerja', 'href' => url('/cara-kerja'), 'active' => request()->is('cara-kerja')],
        ['label' => 'Gabung Mitra', 'href' => url('/gabung-mitra'), 'active' => request()->is('gabung-mitra')],
        ['label' => 'Kontak', 'href' => url('/kontak'), 'active' => request()->is('kontak')],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur-sm">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 md:h-20 lg:px-8">
        {{-- Brand Logo --}}
        <a href="{{ url('/') }}" class="inline-flex shrink-0 items-center gap-2.5 focus-visible:rounded-md" aria-label="Beranda {{ $brandName }}">
            @if ($logoSvgExists)
                <img src="{{ asset('images/logo-yajasa.svg') }}" alt="Logo {{ $brandName }}" width="148" height="36" class="h-8 w-auto sm:h-9">
            @elseif ($logoPngExists)
                <img src="{{ asset('images/logo-yajasa.png') }}" alt="Logo {{ $brandName }}" width="148" height="36" class="h-8 w-auto sm:h-9">
            @else
                <span class="text-2xl font-extrabold tracking-tight leading-none">
                    <span class="text-brand-navy">yajasa</span><span class="text-brand-accent">.id</span>
                </span>
            @endif
        </a>

        {{-- Menu Tengah Desktop (5 tautan bersih) --}}
        <nav class="hidden items-center gap-6 lg:flex" aria-label="Navigasi utama">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @class([
                        'text-sm font-semibold transition-colors',
                        'text-brand-blue' => $item['active'],
                        'text-slate-600 hover:text-brand-navy' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Tombol Aksi Kanan Desktop --}}
        <div class="hidden items-center gap-3 lg:flex">
            <a href="{{ url('/lacak') }}" class="inline-flex min-h-10 items-center rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-brand-navy transition-colors hover:bg-slate-200">
                Cek Pesanan
            </a>
            <x-ui.button href="{{ url('/pesan') }}" variant="accent" size="sm" class="min-h-10 rounded-xl px-5 shadow-sm">
                Pesan Jasa
            </x-ui.button>
        </div>

        {{-- Aksi Mobile --}}
        <div class="flex items-center gap-2 lg:hidden">
            <x-ui.button href="{{ url('/pesan') }}" variant="accent" size="sm" class="min-h-11 rounded-xl px-4">
                Pesan Jasa
            </x-ui.button>
            <button
                type="button"
                data-nav-toggle
                aria-expanded="false"
                aria-controls="mobile-nav-drawer"
                aria-label="Buka menu navigasi"
                class="inline-flex h-11 w-11 items-center justify-center rounded-xl text-brand-navy transition-colors hover:bg-slate-100"
            >
                <svg data-icon-open class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg data-icon-close class="hidden h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Drawer Mobile --}}
    <div id="mobile-nav-drawer" data-nav-drawer class="hidden border-t border-slate-200 bg-white lg:hidden">
        <nav class="mx-auto max-w-7xl space-y-1 px-4 py-4 sm:px-6" aria-label="Navigasi seluler">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @class([
                        'flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold transition-colors',
                        'bg-brand-blue-soft text-brand-blue' => $item['active'],
                        'text-slate-700 hover:bg-slate-50 hover:text-brand-navy' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ url('/bantuan') }}" class="flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-brand-navy">
                Bantuan (FAQ)
            </a>

            <div class="mt-3 grid grid-cols-2 gap-2.5 border-t border-slate-100 pt-3">
                <a href="{{ url('/lacak') }}" class="flex min-h-11 items-center justify-center rounded-xl bg-slate-100 px-3 text-sm font-semibold text-brand-navy">
                    Cek Pesanan
                </a>
                <a href="{{ url('/mitra/login') }}" class="flex min-h-11 items-center justify-center rounded-xl bg-brand-navy px-3 text-sm font-semibold text-white">
                    Masuk Mitra
                </a>
            </div>
        </nav>
    </div>
</header>
