@extends('layouts.mitra')

@section('title', 'Dashboard Mitra')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-navy">{{ $vendor?->business_name ?? $user->name }}</h1>
            <p class="mt-1 text-sm text-ink-secondary">Ringkasan akun kemitraan, penawaran aktif, dan riwayat penugasan Anda.</p>
        </div>
        <x-ui.button href="{{ route('mitra.profile') }}" variant="outline" size="sm">Ubah Profil Usaha</x-ui.button>
    </div>

    @if ($vendor)
        @if ($vendor->verification_status === \App\Enums\VerificationStatus::Pending)
            <x-ui.alert type="warning" class="mt-6" title="Menunggu Verifikasi Admin">
                Data usaha Anda sedang ditinjau oleh tim YaJasa. Usaha belum tampil di direktori publik dan belum masuk antrean penugasan hingga disetujui.
            </x-ui.alert>
        @elseif ($vendor->verification_status === \App\Enums\VerificationStatus::Rejected)
            <x-ui.alert type="danger" class="mt-6" title="Pengajuan Ditolak">
                {{ $vendor->verification_note ?: 'Pengajuan Anda belum memenuhi persyaratan verifikasi. Hubungi WhatsApp resmi YaJasa untuk klarifikasi.' }}
            </x-ui.alert>
        @elseif ($vendor->verification_status === \App\Enums\VerificationStatus::Suspended)
            <x-ui.alert type="danger" class="mt-6" title="Akun Ditangguhkan Sementara">
                {{ $vendor->verification_note ?: 'Akun sedang ditangguhkan oleh admin. Hubungi layanan resmi YaJasa untuk informasi lebih lanjut.' }}
            </x-ui.alert>
        @endif

        {{-- Blok Prioritas: Penawaran Aktif Menunggu Respons --}}
        @if ($activeOffers->isNotEmpty())
            <section class="mt-6 space-y-3" aria-label="Penawaran aktif menunggu respons">
                <h2 class="text-sm font-bold uppercase tracking-wider text-brand-accent-text">Penawaran Baru Menunggu Respons</h2>
                @foreach ($activeOffers as $offer)
                    <div class="flex flex-col justify-between gap-4 rounded-2xl border-2 border-brand-accent bg-brand-accent-soft/50 p-5 shadow-[var(--shadow-card)] sm:flex-row sm:items-center">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <x-order.ticket-code :code="$offer->order->ticket_code" />
                                <span class="rounded border border-[#FED7AA] bg-white px-2 py-0.5 text-xs font-bold text-brand-accent-text num-tabular" data-countdown="{{ $offer->expires_at->toIso8601String() }}">
                                    Batas {{ $offer->expires_at->translatedFormat('H:i') }} WIB
                                </span>
                            </div>
                            <p class="mt-2 text-sm font-semibold text-brand-navy">{{ $offer->order->category?->name ?? '-' }} &middot; {{ $offer->order->serviceArea?->name ?? '-' }}</p>
                            <p class="mt-0.5 text-xs text-ink-secondary">Kontak pelanggan masih disamarkan sampai Anda menekan Terima.</p>
                        </div>
                        <x-ui.button href="{{ route('mitra.assignments.show', $offer) }}" variant="accent" size="sm">
                            Tinjau &amp; Respons &rarr;
                        </x-ui.button>
                    </div>
                @endforeach
            </section>
        @endif

        {{-- Pekerjaan Sedang Berjalan --}}
        @if ($ongoingAssignments->isNotEmpty())
            <section class="mt-6 space-y-3">
                <h2 class="text-sm font-bold uppercase tracking-wider text-brand-navy">Penugasan Berjalan</h2>
                <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-[var(--shadow-card)]">
                    <table class="min-w-full divide-y divide-border text-left text-sm">
                        <thead class="bg-surface-subtle text-xs font-semibold uppercase tracking-wider text-ink-muted">
                            <tr>
                                <th scope="col" class="px-4 py-3">Tiket</th>
                                <th scope="col" class="px-4 py-3">Kategori &amp; Wilayah</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($ongoingAssignments as $item)
                                <tr class="hover:bg-surface-subtle">
                                    <td class="px-4 py-3"><x-order.ticket-code :code="$item->order->ticket_code" /></td>
                                    <td class="px-4 py-3 text-xs text-ink-secondary">
                                        <p class="font-semibold text-ink">{{ $item->order->category?->name ?? '-' }}</p>
                                        <p>{{ $item->order->serviceArea?->name ?? '-' }}</p>
                                    </td>
                                    <td class="px-4 py-3"><x-order.status-badge :status="$item->order->status" /></td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('mitra.assignments.show', $item) }}" class="font-semibold text-brand-blue hover:text-brand-blue-dark">Kelola &rarr;</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        <dl class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Status Verifikasi</dt>
                <dd class="mt-2"><x-vendor.verification-badge :status="$vendor->verification_status" /></dd>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Personel / Tim</dt>
                <dd class="mt-1 text-2xl font-extrabold text-brand-navy num-tabular">{{ $vendor->team_size }}</dd>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Pekerjaan Selesai</dt>
                <dd class="mt-1 text-2xl font-extrabold text-brand-navy num-tabular">{{ $vendor->completed_orders_count }}</dd>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[var(--shadow-card)]">
                <dt class="text-xs font-medium text-slate-500">Rating Pelanggan</dt>
                <dd class="mt-2"><x-vendor.rating-stars :average="$vendor->rating_avg" :count="$vendor->rating_count" /></dd>
            </div>
        </dl>

        {{-- Riwayat Penugasan --}}
        <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[var(--shadow-card)]">
            <div class="border-b border-border px-5 py-4">
                <h2 class="text-sm font-bold text-brand-navy">Riwayat Penawaran &amp; Pekerjaan</h2>
            </div>
            @if ($recentAssignments->isNotEmpty())
                <table class="min-w-full divide-y divide-border text-left text-xs">
                    <thead class="bg-surface-subtle font-semibold uppercase tracking-wider text-ink-muted">
                        <tr>
                            <th scope="col" class="px-4 py-2.5">Tiket</th>
                            <th scope="col" class="px-4 py-2.5">Kategori &amp; Area</th>
                            <th scope="col" class="px-4 py-2.5">Status</th>
                            <th scope="col" class="px-4 py-2.5 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($recentAssignments as $history)
                            <tr class="hover:bg-surface-subtle">
                                <td class="px-4 py-3 font-mono font-semibold text-brand-navy num-tabular">{{ $history->order->ticket_code }}</td>
                                <td class="px-4 py-3 text-ink-secondary">{{ $history->order->category?->name ?? '-' }} &middot; {{ $history->order->serviceArea?->name ?? '-' }}</td>
                                <td class="px-4 py-3"><x-ui.badge :tone="$history->status->badgeTone()">{{ $history->status->label() }}</x-ui.badge></td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('mitra.assignments.show', $history) }}" class="font-semibold text-brand-blue hover:text-brand-blue-dark">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="px-5 py-6 text-sm text-ink-muted">Belum ada riwayat penugasan sebelumnya.</p>
            @endif
        </section>
    @endif

    <script>
        document.querySelectorAll('[data-countdown]').forEach((el) => {
            const target = new Date(el.getAttribute('data-countdown')).getTime();
            const update = () => {
                const diff = Math.max(0, Math.floor((target - Date.now()) / 1000));
                if (diff === 0) {
                    el.textContent = 'Waktu habis';
                    return;
                }
                const m = String(Math.floor(diff / 60)).padStart(2, '0');
                const s = String(diff % 60).padStart(2, '0');
                el.textContent = `Sisa ${m}:${s}`;
            };
            update();
            setInterval(update, 1000);
        });
    </script>
@endsection
