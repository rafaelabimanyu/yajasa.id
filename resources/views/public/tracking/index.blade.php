@extends('layouts.app')

@section('title', 'Lacak Status Tiket | YaJasa')
@section('meta_description', 'Masukkan kode tiket dan 4 digit terakhir nomor telepon untuk memantau status pesanan jasa Anda di YaJasa.')
@section('meta_robots', 'noindex, follow')

@section('content')
    <section class="border-b border-slate-200 bg-slate-50">
        <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
            <x-layout.breadcrumb :with-schema="false" :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Lacak Tiket'],
            ]" />
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">Lacak Status Tiket</h1>
            <p class="mt-2 text-sm text-ink-secondary sm:text-base">
                Masukkan kode tiket dan 4 digit terakhir nomor WhatsApp pemesan untuk melihat progres penugasan.
            </p>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-4xl space-y-8 px-4 py-10 sm:px-6 md:py-14 lg:px-8">
            @if (session('success'))
                <x-ui.alert type="success">{{ session('success') }}</x-ui.alert>
            @endif

            @if (session('order_created'))
                @php
                    $created = session('order_created');
                    $waConfirm = 'Halo YaJasa, saya sudah membuat pesanan melalui yajasa.id.'."\n".'Kode Tiket: '.$created['ticket_code']."\n".'Kategori: '.$created['category']."\n".'Area: '.$created['area']."\n".'Mohon dibantu proses penugasan mitranya. Terima kasih.';
                @endphp
                <x-ui.alert type="success" title="Tiket Pesanan Berhasil Dibuat">
                    <p>
                        Simpan kode tiket Anda:
                        <x-order.ticket-code :code="$created['ticket_code']" class="ml-1" />
                    </p>
                    <p class="mt-2 text-xs">
                        Gunakan kode tersebut bersama 4 digit terakhir nomor WhatsApp Anda untuk memantau status di bawah ini.
                    </p>
                    <div class="mt-3">
                        <x-ui.button
                            href="{{ 'https://wa.me/'.config('yajasa.brand.whatsapp_number').'?text='.rawurlencode($waConfirm) }}"
                            variant="navy"
                            size="sm"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Konfirmasi via WhatsApp Resmi
                        </x-ui.button>
                    </div>
                </x-ui.alert>
            @endif

            <form action="{{ route('tracking.lookup') }}" method="POST" class="grid grid-cols-1 gap-4 rounded-2xl border border-border bg-surface-subtle p-6 shadow-[var(--shadow-card)] sm:grid-cols-12">
                @csrf
                <div class="sm:col-span-6">
                    <x-ui.input
                        name="ticket_code"
                        label="Kode Tiket"
                        :value="$prefilledTicket"
                        required
                        placeholder="YJ-20261226-ABCD"
                        class="font-mono uppercase num-tabular"
                    />
                </div>
                <div class="sm:col-span-3">
                    <x-ui.input
                        name="phone_last4"
                        label="4 Digit Terakhir WA"
                        required
                        maxlength="4"
                        inputmode="numeric"
                        placeholder="9125"
                        class="num-tabular"
                    />
                </div>
                <div class="flex items-end sm:col-span-3">
                    <x-ui.button type="submit" variant="accent" class="w-full">Cek Status</x-ui.button>
                </div>
            </form>

            @if (! empty($lookupError))
                <x-ui.alert type="danger" title="Tiket Tidak Ditemukan">
                    {{ $lookupError }}
                </x-ui.alert>
            @endif

            @if ($order)
                <div class="rounded-2xl border border-border bg-white p-6 shadow-[var(--shadow-card)]">
                    <div class="flex flex-col justify-between gap-4 border-b border-border pb-5 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-xs font-medium text-ink-muted">Kode Tiket</p>
                            <x-order.ticket-code :code="$order->ticket_code" class="mt-1" />
                        </div>
                        <x-order.status-badge :status="$order->status" />
                    </div>

                    <dl class="mt-5 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Kategori Layanan</dt>
                            <dd class="mt-0.5 font-semibold text-ink">{{ $order->category?->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Wilayah</dt>
                            <dd class="mt-0.5 font-semibold text-ink">{{ $order->serviceArea?->name ?? '-' }}, {{ $order->serviceArea?->city ?? '' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Tanggal Dibuat</dt>
                            <dd class="mt-0.5 text-ink num-tabular">{{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Mitra Bertugas</dt>
                            <dd class="mt-0.5 text-ink">
                                @if ($order->assignedVendor && in_array($order->status, [\App\Enums\OrderStatus::Accepted, \App\Enums\OrderStatus::InProgress, \App\Enums\OrderStatus::Completed], true))
                                    <strong>{{ $order->assignedVendor->business_name }}</strong>
                                    <span class="block text-xs text-ink-muted">Pemilik: {{ $order->assignedVendor->owner_name }}</span>
                                @else
                                    <span class="text-ink-muted">Sedang diproses oleh Admin Router YaJasa</span>
                                @endif
                            </dd>
                        </div>
                    </dl>

                    @if ($order->logs->isNotEmpty())
                        <div class="mt-6 border-t border-slate-200 pt-5">
                            <h2 class="text-sm font-bold text-brand-navy">Riwayat Status Pesanan</h2>
                            <ol class="relative ml-3 mt-4 space-y-5 border-l-2 border-slate-200">
                                @foreach ($order->logs as $log)
                                    <li class="ml-6">
                                        <span class="absolute -left-2.5 flex h-5 w-5 items-center justify-center rounded-full {{ $loop->last ? 'bg-brand-accent-btn' : 'bg-emerald-500' }} ring-4 ring-white" aria-hidden="true">
                                            @if (! $loop->last)
                                                <svg class="h-3 w-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 0 1 0 1.414l-8 8a1 1 0 0 1-1.414 0l-4-4a1 1 0 0 1 1.414-1.414L8 12.586l7.293-7.293a1 1 0 0 1 1.414 0Z" clip-rule="evenodd" /></svg>
                                            @endif
                                        </span>
                                        <p class="text-sm font-bold {{ $loop->last ? 'text-brand-accent-text' : 'text-brand-navy' }}">
                                            {{ str_replace('_', ' ', ucfirst($log->action)) }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-slate-500 num-tabular">{{ $log->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @endif

                    @if ($order->status === \App\Enums\OrderStatus::Completed && $order->assignedVendor)
                        <div class="mt-6 border-t border-border pt-5">
                            @if ($order->review)
                                <x-ui.alert type="success" title="Ulasan Terkirim">
                                    Terima kasih, Anda memberikan nilai <strong class="num-tabular">{{ $order->review->rating }}/5</strong> untuk pesanan ini.
                                </x-ui.alert>
                            @else
                                <h2 class="text-sm font-bold text-brand-navy">Beri Ulasan untuk {{ $order->assignedVendor->business_name }}</h2>
                                <p class="mt-1 text-xs text-ink-muted">Hanya satu ulasan yang dapat dikirim per tiket selesai.</p>
                                <form action="{{ route('tracking.review.store', $order->ticket_code) }}" method="POST" class="mt-4 space-y-4">
                                    @csrf
                                    <input type="hidden" name="phone_last4" value="{{ $verifiedLast4 }}">
                                    <x-ui.select name="rating" label="Penilaian (1–5 Bintang)" required>
                                        <option value="5">5 — Sangat Baik</option>
                                        <option value="4">4 — Baik</option>
                                        <option value="3">3 — Cukup</option>
                                        <option value="2">2 — Kurang</option>
                                        <option value="1">1 — Buruk</option>
                                    </x-ui.select>
                                    <x-ui.textarea name="comment" label="Komentar (Opsional)" rows="3" placeholder="Bagikan pengalaman pengerjaan mitra..." />
                                    <x-ui.button type="submit" variant="accent" size="sm">Kirim Ulasan</x-ui.button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
