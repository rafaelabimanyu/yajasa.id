@props(['status'])

@php
    $enum = $status instanceof \App\Enums\OrderStatus
        ? $status
        : \App\Enums\OrderStatus::tryFrom((string) $status);
@endphp

<x-ui.badge :tone="$enum?->badgeTone() ?? 'neutral'">
    {{ $enum?->label() ?? 'Tidak Diketahui' }}
</x-ui.badge>
