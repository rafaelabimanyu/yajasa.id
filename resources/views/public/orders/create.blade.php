@extends('layouts.app')

@section('title', 'Buat Pesanan Jasa | YaJasa')
@section('meta_description', 'Isi formulir pemesanan jasa di YaJasa dan dapatkan kode tiket untuk memantau proses penugasan mitra secara transparan.')

@section('content')
    <section class="border-b border-slate-200 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <x-layout.breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Pesan Jasa'],
            ]" />
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">Buat Pesanan Jasa</h1>
            <p class="mt-2 max-w-2xl text-sm text-ink-secondary sm:text-base">
                Lengkapi informasi di bawah untuk mendapatkan kode tiket unik. Penugasan mitra dilakukan satu per satu oleh Admin Router YaJasa.
            </p>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 py-10 sm:px-6 md:py-14 lg:grid-cols-12 lg:px-8">
            <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8 lg:col-span-8">
                @csrf
                <div class="hidden" aria-hidden="true">
                    <label for="order-website">Jangan diisi</label>
                    <input id="order-website" type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                @if ($preferredVendorSlug !== '')
                    <input type="hidden" name="preferred_vendor_slug" value="{{ $preferredVendorSlug }}">
                    <x-ui.alert type="info">
                        Preferensi mitra tercatat (<span class="font-semibold">{{ $preferredVendorSlug }}</span>). Penugasan akhir tetap mengikuti ketersediaan dan aturan rotasi YaJasa.
                    </x-ui.alert>
                @endif

                {{-- 1. Layanan & Area --}}
                <fieldset class="space-y-4 rounded-2xl border border-border bg-white p-6 shadow-[var(--shadow-card)]">
                    <legend class="px-2 text-sm font-bold text-brand-navy">1. Layanan &amp; Area</legend>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-ui.select name="category_id" label="Kategori Layanan" required>
                            <option value="">Pilih kategori...</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((int) old('category_id', $selectedCategoryId) === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </x-ui.select>

                        <x-ui.select name="service_area_id" label="Area Layanan" required>
                            <option value="">Pilih wilayah...</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area->id }}" @selected((int) old('service_area_id', $selectedAreaId) === $area->id)>
                                    {{ $area->name }} — {{ $area->city }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <x-ui.input name="preferred_schedule" type="datetime-local" label="Jadwal Kunjungan Pilihan (Opsional)" hint="Kosongkan jika ingin dijadwalkan secepatnya oleh admin." />
                </fieldset>

                {{-- 2. Detail Pekerjaan --}}
                <fieldset class="space-y-4 rounded-2xl border border-border bg-white p-6 shadow-[var(--shadow-card)]">
                    <legend class="px-2 text-sm font-bold text-brand-navy">2. Detail Pekerjaan</legend>
                    <x-ui.textarea name="problem_summary" label="Uraian Pekerjaan / Keluhan" rows="4" required placeholder="Jelaskan kondisi, jenis unit/pekerjaan, dan informasi penting lain..." />

                    <div class="space-y-1.5">
                        <label for="field-evidence" class="block text-sm font-medium text-ink">Foto Keluhan (Opsional)</label>
                        <input
                            id="field-evidence"
                            name="evidence"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            class="block w-full rounded-md border border-border-strong bg-white px-3 py-2 text-sm text-ink file:mr-3 file:rounded file:border-0 file:bg-brand-navy file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white"
                        >
                        <p class="text-xs text-ink-muted">Format JPG, PNG, atau WEBP maksimal 3 MB. Disimpan privat dan tidak dipublikasikan.</p>
                        @error('evidence')
                            <p class="text-xs font-medium text-status-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </fieldset>

                {{-- 3. Data Pemesan --}}
                <fieldset class="space-y-4 rounded-2xl border border-border bg-white p-6 shadow-[var(--shadow-card)]">
                    <legend class="px-2 text-sm font-bold text-brand-navy">3. Data Pemesan</legend>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-ui.input name="customer_name" label="Nama Lengkap" required autocomplete="name" />
                        <x-ui.input name="customer_phone" label="Nomor WhatsApp Aktif" required placeholder="0812xxxxxxxx" inputmode="tel" hint="Disamarkan sebelum mitra menerima penugasan." />
                    </div>

                    <x-ui.input name="customer_email" type="email" label="Email (Opsional)" autocomplete="email" />
                    <x-ui.textarea name="address_detail" label="Alamat Lengkap Lokasi" rows="3" required placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan..." />
                    <x-ui.input name="address_landmark" label="Patokan Umum (Opsional)" placeholder="Mis. Dekat sekolah atau minimarket" hint="Hanya patokan umum yang tampil saat penawaran awal ke mitra." />
                </fieldset>

                <div class="flex flex-wrap items-center gap-3">
                    <x-ui.button type="submit" variant="accent" size="lg">
                        Buat Tiket Pesanan
                    </x-ui.button>
                    <a href="{{ route('tracking.index') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-blue-dark">
                        Sudah punya tiket? Lacak di sini
                    </a>
                </div>
            </form>

            <aside class="space-y-5 lg:col-span-4">
                <div class="rounded-2xl border border-border bg-surface-subtle p-6">
                    <h2 class="text-base font-bold text-brand-navy">Yang Terjadi Setelah Submit</h2>
                    <ol class="mt-4 space-y-3 text-sm text-ink-secondary">
                        <li class="flex gap-2.5"><span class="font-bold text-brand-accent-text num-tabular">01</span><span>Sistem membuat kode tiket unik <code class="font-mono text-xs font-semibold text-brand-navy">YJ-YYYYMMDD-XXXX</code>.</span></li>
                        <li class="flex gap-2.5"><span class="font-bold text-brand-accent-text num-tabular">02</span><span>Admin Router menugaskan satu mitra sesuai giliran.</span></li>
                        <li class="flex gap-2.5"><span class="font-bold text-brand-accent-text num-tabular">03</span><span>Pantau progres kapan saja di halaman <strong>Lacak Tiket</strong>.</span></li>
                    </ol>
                </div>

                <div class="rounded-lg border border-border bg-white p-6">
                    <h3 class="text-sm font-semibold text-brand-navy">Privasi &amp; Keamanan</h3>
                    <p class="mt-1.5 text-sm text-ink-secondary">
                        Nomor WhatsApp dan alamat lengkap Anda disamarkan saat penawaran awal dan hanya dibuka untuk mitra yang menerima pesanan.
                    </p>
                </div>
            </aside>
        </div>
    </section>
@endsection
