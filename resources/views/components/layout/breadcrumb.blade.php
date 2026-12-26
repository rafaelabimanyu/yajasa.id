@props([
    'items' => [],
    'withSchema' => true,
])

@php
    $schemaItems = [];
    foreach ($items as $index => $item) {
        $entry = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $item['label'],
        ];
        if (! empty($item['url'])) {
            $entry['item'] = $item['url'];
        }
        $schemaItems[] = $entry;
    }
@endphp

@if (count($items) > 0)
    <nav aria-label="Navigasi jejak halaman" {{ $attributes->merge(['class' => 'text-xs text-ink-muted sm:text-sm']) }}>
        <ol class="flex flex-wrap items-center gap-1.5">
            @foreach ($items as $index => $item)
                <li class="inline-flex items-center gap-1.5">
                    @if ($index > 0)
                        <span class="text-border-strong" aria-hidden="true">/</span>
                    @endif
                    @if (! empty($item['url']) && $index < count($items) - 1)
                        <a href="{{ $item['url'] }}" class="transition-colors hover:text-brand-blue">{{ $item['label'] }}</a>
                    @else
                        <span class="font-medium text-ink" aria-current="page">{{ $item['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>

    @if ($withSchema)
        <x-seo.json-ld :data="[
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $schemaItems,
        ]" />
    @endif
@endif
