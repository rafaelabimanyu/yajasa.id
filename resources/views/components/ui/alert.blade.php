@props([
    'type' => 'info',
    'title' => null,
])

@php
    $styles = [
        'info' => 'border-blue-200 bg-blue-50 text-brand-navy',
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-900',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-900',
        'danger' => 'border-rose-200 bg-rose-50 text-rose-900',
    ];
    $classes = 'rounded-2xl border px-4 py-3.5 text-sm leading-relaxed '.($styles[$type] ?? $styles['info']);
@endphp

<div role="{{ $type === 'danger' ? 'alert' : 'status' }}" {{ $attributes->merge(['class' => $classes]) }}>
    @if ($title)
        <p class="font-bold">{{ $title }}</p>
    @endif
    <div class="{{ $title ? 'mt-1' : '' }}">{{ $slot }}</div>
</div>
