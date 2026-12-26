@props(['vendor'])

@php
    $categories = $vendor->categories ?? collect();
    $areas = $vendor->serviceAreas ?? collect();
@endphp

{{-- Baris direktori publik: DILARANG menampilkan nomor telepon pribadi atau base_address mitra --}}
<tr class="border-b border-border transition-colors last:border-b-0 hover:bg-surface-subtle">
    <td class="px-4 py-4 align-top">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ url('/mitra/'.$vendor->slug) }}" class="text-sm font-semibold text-brand-navy hover:text-brand-blue">
                {{ $vendor->business_name }}
            </a>
            @if ($vendor->is_demo)
                <span class="rounded border border-border-strong bg-surface-muted px-1.5 py-0.5 text-[10px] font-semibold tracking-wide text-ink-muted">DATA SEED</span>
            @endif
        </div>
        <p class="mt-0.5 text-xs text-ink-muted">Pemilik: {{ $vendor->owner_name }}</p>
    </td>
    <td class="px-4 py-4 align-top">
        <div class="flex flex-wrap gap-1.5">
            @foreach ($categories->take(2) as $category)
                <a href="{{ url('/kategori/'.$category->slug) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-0.5 text-xs font-medium text-slate-700 transition-colors hover:border-brand-blue hover:bg-blue-50 hover:text-brand-blue">
                    {{ $category->name }}
                </a>
            @endforeach
            @if ($categories->count() > 2)
                <span class="px-1 py-0.5 text-xs text-ink-muted">+{{ $categories->count() - 2 }} lainnya</span>
            @endif
        </div>
    </td>
    <td class="px-4 py-4 align-top text-xs text-ink-secondary">
        @if ($areas->isNotEmpty())
            <span>{{ $areas->first()->name }}</span>
            @if ($areas->count() > 1)
                <span class="text-ink-muted"> +{{ $areas->count() - 1 }} area</span>
            @endif
        @else
            <span class="text-ink-muted">-</span>
        @endif
    </td>
    <td class="px-4 py-4 align-top text-sm font-medium text-ink num-tabular whitespace-nowrap">
        {{ $vendor->team_size }} orang
    </td>
    <td class="px-4 py-4 align-top whitespace-nowrap">
        <x-vendor.rating-stars :average="$vendor->rating_avg" :count="$vendor->rating_count" />
        @if ($vendor->completed_orders_count > 0)
            <p class="mt-0.5 text-xs text-ink-muted num-tabular">{{ $vendor->completed_orders_count }} selesai</p>
        @endif
    </td>
    <td class="px-4 py-4 align-top whitespace-nowrap">
        <x-vendor.verification-badge :status="$vendor->verification_status" />
    </td>
    <td class="px-4 py-4 text-right align-top whitespace-nowrap">
        <a href="{{ url('/mitra/'.$vendor->slug) }}" class="text-sm font-semibold text-brand-blue hover:text-brand-navy">
            Profil &rarr;
        </a>
    </td>
</tr>
