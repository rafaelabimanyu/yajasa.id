@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-navy">Ringkasan Operasional</h1>
            <p class="mt-1 text-sm text-ink-secondary">Pantau pesanan masuk dan status verifikasi mitra YaJasa.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-ui.button href="{{ route('admin.router.index') }}" variant="accent" size="sm">Buka Admin Router</x-ui.button>
            <x-ui.button href="{{ route('admin.vendors.index', ['status' => 'pending']) }}" variant="outline" size="sm">
                Kurasi Mitra ({{ $vendorStats['pending'] }})
            </x-ui.button>
        </div>
    </div>

    {{-- KPI Pesanan --}}
    <section class="mt-6">
        <h2 class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Status Pesanan</h2>
        <dl class="mt-2 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Pesanan Baru</dt>
                <dd class="mt-1 text-2xl font-extrabold text-brand-navy num-tabular">{{ $orderStats['new'] }}</dd>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Menunggu Respons</dt>
                <dd class="mt-1 text-2xl font-extrabold text-brand-blue num-tabular">{{ $orderStats['awaiting_partner'] }}</dd>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Kandidat Habis</dt>
                <dd class="mt-1 text-2xl font-extrabold text-amber-700 num-tabular">{{ $orderStats['routing_exhausted'] }}</dd>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Sedang Berjalan</dt>
                <dd class="mt-1 text-2xl font-extrabold text-brand-navy num-tabular">{{ $orderStats['in_progress'] }}</dd>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Selesai</dt>
                <dd class="mt-1 text-2xl font-extrabold text-emerald-700 num-tabular">{{ $orderStats['completed'] }}</dd>
            </div>
        </dl>
    </section>

    {{-- KPI Mitra --}}
    <section class="mt-6">
        <h2 class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Status Mitra</h2>
        <dl class="mt-2 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Menunggu Verifikasi</dt>
                <dd class="mt-1 text-2xl font-extrabold text-amber-700 num-tabular">{{ $vendorStats['pending'] }}</dd>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Terverifikasi</dt>
                <dd class="mt-1 text-2xl font-extrabold text-emerald-700 num-tabular">{{ $vendorStats['verified'] }}</dd>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Ditolak</dt>
                <dd class="mt-1 text-2xl font-extrabold text-rose-700 num-tabular">{{ $vendorStats['rejected'] }}</dd>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Ditangguhkan</dt>
                <dd class="mt-1 text-2xl font-extrabold text-rose-700 num-tabular">{{ $vendorStats['suspended'] }}</dd>
            </div>
        </dl>
    </section>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Antrean Verifikasi Mitra --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[var(--shadow-card)]">
            <div class="flex items-center justify-between border-b border-border px-5 py-4">
                <h2 class="text-sm font-bold text-brand-navy">Mitra Menunggu Verifikasi</h2>
                <a href="{{ route('admin.vendors.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-brand-blue hover:text-brand-blue-dark">Lihat semua &rarr;</a>
            </div>
            @if ($pendingVendors->isNotEmpty())
                <ul class="divide-y divide-border">
                    @foreach ($pendingVendors as $vendor)
                        <li class="flex items-center justify-between gap-4 px-5 py-3.5 text-sm">
                            <div>
                                <p class="font-semibold text-brand-navy">{{ $vendor->business_name }}</p>
                                <p class="text-xs text-ink-muted">{{ $vendor->owner_name }} &middot; Tim {{ $vendor->team_size }} orang</p>
                            </div>
                            <a href="{{ route('admin.vendors.show', $vendor) }}" class="shrink-0 text-xs font-semibold text-brand-blue hover:text-brand-blue-dark">Tinjau &rarr;</a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="px-5 py-6 text-sm text-ink-muted">Tidak ada pengajuan mitra yang menunggu saat ini.</p>
            @endif
        </section>

        {{-- Pesanan Terbaru --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[var(--shadow-card)]">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-bold text-brand-navy">Pesanan Terbaru</h2>
                <a href="{{ route('admin.router.index') }}" class="text-xs font-semibold text-brand-blue hover:text-brand-blue-dark">Buka Router &rarr;</a>
            </div>
            @if ($recentOrders->isNotEmpty())
                <ul class="divide-y divide-border">
                    @foreach ($recentOrders as $order)
                        <li class="flex items-center justify-between gap-4 px-5 py-3.5 text-sm">
                            <div>
                                <a href="{{ route('admin.orders.show', $order) }}">
                                    <x-order.ticket-code :code="$order->ticket_code" />
                                </a>
                                <p class="mt-1 text-xs text-ink-muted">{{ $order->category?->name ?? '-' }} &middot; {{ $order->serviceArea?->name ?? '-' }}</p>
                            </div>
                            <x-order.status-badge :status="$order->status" />
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="px-5 py-6 text-sm text-ink-muted">Belum ada tiket pesanan masuk.</p>
            @endif
        </section>
    </div>
@endsection
