@props([
    'tone' => 'neutral',
])

@php
    $tones = [
        'neutral' => 'border-slate-200 bg-slate-100 text-slate-700',
        'info' => 'border-blue-200 bg-blue-50 text-brand-blue',
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        'danger' => 'border-rose-200 bg-rose-50 text-rose-700',
        'accent' => 'border-orange-200 bg-brand-accent-soft text-brand-accent-text',
    ];

    $classes = 'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold '.($tones[$tone] ?? $tones['neutral']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
