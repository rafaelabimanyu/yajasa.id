@extends('layouts.admin')

@section('title', 'Kurasi '.$vendor->business_name)

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.vendors.index') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-blue-dark">&larr; Kembali ke Daftar Mitra</a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <section class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-[var(--shadow-card)] lg:col-span-7">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-border pb-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-brand-navy">{{ $vendor->business_name }}</h1>
                    <p class="mt-0.5 text-sm text-ink-secondary">Pemilik: <strong class="text-ink">{{ $vendor->owner_name }}</strong></p>
                </div>
                <x-vendor.verification-badge :status="$vendor->verification_status" />
            </div>

            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-ink-muted">Email Akun</dt>
                    <dd class="mt-0.5 text-ink">{{ $vendor->user?->email ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-ink-muted">WhatsApp (Privat Admin)</dt>
                    <dd class="mt-0.5 font-semibold text-ink num-tabular">{{ $vendor->user?->phone ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-ink-muted">Jumlah Personel / Tim</dt>
                    <dd class="mt-0.5 font-semibold text-ink num-tabular">{{ $vendor->team_size }} orang</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-ink-muted">Ketersediaan Tugas</dt>
                    <dd class="mt-0.5 text-ink">{{ $vendor->is_available ? 'Aktif / Siap' : 'Nonaktif' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium text-ink-muted">Alamat Basis Usaha (Privat Admin)</dt>
                    <dd class="mt-0.5 text-ink">{{ $vendor->base_address }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium text-ink-muted">Kategori Keahlian</dt>
                    <dd class="mt-1 flex flex-wrap gap-1.5">
                        @foreach ($vendor->categories as $category)
                            <span class="rounded border border-border bg-surface-subtle px-2 py-0.5 text-xs font-medium text-ink">{{ $category->name }}</span>
                        @endforeach
                    </dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium text-ink-muted">Wilayah Layanan</dt>
                    <dd class="mt-1 flex flex-wrap gap-1.5">
                        @foreach ($vendor->serviceAreas as $area)
                            <span class="rounded border border-border bg-surface-subtle px-2 py-0.5 text-xs font-medium text-ink">{{ $area->name }}, {{ $area->city }}</span>
                        @endforeach
                    </dd>
                </div>
            </dl>
        </section>

        <aside class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[var(--shadow-card)] lg:col-span-5">
            <h2 class="text-base font-bold text-brand-navy">Keputusan Kurasi</h2>
            <p class="mt-1 text-xs text-ink-muted">Catatan alasan wajib diisi jika menolak atau menangguhkan mitra.</p>

            @if ($vendor->verified_at && $vendor->verifier)
                <p class="mt-3 rounded border border-border bg-surface-subtle px-3 py-2 text-xs text-ink-secondary">
                    Terakhir diverifikasi oleh <strong>{{ $vendor->verifier->name }}</strong> pada <span class="num-tabular">{{ $vendor->verified_at->translatedFormat('d M Y, H:i') }} WIB</span>.
                </p>
            @endif

            <form action="{{ route('admin.vendors.verify', $vendor) }}" method="POST" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <x-ui.select name="verification_status" label="Status Baru" required>
                    <option value="verified" @selected(old('verification_status', $vendor->verification_status?->value) === 'verified')>Terverifikasi (Setujui / Aktifkan)</option>
                    <option value="rejected" @selected(old('verification_status', $vendor->verification_status?->value) === 'rejected')>Ditolak</option>
                    <option value="suspended" @selected(old('verification_status', $vendor->verification_status?->value) === 'suspended')>Ditangguhkan</option>
                </x-ui.select>

                <x-ui.textarea
                    name="verification_note"
                    :value="$vendor->verification_note"
                    label="Catatan Verifikasi / Alasan"
                    rows="4"
                    placeholder="Wajib diisi saat menolak atau menangguhkan mitra..."
                />

                <x-ui.button type="submit" variant="accent" class="w-full">Simpan Keputusan Kurasi</x-ui.button>
            </form>
        </aside>
    </div>
@endsection
