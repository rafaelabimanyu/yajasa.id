@props([
    'type' => 'info',
    'title' => null,
])

@php
    $styles = [
        'info' => 'border-status-info-border bg-status-info-bg text-brand-navy',
        'success' => 'border-status-success-border bg-status-success-bg text-[#14532D]',
        'warning' => 'border-status-warning-border bg-status-warning-bg text-[#78350F]',
        'danger' => 'border-status-danger-border bg-status-danger-bg text-[#7F1D1D]',
    ];
    $classes = 'rounded-lg border px-4 py-3 text-sm '.($styles[$type] ?? $styles['info']);
@endphp

<div role="{{ $type === 'danger' ? 'alert' : 'status' }}" {{ $attributes->merge(['class' => $classes]) }}>
    @if ($title)
        <p class="font-semibold">{{ $title }}</p>
    @endif
    <div class="{{ $title ? 'mt-1' : '' }}">{{ $slot }}</div>
</div>
