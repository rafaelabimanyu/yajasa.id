@props([
    'tone' => 'neutral',
])

@php
    $tones = [
        'neutral' => 'border-border bg-surface-muted text-ink-secondary',
        'info' => 'border-status-info-border bg-status-info-bg text-status-info',
        'success' => 'border-status-success-border bg-status-success-bg text-status-success',
        'warning' => 'border-status-warning-border bg-status-warning-bg text-status-warning',
        'danger' => 'border-status-danger-border bg-status-danger-bg text-status-danger',
        'accent' => 'border-[#FED7AA] bg-brand-accent-soft text-brand-accent-text',
    ];

    $classes = 'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold '.($tones[$tone] ?? $tones['neutral']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
