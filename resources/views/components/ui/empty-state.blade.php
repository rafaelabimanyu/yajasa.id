@props([
    'title' => 'Data belum tersedia',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-lg border border-dashed border-border-strong bg-surface-subtle px-6 py-10 text-center']) }}>
    <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full border border-border bg-white text-ink-muted">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
        </svg>
    </div>
    <h3 class="mt-4 text-base font-semibold text-brand-navy">{{ $title }}</h3>
    @if ($description)
        <p class="mx-auto mt-1.5 max-w-md text-sm text-ink-secondary">{{ $description }}</p>
    @endif
    @if (trim($slot) !== '')
        <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
            {{ $slot }}
        </div>
    @endif
</div>
