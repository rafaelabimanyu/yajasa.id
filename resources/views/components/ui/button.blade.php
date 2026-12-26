@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'accent',
    'size' => 'md',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-xl font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-blue disabled:cursor-not-allowed disabled:opacity-60';

    // Tombol accent memakai #EA580C (hover #D95B00) dengan teks putih bersih
    $variants = [
        'accent' => 'bg-brand-accent-btn text-white hover:bg-brand-accent-btn-hover shadow-sm',
        'navy' => 'bg-brand-navy text-white hover:bg-brand-navy-dark shadow-sm',
        'blue' => 'bg-brand-blue text-white hover:bg-brand-blue-dark shadow-sm',
        'outline' => 'border border-slate-300 bg-white text-brand-navy hover:bg-slate-50',
        'ghost' => 'text-brand-navy hover:bg-slate-100',
    ];

    $sizes = [
        'sm' => 'min-h-10 px-4 py-2 text-sm',
        'md' => 'min-h-11 px-5 py-2.5 text-sm',
        'lg' => 'min-h-12 px-6 py-3 text-base',
    ];

    $classes = $base.' '.($variants[$variant] ?? $variants['accent']).' '.($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
