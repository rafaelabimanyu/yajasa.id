@extends('layouts.admin')

@section('title', 'Audit Log Pesanan')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-navy">Audit Log Pesanan</h1>
            <p class="mt-1 text-sm text-ink-secondary">Catatan <em>append-only</em> seluruh perpindahan status, pembukaan kontak, dan penandaan anti-bypass.</p>
        </div>

        <form action="{{ route('admin.logs.index') }}" method="GET" class="flex items-center gap-2">
            <select name="action" class="rounded-md border border-border-strong bg-white px-3 py-2 text-sm text-ink">
                <option value="">Semua aksi</option>
                @foreach ($actions as $action)
                    <option value="{{ $action }}" @selected($actionFilter === $action)>{{ $action }}</option>
                @endforeach
            </select>
            <x-ui.button type="submit" variant="navy" size="sm">Filter</x-ui.button>
        </form>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-[var(--shadow-card)]">
        @if ($logs->isNotEmpty())
            <table class="min-w-full divide-y divide-border text-left text-xs">
                <thead class="bg-surface-subtle font-semibold uppercase tracking-wider text-ink-muted">
                    <tr>
                        <th scope="col" class="px-4 py-3">Waktu</th>
                        <th scope="col" class="px-4 py-3">Tiket</th>
                        <th scope="col" class="px-4 py-3">Aksi</th>
                        <th scope="col" class="px-4 py-3">Aktor</th>
                        <th scope="col" class="px-4 py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($logs as $log)
                        <tr class="hover:bg-surface-subtle">
                            <td class="px-4 py-3 whitespace-nowrap text-ink-muted num-tabular">{{ $log->created_at->translatedFormat('d M Y, H:i:s') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($log->order)
                                    <a href="{{ route('admin.orders.show', $log->order_id) }}" class="font-mono font-semibold text-brand-blue hover:text-brand-blue-dark num-tabular">{{ $log->order->ticket_code }}</a>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <x-ui.badge :tone="$log->action === 'bypass_flag' ? 'danger' : 'neutral'">{{ $log->action }}</x-ui.badge>
                            </td>
                            <td class="px-4 py-3 text-ink">{{ $log->actor?->name ?? $log->actor_role }}</td>
                            <td class="px-4 py-3 text-ink-secondary">{{ $log->note ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <x-ui.empty-state class="border-0" title="Belum ada log tercatat" />
        @endif
    </div>

    <x-ui.pagination :paginator="$logs" />
@endsection
