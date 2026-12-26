@extends('layouts.admin')

@section('title', 'Admin Router')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-navy">Admin Router — Single-Partner Rotation</h1>
            <p class="mt-1 text-sm text-ink-secondary">
                Antrean pesanan aktif. Satu pesanan hanya ditawarkan ke satu mitra tunggal dalam satu waktu (batas respons <span class="font-semibold num-tabular">{{ config('yajasa.routing.offer_timeout_minutes') }} menit</span>).
            </p>
        </div>
        <x-ui.button href="{{ route('admin.orders.index') }}" variant="outline" size="sm">Semua Pesanan</x-ui.button>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-[var(--shadow-card)]">
        @if ($queueOrders->isNotEmpty())
            <table class="min-w-full divide-y divide-border text-left text-sm">
                <thead class="bg-surface-subtle text-xs font-semibold uppercase tracking-wider text-ink-muted">
                    <tr>
                        <th scope="col" class="px-4 py-3">Tiket</th>
                        <th scope="col" class="px-4 py-3">Kategori &amp; Area</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3">Mitra / Batas Respons</th>
                        <th scope="col" class="px-4 py-3 text-right">Tindakan Router</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($queueOrders as $order)
                        <tr class="hover:bg-surface-subtle">
                            <td class="px-4 py-4 align-top">
                                <a href="{{ route('admin.orders.show', $order) }}">
                                    <x-order.ticket-code :code="$order->ticket_code" />
                                </a>
                                <p class="mt-1 text-xs text-ink-muted">{{ $order->customer_name }}</p>
                            </td>
                            <td class="px-4 py-4 align-top text-xs text-ink-secondary">
                                <p class="font-semibold text-ink">{{ $order->category?->name ?? '-' }}</p>
                                <p>{{ $order->serviceArea?->name ?? '-' }}, {{ $order->serviceArea?->city ?? '' }}</p>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <x-order.status-badge :status="$order->status" />
                            </td>
                            <td class="px-4 py-4 align-top text-xs">
                                @if ($order->activeAssignment)
                                    <p class="font-semibold text-brand-navy">{{ $order->assignedVendor?->business_name ?? '-' }}</p>
                                    <p class="mt-0.5 text-ink-muted num-tabular">
                                        Batas: {{ $order->activeAssignment->expires_at->translatedFormat('d M, H:i') }} WIB
                                    </p>
                                @else
                                    <span class="text-ink-muted">Belum ada offer aktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right align-top">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    @if ($order->status === \App\Enums\OrderStatus::New)
                                        <form action="{{ route('admin.orders.assign', $order) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="mode" value="auto">
                                            <x-ui.button type="submit" variant="accent" size="sm">Rotasi Otomatis</x-ui.button>
                                        </form>
                                    @elseif ($order->status === \App\Enums\OrderStatus::RoutingExhausted)
                                        <form action="{{ route('admin.orders.reset-round', $order) }}" method="POST" class="inline-flex items-center gap-1.5">
                                            @csrf
                                            <input type="hidden" name="reason" value="Putaran baru dibuka oleh admin dari antrean Router.">
                                            <x-ui.button type="submit" variant="navy" size="sm">Reset Round</x-ui.button>
                                        </form>
                                    @endif
                                    <x-ui.button href="{{ route('admin.orders.show', $order) }}" variant="outline" size="sm">Detail</x-ui.button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <x-ui.empty-state class="border-0" title="Antrean router kosong" description="Seluruh tiket pesanan sudah ditangani atau selesai." />
        @endif
    </div>

    <x-ui.pagination :paginator="$queueOrders" />
@endsection
