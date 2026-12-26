@extends('layouts.admin')

@section('title', 'Daftar Pesanan')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-navy">Daftar Pesanan</h1>
            <p class="mt-1 text-sm text-ink-secondary">Seluruh tiket pesanan masuk dan riwayat penugasannya.</p>
        </div>
        <x-ui.button href="{{ route('admin.router.index') }}" variant="accent" size="sm">Buka Admin Router</x-ui.button>
    </div>

    <form action="{{ route('admin.orders.index') }}" method="GET" class="mt-6 grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-[var(--shadow-card)] sm:grid-cols-12">
        <div class="sm:col-span-5">
            <x-ui.input name="q" :value="$search" label="Cari Tiket / Pemesan" placeholder="YJ-2026... atau nama" />
        </div>
        <div class="sm:col-span-4">
            <x-ui.select name="status" label="Status Pesanan">
                <option value="">Semua status</option>
                @foreach (\App\Enums\OrderStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected($statusFilter === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </x-ui.select>
        </div>
        <div class="flex items-end gap-2 sm:col-span-3">
            <x-ui.button type="submit" variant="navy" class="flex-1">Filter</x-ui.button>
            @if ($statusFilter !== '' || $search !== '')
                <x-ui.button href="{{ route('admin.orders.index') }}" variant="outline">Reset</x-ui.button>
            @endif
        </div>
    </form>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-[var(--shadow-card)]">
        @if ($orders->isNotEmpty())
            <table class="min-w-full divide-y divide-border text-left text-sm">
                <thead class="bg-surface-subtle text-xs font-semibold uppercase tracking-wider text-ink-muted">
                    <tr>
                        <th scope="col" class="px-4 py-3">Tiket</th>
                        <th scope="col" class="px-4 py-3">Pemesan</th>
                        <th scope="col" class="px-4 py-3">Kategori &amp; Area</th>
                        <th scope="col" class="px-4 py-3">Mitra Aktif</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($orders as $order)
                        <tr class="hover:bg-surface-subtle">
                            <td class="px-4 py-3.5"><x-order.ticket-code :code="$order->ticket_code" /></td>
                            <td class="px-4 py-3.5 text-ink">{{ $order->customer_name }}</td>
                            <td class="px-4 py-3.5 text-xs text-ink-secondary">
                                <p class="font-medium text-ink">{{ $order->category?->name ?? '-' }}</p>
                                <p>{{ $order->serviceArea?->name ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-ink">{{ $order->assignedVendor?->business_name ?? '-' }}</td>
                            <td class="px-4 py-3.5"><x-order.status-badge :status="$order->status" /></td>
                            <td class="px-4 py-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-brand-blue hover:text-brand-blue-dark">Kelola &rarr;</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <x-ui.empty-state class="border-0" title="Tidak ada pesanan sesuai filter" />
        @endif
    </div>

    <x-ui.pagination :paginator="$orders" />
@endsection
