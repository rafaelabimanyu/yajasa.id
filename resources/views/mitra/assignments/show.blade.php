@extends('layouts.mitra')

@section('title', 'Penugasan '.$order->ticket_code)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('mitra.dashboard') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-blue-dark">&larr; Kembali ke Dashboard</a>
        <div class="flex items-center gap-2">
            <x-ui.badge :tone="$assignment->status->badgeTone()">Penawaran: {{ $assignment->status->label() }}</x-ui.badge>
            <x-order.status-badge :status="$order->status" />
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <section class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-[var(--shadow-card)] lg:col-span-7">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border pb-4">
                <x-order.ticket-code :code="$order->ticket_code" />
                @if ($assignment->status === \App\Enums\AssignmentStatus::Offered)
                    <span class="rounded border border-[#FED7AA] bg-brand-accent-soft px-2.5 py-1 text-xs font-bold text-brand-accent-text num-tabular" data-countdown="{{ $assignment->expires_at->toIso8601String() }}">
                        Batas {{ $assignment->expires_at->translatedFormat('H:i') }} WIB
                    </span>
                @endif
            </div>

            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-ink-muted">Kategori Layanan</dt>
                    <dd class="mt-0.5 font-semibold text-ink">{{ $order->category?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-ink-muted">Wilayah</dt>
                    <dd class="mt-0.5 font-semibold text-ink">{{ $order->serviceArea?->name ?? '-' }}, {{ $order->serviceArea?->city ?? '' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium text-ink-muted">Uraian Pekerjaan</dt>
                    <dd class="mt-0.5 whitespace-pre-line text-ink-secondary">{{ $order->problem_summary }}</dd>
                </div>
                @if ($canViewEvidence)
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium text-ink-muted">Foto Bukti (Disk Privat)</dt>
                        <dd class="mt-1">
                            <a href="{{ route('mitra.assignments.evidence', $assignment) }}" target="_blank" class="font-semibold text-brand-blue hover:text-brand-blue-dark">
                                Buka Bukti Foto &nearr;
                            </a>
                        </dd>
                    </div>
                @endif
            </dl>

            {{-- Panel Kontak Pelanggan (Tersamarkan sebelum accepted) --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-brand-navy">Informasi Kontak Pelanggan</h2>
                    @if ($customerView['is_unmasked'])
                        <x-ui.badge tone="success">Kontak Terbuka</x-ui.badge>
                    @else
                        <x-ui.badge tone="warning">Disamarkan</x-ui.badge>
                    @endif
                </div>

                <dl class="mt-4 grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium text-ink-muted">Nama</dt>
                        <dd class="mt-0.5 font-semibold text-ink">{{ $customerView['name'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-ink-muted">WhatsApp / Telepon</dt>
                        <dd class="mt-0.5 font-semibold text-ink num-tabular">{{ $customerView['phone'] }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium text-ink-muted">Lokasi</dt>
                        @if ($customerView['is_unmasked'] && $customerView['address_detail'] !== null)
                            <dd class="mt-0.5 text-ink">{{ $customerView['address_detail'] }}</dd>
                        @else
                            <dd class="mt-0.5 text-ink-secondary">
                                {{ $order->serviceArea?->name ?? '' }}
                                @if ($customerView['address_landmark'])
                                    &mdash; Patokan: {{ $customerView['address_landmark'] }}
                                @endif
                                <span class="mt-1 block text-xs text-ink-muted">Alamat lengkap terbuka setelah Anda menerima penugasan ini.</span>
                            </dd>
                        @endif
                    </div>
                </dl>
            </div>
        </section>

        <aside class="space-y-5 lg:col-span-5">
            @if ($canRespond)
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[var(--shadow-card)]">
                    <h2 class="text-base font-bold text-brand-navy">Respons Penawaran</h2>
                    <p class="mt-1 text-xs text-ink-secondary">Terima untuk membuka kontak pelanggan, atau tolak dengan alasan singkat agar tiket dialihkan ke giliran berikutnya.</p>

                    <form action="{{ route('mitra.assignments.accept', $assignment) }}" method="POST" class="mt-4">
                        @csrf
                        <x-ui.button type="submit" variant="accent" class="w-full">Terima Penugasan</x-ui.button>
                    </form>

                    <form action="{{ route('mitra.assignments.reject', $assignment) }}" method="POST" class="mt-5 space-y-3 border-t border-border pt-5">
                        @csrf
                        <x-ui.textarea name="reject_reason" label="Alasan Menolak" rows="2" required placeholder="Mis. Jadwal tim penuh hari ini..." />
                        <x-ui.button type="submit" variant="outline" size="sm" class="w-full border-status-danger text-status-danger hover:bg-status-danger-bg">
                            Tolak Penawaran
                        </x-ui.button>
                    </form>
                </section>
            @endif

            @if ($canUpdateWork)
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[var(--shadow-card)]">
                    <h2 class="text-base font-bold text-brand-navy">Perbarui Status Pekerjaan</h2>
                    <form action="{{ route('mitra.assignments.update-status', $assignment) }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                        @csrf
                        @method('PATCH')

                        <x-ui.select name="status" label="Status Berikutnya" required>
                            @if ($order->status === \App\Enums\OrderStatus::Accepted)
                                <option value="in_progress">Sedang Dikerjakan</option>
                            @elseif ($order->status === \App\Enums\OrderStatus::InProgress)
                                <option value="completed">Selesai</option>
                            @endif
                        </x-ui.select>

                        @if ($order->status === \App\Enums\OrderStatus::InProgress)
                            <x-ui.input name="final_price" type="number" min="0" label="Nominal Akhir (Rp, Opsional)" class="num-tabular" placeholder="150000" />
                            <div class="space-y-1.5">
                                <label for="field-evidence" class="block text-sm font-medium text-ink">Unggah Bukti Selesai (Opsional)</label>
                                <input id="field-evidence" name="evidence" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-md border border-border-strong bg-white px-3 py-2 text-xs text-ink">
                            </div>
                        @endif

                        <x-ui.textarea name="note" label="Catatan Singkat (Opsional)" rows="2" />
                        <x-ui.button type="submit" variant="navy" class="w-full">Simpan Status</x-ui.button>
                    </form>
                </section>
            @endif
        </aside>
    </div>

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
