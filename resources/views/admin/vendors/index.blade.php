@extends('layouts.admin')

@section('title', 'Kurasi Mitra')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-navy">Kurasi &amp; Daftar Mitra</h1>
            <p class="mt-1 text-sm text-ink-secondary">Tinjau, setujui, tolak, atau tangguhkan akun usaha mitra YaJasa.</p>
        </div>
    </div>

    <form action="{{ route('admin.vendors.index') }}" method="GET" class="mt-6 grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-[var(--shadow-card)] sm:grid-cols-12">
        <div class="sm:col-span-5">
            <x-ui.input name="q" :value="$search" label="Cari Bisnis / Pemilik" placeholder="Nama bisnis atau pemilik..." />
        </div>
        <div class="sm:col-span-4">
            <x-ui.select name="status" label="Status Verifikasi">
                <option value="">Semua status</option>
                @foreach (\App\Enums\VerificationStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected($statusFilter === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </x-ui.select>
        </div>
        <div class="flex items-end gap-2 sm:col-span-3">
            <x-ui.button type="submit" variant="navy" class="flex-1">Filter</x-ui.button>
            @if ($statusFilter !== '' || $search !== '')
                <x-ui.button href="{{ route('admin.vendors.index') }}" variant="outline">Reset</x-ui.button>
            @endif
        </div>
    </form>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-[var(--shadow-card)]">
        @if ($vendors->isNotEmpty())
            <table class="min-w-full divide-y divide-border text-left text-sm">
                <thead class="bg-surface-subtle text-xs font-semibold uppercase tracking-wider text-ink-muted">
                    <tr>
                        <th scope="col" class="px-4 py-3">Bisnis &amp; Pemilik</th>
                        <th scope="col" class="px-4 py-3">Kontak (Admin)</th>
                        <th scope="col" class="px-4 py-3">Tim</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($vendors as $vendor)
                        <tr class="hover:bg-surface-subtle">
                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-brand-navy">{{ $vendor->business_name }}</span>
                                    @if ($vendor->is_demo)
                                        <span class="rounded border border-border-strong bg-surface-muted px-1.5 py-0.5 text-[10px] font-semibold text-ink-muted">DATA SEED</span>
                                    @endif
                                </div>
                                <p class="text-xs text-ink-muted">{{ $vendor->owner_name }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-ink-secondary">
                                <p class="num-tabular">{{ $vendor->user?->phone ?? '-' }}</p>
                                <p class="text-ink-muted">{{ $vendor->user?->email ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-sm font-medium text-ink num-tabular">{{ $vendor->team_size }} orang</td>
                            <td class="px-4 py-3.5"><x-vendor.verification-badge :status="$vendor->verification_status" /></td>
                            <td class="px-4 py-3.5 text-right">
                                <a href="{{ route('admin.vendors.show', $vendor) }}" class="font-semibold text-brand-blue hover:text-brand-blue-dark">Kelola &rarr;</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <x-ui.empty-state class="border-0" title="Tidak ada mitra sesuai filter" description="Coba ubah filter status atau kata kunci pencarian." />
        @endif
    </div>

    <x-ui.pagination :paginator="$vendors" />
@endsection
