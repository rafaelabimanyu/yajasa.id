@extends('layouts.mitra')

@section('title', 'Profil Usaha Mitra')

@section('content')
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-navy">Profil Usaha</h1>
            <p class="mt-1 text-sm text-ink-secondary">Perbarui data usaha, kategori keahlian, dan wilayah layanan Anda.</p>
        </div>
        <x-vendor.verification-badge :status="$vendor->verification_status" />
    </div>

    <form action="{{ route('mitra.profile.update') }}" method="POST" class="mt-6 space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-[var(--shadow-card)] sm:p-7">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.input name="owner_name" :value="$vendor->owner_name" label="Nama Pemilik" required />
            <x-ui.input name="business_name" :value="$vendor->business_name" label="Nama Bisnis / Usaha" required />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <x-ui.input name="phone" :value="$user->phone" label="Nomor WhatsApp (Privat)" required inputmode="tel" hint="Tidak ditampilkan ke publik." />
            <x-ui.input name="team_size" type="number" min="1" max="100" :value="$vendor->team_size" label="Jumlah Personel / Tim" required class="num-tabular" />
            <x-ui.input name="service_hours" :value="$vendor->service_hours" label="Jam Operasional" />
        </div>

        <x-ui.textarea name="base_address" :value="$vendor->base_address" label="Alamat Basis Usaha (Privat)" rows="2" required />
        <x-ui.textarea name="bio" :value="$vendor->bio" label="Deskripsi Layanan" rows="3" />

        @if ($vendor->verification_status === \App\Enums\VerificationStatus::Verified)
            <label class="flex items-center gap-2.5 rounded-md border border-border bg-surface-subtle p-3.5 text-sm text-ink">
                <input type="hidden" name="is_available" value="0">
                <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $vendor->is_available)) class="h-4 w-4 rounded border-border-strong text-brand-blue">
                <span><strong>Siap Menerima Penugasan</strong> — centang agar masuk antrean rotasi pesanan baru.</span>
            </label>
        @else
            <p class="rounded-md border border-border bg-surface-subtle px-3.5 py-2.5 text-xs text-ink-muted">
                Status ketersediaan terima tugas hanya dapat diubah setelah akun berstatus <strong>Terverifikasi</strong> oleh admin.
            </p>
        @endif

        <div class="grid grid-cols-1 gap-6 border-t border-border pt-6 md:grid-cols-2">
            <div class="space-y-2">
                <span class="block text-sm font-medium text-ink">Kategori Keahlian</span>
                <div class="space-y-1.5">
                    @php $selectedCats = (array) old('categories', $vendor->categories->pluck('id')->all()); @endphp
                    @foreach ($categories as $category)
                        <label class="flex items-center gap-2 text-sm text-ink-secondary">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}" @checked(in_array($category->id, $selectedCats)) class="h-4 w-4 rounded border-border-strong text-brand-blue">
                            <span>{{ $category->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('categories')
                    <p class="text-xs font-medium text-status-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <span class="block text-sm font-medium text-ink">Wilayah Layanan</span>
                <div class="space-y-1.5">
                    @php $selectedAreas = (array) old('service_areas', $vendor->serviceAreas->pluck('id')->all()); @endphp
                    @foreach ($areas as $area)
                        <label class="flex items-center gap-2 text-sm text-ink-secondary">
                            <input type="checkbox" name="service_areas[]" value="{{ $area->id }}" @checked(in_array($area->id, $selectedAreas)) class="h-4 w-4 rounded border-border-strong text-brand-blue">
                            <span>{{ $area->name }} — {{ $area->city }}</span>
                        </label>
                    @endforeach
                </div>
                @error('service_areas')
                    <p class="text-xs font-medium text-status-danger">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button type="submit" variant="accent">Simpan Perubahan</x-ui.button>
            <x-ui.button href="{{ route('mitra.dashboard') }}" variant="outline">Kembali</x-ui.button>
        </div>
    </form>
@endsection
