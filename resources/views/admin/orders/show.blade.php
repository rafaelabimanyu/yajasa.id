@extends('layouts.admin')

@section('title', 'Detail '.$order->ticket_code)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-blue-dark">&larr; Kembali ke Daftar Pesanan</a>
        <x-order.status-badge :status="$order->status" />
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            {{-- Info Pesanan --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[var(--shadow-card)]">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border pb-4">
                    <x-order.ticket-code :code="$order->ticket_code" />
                    <span class="text-xs text-ink-muted num-tabular">{{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                </div>

                <dl class="mt-4 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium text-ink-muted">Pemesan</dt>
                        <dd class="mt-0.5 font-semibold text-ink">{{ $order->customer_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-ink-muted">WhatsApp (Privat Admin)</dt>
                        <dd class="mt-0.5 font-semibold text-ink num-tabular">{{ $order->customer_phone }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-ink-muted">Kategori</dt>
                        <dd class="mt-0.5 text-ink">{{ $order->category?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-ink-muted">Area Layanan</dt>
                        <dd class="mt-0.5 text-ink">{{ $order->serviceArea?->name ?? '-' }}, {{ $order->serviceArea?->city ?? '' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium text-ink-muted">Alamat Lengkap</dt>
                        <dd class="mt-0.5 text-ink">{{ $order->address_detail }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium text-ink-muted">Uraian Pekerjaan</dt>
                        <dd class="mt-0.5 whitespace-pre-line text-ink-secondary">{{ $order->problem_summary }}</dd>
                    </div>
                    @if ($order->final_price !== null)
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Nominal Akhir</dt>
                            <dd class="mt-0.5 font-semibold text-brand-navy num-tabular">Rp {{ number_format($order->final_price, 0, ',', '.') }}</dd>
                        </div>
                    @endif
                    @if ($order->evidence_path)
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Bukti Foto (Privat)</dt>
                            <dd class="mt-0.5">
                                <a href="{{ route('admin.orders.evidence', $order) }}" target="_blank" class="font-semibold text-brand-blue hover:text-brand-blue-dark">Lihat Bukti &nearr;</a>
                            </dd>
                        </div>
                    @endif
                </dl>
            </section>

            {{-- Riwayat Assignment --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[var(--shadow-card)]">
                <div class="border-b border-border px-5 py-4">
                    <h2 class="text-sm font-bold text-brand-navy">Riwayat Penawaran (Single-Partner Rotation)</h2>
                </div>
                @if ($order->assignments->isNotEmpty())
                    <table class="min-w-full divide-y divide-border text-left text-xs">
                        <thead class="bg-surface-subtle font-semibold uppercase tracking-wider text-ink-muted">
                            <tr>
                                <th scope="col" class="px-4 py-2.5">Putaran / #</th>
                                <th scope="col" class="px-4 py-2.5">Mitra</th>
                                <th scope="col" class="px-4 py-2.5">Status</th>
                                <th scope="col" class="px-4 py-2.5">Batas / Alasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($order->assignments as $assignment)
                                <tr>
                                    <td class="px-4 py-3 num-tabular">R{{ $assignment->rotation_round }} / #{{ $assignment->attempt_no }}</td>
                                    <td class="px-4 py-3 font-medium text-ink">{{ $assignment->vendor?->business_name ?? '-' }}</td>
                                    <td class="px-4 py-3"><x-ui.badge :tone="$assignment->status->badgeTone()">{{ $assignment->status->label() }}</x-ui.badge></td>
                                    <td class="px-4 py-3 text-ink-secondary">
                                        @if ($assignment->reject_reason)
                                            {{ $assignment->reject_reason }}
                                        @else
                                            <span class="num-tabular">{{ $assignment->expires_at->translatedFormat('d M, H:i') }} WIB</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="px-5 py-6 text-sm text-ink-muted">Belum ada penawaran yang dikirim untuk tiket ini.</p>
                @endif
            </section>

            {{-- Audit Log --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[var(--shadow-card)]">
                <div class="border-b border-border px-5 py-4">
                    <h2 class="text-sm font-bold text-brand-navy">Audit Trail Pesanan (Append-Only)</h2>
                </div>
                <ol class="divide-y divide-border text-xs">
                    @foreach ($order->logs as $log)
                        <li class="px-5 py-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-semibold text-brand-navy">{{ $log->action }}</span>
                                <span class="text-ink-muted num-tabular">{{ $log->created_at->translatedFormat('d M Y, H:i:s') }} WIB</span>
                            </div>
                            <p class="mt-0.5 text-ink-secondary">
                                Aktor: <strong>{{ $log->actor?->name ?? $log->actor_role }}</strong>
                                @if ($log->note)
                                    &mdash; {{ $log->note }}
                                @endif
                            </p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        {{-- Aksi Admin Router --}}
        <aside class="space-y-5 lg:col-span-5">
            @if (in_array($order->status, [\App\Enums\OrderStatus::New, \App\Enums\OrderStatus::RoutingExhausted], true))
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[var(--shadow-card)]">
                    <h2 class="text-base font-bold text-brand-navy">Kirim Penawaran Mitra</h2>
                    <form action="{{ route('admin.orders.assign', $order) }}" method="POST" class="mt-4">
                        @csrf
                        <input type="hidden" name="mode" value="auto">
                        <x-ui.button type="submit" variant="accent" class="w-full">Rotasi Otomatis (Adil)</x-ui.button>
                    </form>

                    <form action="{{ route('admin.orders.assign', $order) }}" method="POST" class="mt-5 space-y-3 border-t border-border pt-5">
                        @csrf
                        <input type="hidden" name="mode" value="manual">
                        <x-ui.select name="vendor_id" label="Atau Pilih Mitra Manual" required>
                            <option value="">Pilih mitra terverifikasi...</option>
                            @foreach ($verifiedVendors as $vendor)
                                <option value="{{ $vendor->id }}">{{ $vendor->business_name }} ({{ $vendor->owner_name }})</option>
                            @endforeach
                        </x-ui.select>
                        <x-ui.input name="reason" label="Alasan Penugasan Manual" required placeholder="Mis. Permintaan khusus pelanggan" />
                        <x-ui.button type="submit" variant="navy" class="w-full">Tugaskan Manual</x-ui.button>
                    </form>
                </section>
            @endif

            @if ($order->status === \App\Enums\OrderStatus::RoutingExhausted)
                <section class="rounded-2xl border border-amber-200 bg-amber-50 p-6">
                    <h2 class="text-sm font-bold text-[#78350F]">Reset Putaran Rotasi</h2>
                    <p class="mt-1 text-xs text-[#78350F]">Membuka putaran baru agar kandidat sebelumnya dapat dipertimbangkan ulang.</p>
                    <form action="{{ route('admin.orders.reset-round', $order) }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        <x-ui.input name="reason" label="Alasan Reset" required placeholder="Mis. Jadwal diperpanjang" />
                        <x-ui.button type="submit" variant="navy" size="sm" class="w-full">Mulai Putaran Baru</x-ui.button>
                    </form>
                </section>
            @endif

            @if ($order->status->canTransitionTo(\App\Enums\OrderStatus::Cancelled))
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[var(--shadow-card)]">
                    <h2 class="text-sm font-bold text-status-danger">Batalkan Tiket Pesanan</h2>
                    <form action="{{ route('admin.orders.cancel', $order) }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <x-ui.input name="reason" label="Alasan Pembatalan" required placeholder="Mis. Pelanggan membatalkan jadwal" />
                        <x-ui.button type="submit" variant="outline" size="sm" class="w-full border-rose-300 text-rose-700 hover:bg-rose-50">Batalkan Pesanan</x-ui.button>
                    </form>
                </section>
            @endif
        </aside>
    </div>
@endsection
