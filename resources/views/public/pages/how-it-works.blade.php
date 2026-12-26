@extends('layouts.app')

@section('title', 'Cara Kerja Pemesanan & Penugasan | YaJasa')
@section('meta_description', 'Pelajari alur pemesanan, sistem rotasi satu mitra, penyamaran kontak sebelum deal, dan pelacakan tiket di YaJasa.')

@section('content')
    <section class="border-b border-slate-200 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <x-layout.breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Cara Kerja'],
            ]" />
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">Cara Kerja YaJasa</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-ink-secondary sm:text-base">
                Mekanisme transparan bagi pelanggan maupun mitra usaha jasa agar setiap penugasan tertib, adil, dan dapat dilacak.
            </p>
        </div>
    </section>

    <section class="border-b border-border bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 py-12 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div>
                <h2 class="text-xl font-bold text-brand-navy">Untuk Pelanggan</h2>
                <ol class="mt-6 space-y-5 border-l-2 border-brand-navy pl-5">
                    <li>
                        <h3 class="text-base font-semibold text-brand-navy">1. Buat Tiket Pesanan</h3>
                        <p class="mt-1 text-sm text-ink-secondary">Isi kategori, lokasi, uraian keluhan, dan jadwal pilihan di halaman Pesan Jasa. Anda langsung memperoleh kode tiket unik.</p>
                    </li>
                    <li>
                        <h3 class="text-base font-semibold text-brand-navy">2. Penugasan Satu Mitra Tunggal</h3>
                        <p class="mt-1 text-sm text-ink-secondary">Pesanan tidak disebarkan ke banyak penyedia sekaligus. Admin menawarkan tiket ke satu mitra sesuai urutan giliran.</p>
                    </li>
                    <li>
                        <h3 class="text-base font-semibold text-brand-navy">3. Konfirmasi &amp; Pelaksanaan</h3>
                        <p class="mt-1 text-sm text-ink-secondary">Setelah mitra menerima penugasan, kontak terbuka hanya untuk mitra tersebut guna menyepakati kedatangan dan biaya.</p>
                    </li>
                    <li>
                        <h3 class="text-base font-semibold text-brand-navy">4. Selesai &amp; Ulasan</h3>
                        <p class="mt-1 text-sm text-ink-secondary">Lacak status sampai selesai lalu sampaikan penilaian untuk menjaga kualitas jaringan mitra.</p>
                    </li>
                </ol>
            </div>

            <div>
                <h2 class="text-xl font-bold text-brand-navy">Untuk Mitra Jasa</h2>
                <ol class="mt-6 space-y-5 border-l-2 border-brand-blue pl-5">
                    <li>
                        <h3 class="text-base font-semibold text-brand-navy">1. Daftar &amp; Kurasi</h3>
                        <p class="mt-1 text-sm text-ink-secondary">Lengkapi profil usaha, kategori keahlian, jumlah personel/tim, dan area jangkauan untuk diverifikasi admin.</p>
                    </li>
                    <li>
                        <h3 class="text-base font-semibold text-brand-navy">2. Terima Penawaran Giliran</h3>
                        <p class="mt-1 text-sm text-ink-secondary">Penawaran dikirim ke satu mitra dengan batas waktu respons {{ config('yajasa.routing.offer_timeout_minutes') }} menit.</p>
                    </li>
                    <li>
                        <h3 class="text-base font-semibold text-brand-navy">3. Putuskan Terima atau Tolak</h3>
                        <p class="mt-1 text-sm text-ink-secondary">Jika sedang penuh, mitra cukup menolak dengan alasan singkat agar tiket segera dialihkan ke giliran berikutnya.</p>
                    </li>
                    <li>
                        <h3 class="text-base font-semibold text-brand-navy">4. Perbarui Status Pekerjaan</h3>
                        <p class="mt-1 text-sm text-ink-secondary">Tandai progres pengerjaan hingga selesai agar rekam jejak dan rating usaha Anda terus terbangun.</p>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    <section class="bg-surface-subtle">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h2 class="text-xl font-bold text-brand-navy">Transparansi Data Sebelum &amp; Sesudah Diterima</h2>
            <div class="mt-6 overflow-x-auto rounded-2xl border border-border bg-white shadow-[var(--shadow-card)]">
                <table class="min-w-full divide-y divide-border text-left text-sm">
                    <thead class="bg-surface-subtle text-xs font-semibold uppercase tracking-wider text-ink-muted">
                        <tr>
                            <th scope="col" class="px-5 py-3">Informasi</th>
                            <th scope="col" class="px-5 py-3">Saat Ditawarkan</th>
                            <th scope="col" class="px-5 py-3">Setelah Mitra Menerima</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr>
                            <td class="px-5 py-3.5 font-medium text-ink">Nama Pelanggan</td>
                            <td class="px-5 py-3.5 text-ink-secondary">Disamarkan (inisial)</td>
                            <td class="px-5 py-3.5 text-ink">Nama lengkap (khusus mitra penerima)</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3.5 font-medium text-ink">Nomor Telepon / WA</td>
                            <td class="px-5 py-3.5 text-ink-secondary">Disamarkan</td>
                            <td class="px-5 py-3.5 text-ink">Terbuka &amp; tercatat di log audit</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3.5 font-medium text-ink">Alamat Lokasi</td>
                            <td class="px-5 py-3.5 text-ink-secondary">Hanya wilayah &amp; patokan umum</td>
                            <td class="px-5 py-3.5 text-ink">Alamat detail kunjungan</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <x-ui.button href="{{ route('orders.create') }}" variant="accent">Pesan Jasa Sekarang</x-ui.button>
                <x-ui.button href="{{ route('partner.register') }}" variant="outline">Gabung Sebagai Mitra</x-ui.button>
            </div>
        </div>
    </section>
@endsection
