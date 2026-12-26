@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'accent',
    'size' => 'md',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-md font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-blue disabled:cursor-not-allowed disabled:opacity-60';

    // Kontras WCAG AA terjaga: tombol accent (#F57C00) wajib memakai teks gelap #0A2E63 (4.90:1)
    $variants = [
        'accent' => 'bg-brand-accent text-brand-navy hover:bg-brand-accent-dark',
        'navy' => 'bg-brand-navy text-white hover:bg-brand-navy-dark',
        'blue' => 'bg-brand-blue text-white hover:bg-brand-blue-dark',
        'outline' => 'border border-border-strong bg-white text-brand-navy hover:bg-surface-subtle',
        'ghost' => 'text-brand-navy hover:bg-surface-subtle',
    ];

    $sizes = [
        'sm' => 'px-3.5 py-2 text-sm',
        'md' => 'px-5 py-2.5 text-sm',
        'lg' => 'px-6 py-3 text-base',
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
