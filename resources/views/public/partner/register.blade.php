@extends('layouts.app')

@section('title', 'Gabung Sebagai Mitra Jasa | YaJasa')
@section('meta_description', 'Daftarkan usaha jasa Anda di YaJasa (yajasa.id). Sistem penugasan bergilir adil tanpa perang harga, diverifikasi oleh tim admin.')
@section('wa_message', 'Halo YaJasa, saya pemilik usaha jasa dan ingin berkonsultasi mengenai pendaftaran serta verifikasi mitra di yajasa.id.')

@section('content')
    <section class="border-b border-border bg-surface-subtle">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <x-layout.breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Gabung Mitra'],
            ]" />

            <h1 class="mt-4 text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">Gabung Sebagai Mitra YaJasa</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-ink-secondary sm:text-base">
                Daftarkan usaha jasa Anda. Seluruh pendaftar melalui proses verifikasi admin sebelum tampil di direktori publik dan menerima penugasan bergilir.
            </p>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 py-10 sm:px-6 md:py-14 lg:grid-cols-12 lg:px-8">
            {{-- Informasi Tahap Verifikasi --}}
            <aside class="space-y-6 lg:col-span-4">
                <div>
                    <h2 class="text-lg font-bold text-brand-navy">Tahap Pendaftaran &amp; Kurasi</h2>
                    <ol class="mt-4 space-y-4">
                        <li class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-navy text-xs font-bold text-white num-tabular">1</span>
                            <div>
                                <p class="text-sm font-semibold text-ink">Kirim Profil Usaha</p>
                                <p class="mt-0.5 text-sm text-ink-secondary">Isi nama pemilik, nama bisnis, jumlah tim, kategori keahlian, dan wilayah jangkauan.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-navy text-xs font-bold text-white num-tabular">2</span>
                            <div>
                                <p class="text-sm font-semibold text-ink">Verifikasi Admin</p>
                                <p class="mt-0.5 text-sm text-ink-secondary">Akun berstatus <em>Menunggu Verifikasi</em> hingga tim YaJasa menyetujui kelengkapan data Anda.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-navy text-xs font-bold text-white num-tabular">3</span>
                            <div>
                                <p class="text-sm font-semibold text-ink">Masuk Antrean Rotasi</p>
                                <p class="mt-0.5 text-sm text-ink-secondary">Usaha tampil di direktori publik (tanpa nomor HP pribadi) dan mulai menerima penawaran bergilir.</p>
                            </div>
                        </li>
                    </ol>
                </div>

                <div class="rounded-lg border border-border bg-surface-subtle p-5 text-sm">
                    <h3 class="font-semibold text-brand-navy">Sudah punya akun mitra?</h3>
                    <p class="mt-1 text-ink-secondary">Masuk ke panel mitra untuk memantau status verifikasi atau memperbarui profil.</p>
                    <div class="mt-3">
                        <x-ui.button href="{{ route('mitra.login') }}" variant="outline" size="sm">Masuk Panel Mitra</x-ui.button>
                    </div>
                </div>
            </aside>

            {{-- Form Pendaftaran Mandiri Mitra --}}
            <form action="{{ route('partner.store') }}" method="POST" class="space-y-6 rounded-lg border border-border bg-white p-6 lg:col-span-8">
                @csrf
                <div class="hidden" aria-hidden="true">
                    <label for="partner-website">Jangan diisi</label>
                    <input id="partner-website" type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <fieldset class="space-y-4">
                    <legend class="text-base font-bold text-brand-navy">1. Akun Masuk Panel Mitra</legend>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-ui.input name="name" label="Nama Lengkap Akun" required autocomplete="name" />
                        <x-ui.input name="phone" label="Nomor WhatsApp Aktif" required placeholder="0812xxxxxxxx" inputmode="tel" hint="Hanya untuk admin; tidak ditampilkan di direktori publik." />
                    </div>

                    <x-ui.input name="email" type="email" label="Alamat Email" required autocomplete="email" />

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-ui.input name="password" type="password" label="Kata Sandi" required autocomplete="new-password" hint="Minimal 8 karakter, kombinasi huruf dan angka." />
                        <x-ui.input name="password_confirmation" type="password" label="Konfirmasi Kata Sandi" required autocomplete="new-password" />
                    </div>
                </fieldset>

                <fieldset class="space-y-4 border-t border-border pt-6">
                    <legend class="text-base font-bold text-brand-navy">2. Profil Bisnis &amp; Tim</legend>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-ui.input name="owner_name" label="Nama Pemilik / Penanggung Jawab" required />
                        <x-ui.input name="business_name" label="Nama Bisnis / Usaha" required placeholder="Mis. Rapi Teknik Mandiri" />
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-ui.input name="team_size" type="number" min="1" max="100" :value="1" label="Jumlah Personel / Tim" required class="num-tabular" />
                        <x-ui.input name="service_hours" label="Jam Operasional (Opsional)" placeholder="Senin–Sabtu, 08.00–17.00 WIB" />
                    </div>

                    <x-ui.textarea name="base_address" label="Alamat Basis Usaha" rows="2" required placeholder="Alamat bengkel/kantor/domisili usaha untuk verifikasi admin..." hint="Hanya terlihat oleh tim admin YaJasa." />
                    <x-ui.textarea name="bio" label="Deskripsi Pengalaman & Layanan (Opsional)" rows="3" placeholder="Jelaskan jenis pekerjaan utama yang biasa ditangani..." />
                </fieldset>

                <fieldset class="space-y-4 border-t border-border pt-6">
                    <legend class="text-base font-bold text-brand-navy">3. Kategori Keahlian &amp; Area Layanan</legend>

                    <div class="space-y-2">
                        <span class="block text-sm font-medium text-ink">Kategori Keahlian <span class="text-status-danger">*</span></span>
                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                            @foreach ($categories as $category)
                                <label class="flex items-center gap-2.5 rounded-md border border-border bg-surface-subtle px-3 py-2 text-sm text-ink hover:border-brand-blue/50">
                                    <input
                                        type="checkbox"
                                        name="categories[]"
                                        value="{{ $category->id }}"
                                        @checked(in_array($category->id, (array) old('categories', [])))
                                        class="h-4 w-4 rounded border-border-strong text-brand-blue focus:ring-brand-blue"
                                    >
                                    <span>{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('categories')
                            <p class="text-xs font-medium text-status-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <span class="block text-sm font-medium text-ink">Wilayah Layanan <span class="text-status-danger">*</span></span>
                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                            @foreach ($areas as $area)
                                <label class="flex items-center gap-2.5 rounded-md border border-border bg-surface-subtle px-3 py-2 text-sm text-ink hover:border-brand-blue/50">
                                    <input
                                        type="checkbox"
                                        name="service_areas[]"
                                        value="{{ $area->id }}"
                                        @checked(in_array($area->id, (array) old('service_areas', [])))
                                        class="h-4 w-4 rounded border-border-strong text-brand-blue focus:ring-brand-blue"
                                    >
                                    <span>{{ $area->name }} — {{ $area->city }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('service_areas')
                            <p class="text-xs font-medium text-status-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </fieldset>

                <div class="space-y-2 border-t border-border pt-6">
                    <label class="flex items-start gap-2.5 text-sm text-ink-secondary">
                        <input
                            type="checkbox"
                            name="agreement"
                            value="1"
                            @checked(old('agreement'))
                            required
                            class="mt-0.5 h-4 w-4 rounded border-border-strong text-brand-blue focus:ring-brand-blue"
                        >
                        <span>Saya menyatakan data usaha di atas benar dan bersedia mematuhi aturan penugasan bergilir serta larangan penyalahgunaan kontak pelanggan YaJasa.</span>
                    </label>
                    @error('agreement')
                        <p class="text-xs font-medium text-status-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <x-ui.button type="submit" variant="accent" size="lg">Kirim Pendaftaran Mitra</x-ui.button>
                    <x-ui.button
                        href="{{ 'https://wa.me/'.config('yajasa.brand.whatsapp_number').'?text='.rawurlencode('Halo YaJasa, saya ingin berkonsultasi mengenai pendaftaran mitra di yajasa.id.') }}"
                        variant="outline"
                        size="lg"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Tanya via WhatsApp
                    </x-ui.button>
                </div>
            </form>
        </div>
    </section>
@endsection
