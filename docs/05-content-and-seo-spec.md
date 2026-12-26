# 05 — Panduan Copywriting, SEO, Direktori Mitra & Template WhatsApp

Dokumen ini mengatur gaya bahasa, metadata SEO (`meta`, OpenGraph, JSON-LD), format tampilan direktori mitra, serta template pesan WhatsApp resmi **YaJasa (`yajasa.id`)**.

---

## 1. Aturan Identitas & Gaya Bahasa (Copywriting)

### Nada Bicara
- **Lugas, transaksional, dan dapat dipercaya.** Langsung sebutkan layanan, area, proses, dan langkah berikutnya.
- **Bahasa Indonesia natural & sopan** — hindari campur aduk bahasa Inggris pemasaran yang berlebihan (seperti *seamless*, *unlock your potential*, *world-class solution*).
- **Jujur & faktual** — jangan menulis klaim tanpa bukti (*"#1 di Indonesia"*, *"10.000+ pelanggan puas"* jika datanya belum ada di database).

### Kepatuhan Brand (Wajib)
- Selalu gunakan nama **YaJasa** atau **yajasa.id**.
- Alamat resmi: **Jalan Waru No. 69, Cilangkap, Cipayung, Jakarta Timur**.
- Telepon / WhatsApp resmi: **0812-9205-9125**.
- **Dilarang keras** menyebut grup, PT, maupun merek lain apa pun di seluruh salinan UI, *footer*, meta tag, OpenGraph, JSON-LD, FAQ, syarat ketentuan, dan template pesan WhatsApp. (Lihat *denylist* internal di [`AGENTS.md`](../AGENTS.md).)

### Contoh Copy: Hindari vs Gunakan
| Konteks | ❌ Hindari (Slop / Generik) | ✅ Gunakan (Lugas YaJasa) |
| --- | --- | --- |
| H1 Beranda | *"Solusi Inovatif Masa Depan untuk Segala Kebutuhan Anda"* | *"Pesan Jasa Lokal Terverifikasi, Cepat dan Terpantau"* |
| Subjudul Hero | *"Rasakan pengalaman seamless bersama ekosistem tepercaya kami"* | *"Pilih kategori dan area layanan Anda. YaJasa menugaskan satu mitra sesuai giliran agar komunikasi rapi dan harga jelas."* |
| CTA Utama | *"Mulai Perjalanan Anda"* | *"Pesan Jasa Sekarang"* |
| Empty State Mitra | *"Oops! Nothing here yet."* | *"Belum ada mitra aktif untuk kombinasi kategori dan area ini. Ajukan pesanan agar admin membantu mencarikan mitra."* |
| Klaim Keamanan | *"100% Aman Tanpa Risiko"* | *"Kontak pelanggan disamarkan hingga mitra menerima penugasan. Setiap perubahan status tercatat di log pesanan."* |

---

## 2. Struktur Meta Tag & OpenGraph per Halaman

Seluruh halaman publik memakai partial/slot `@section('meta')` di `layouts/app.blade.php` dengan aturan:
- `<title>`: maks ~60 karakter, selalu diakhiri `| YaJasa` (kecuali beranda).
- `<meta name="description">`: 130–155 karakter, informatif dan mengandung kata kunci lokal/layanan.
- `<link rel="canonical">`: URL bersih tanpa query string filter sementara.
- **Halaman private / auth** (`/mitra/login`, `/mitra/dashboard`, `/admin/*`, `/lacak` hasil pencarian): wajib `<meta name="robots" content="noindex, nofollow">`.

| Halaman | Pola `<title>` | Pola `<meta name="description">` | Robots |
| --- | --- | --- | --- |
| `/` | `YaJasa (yajasa.id) — Pesan & Direktori Jasa Lokal Terverifikasi` | `Temukan dan pesan mitra jasa lokal terverifikasi melalui YaJasa. Proses rotasi satu mitra, pelacakan tiket transparan, dan layanan cepat.` | `index, follow` |
| `/kategori` | `Kategori Layanan Jasa \| YaJasa` | `Jelajahi seluruh kategori jasa aktif di YaJasa beserta jumlah mitra terverifikasi yang siap menangani kebutuhan rumah dan usaha Anda.` | `index, follow` |
| `/kategori/{slug}` | `Jasa {Nama Kategori} Terverifikasi \| YaJasa` | `Pesan jasa {Nama Kategori} melalui YaJasa. {Ringkasan singkat kategori} Tersedia {X} mitra aktif siap ditugaskan.` | `index, follow` |
| `/mitra` | `Direktori Mitra Aktif \| YaJasa` | `Daftar {X} usaha mitra terverifikasi dengan total {Y} personel/tim di jaringan YaJasa. Filter berdasarkan kategori dan wilayah.` | `index, follow` |
| `/mitra/{slug}` | `{Nama Bisnis} — Mitra {Kategori Utama} \| YaJasa` | `Profil mitra terverifikasi {Nama Bisnis} ({Nama Pemilik}) di {Area}. Tim {team_size} personel, rating {rating_avg}/5 dari {rating_count} ulasan.` | `index, follow` |
| `/gabung-mitra` | `Gabung Sebagai Mitra Jasa \| YaJasa` | `Daftarkan usaha jasa Anda di YaJasa (yajasa.id). Sistem penugasan bergilir adil tanpa perang harga, diverifikasi oleh tim admin.` | `index, follow` |
| `/cara-kerja` | `Cara Kerja Pemesanan & Penugasan \| YaJasa` | `Pelajari alur pemesanan, sistem rotasi satu mitra, penyamaran kontak sebelum deal, dan pelacakan tiket di YaJasa.` | `index, follow` |
| `/tentang-kami` | `Tentang YaJasa \| yajasa.id` | `YaJasa adalah platform direktori dan penghubung jasa lokal mandiri yang berlokasi di Cilangkap, Cipayung, Jakarta Timur.` | `index, follow` |
| `/bantuan` | `Bantuan & Tanya Jawab (FAQ) \| YaJasa` | `Jawaban atas pertanyaan umum pelanggan dan mitra mengenai pemesanan, estimasi biaya, pelacakan tiket, dan verifikasi di YaJasa.` | `index, follow` |
| `/kontak` | `Kontak Resmi YaJasa \| yajasa.id` | `Hubungi YaJasa melalui WhatsApp 0812-9205-9125 atau kunjungi Jalan Waru No. 69, Cilangkap, Cipayung, Jakarta Timur.` | `index, follow` |
| `/pesan` | `Buat Pesanan Jasa \| YaJasa` | `Isi formulir pemesanan jasa di YaJasa dan dapatkan kode tiket untuk memantau proses penugasan mitra secara transparan.` | `index, follow` |
| `/lacak` | `Lacak Status Tiket \| YaJasa` | `Masukkan kode tiket dan 4 digit terakhir nomor telepon untuk memantau status pesanan jasa Anda di YaJasa.` | `noindex, follow` |

### Snippet OpenGraph Default (`layouts/app.blade.php`)
```blade
<title>@yield('title', 'YaJasa (yajasa.id) — Direktori & Pemesanan Jasa Lokal')</title>
<meta name="description" content="@yield('meta_description', 'Temukan dan pesan mitra jasa lokal terverifikasi melalui YaJasa.')">
<link rel="canonical" href="@yield('canonical', url()->current())">
<meta name="robots" content="@yield('meta_robots', 'index, follow')">

<meta property="og:site_name" content="YaJasa">
<meta property="og:locale" content="id_ID">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:title" content="@yield('title', 'YaJasa — Direktori & Pemesanan Jasa Lokal')">
<meta property="og:description" content="@yield('meta_description', 'Temukan dan pesan mitra jasa lokal terverifikasi melalui YaJasa.')">
<meta property="og:url" content="@yield('canonical', url()->current())">
<meta property="og:image" content="@yield('og_image', asset('images/og-yajasa.png'))">
<meta name="twitter:card" content="summary_large_image">
```

---

## 3. Struktur JSON-LD (Structured Data)

Gunakan hanya schema yang faktual dan sesuai konten halaman (tanpa *rating* palsu!).

### A. `Organization` / `LocalBusiness` (Halaman `/` & `/kontak`)
```json
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "YaJasa",
  "url": "https://yajasa.id",
  "logo": "https://yajasa.id/images/logo-yajasa.png",
  "telephone": "+62-812-9205-9125",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Jalan Waru No. 69, Cilangkap, Cipayung",
    "addressLocality": "Jakarta Timur",
    "addressRegion": "DKI Jakarta",
    "addressCountry": "ID"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+62-812-9205-9125",
    "contactType": "customer service",
    "areaServed": "ID",
    "availableLanguage": "Indonesian"
  }
}
```

### B. `BreadcrumbList` (Halaman `/kategori/{slug}`, `/mitra/{slug}`, `/cara-kerja`, dll.)
Selalu selaraskan item breadcrumb dengan `<x-layout.breadcrumb>` yang terlihat pengguna.

### C. `FAQPage` (Halaman `/bantuan`)
Hanya tampilkan pasangan tanya-jawab yang benar-benar dirender pada halaman `/bantuan`.

### D. `Service` (Halaman `/kategori/{slug}`)
Cantumkan `name`, `serviceType`, `provider` (YaJasa), dan `areaServed` dari daftar `service_areas` yang memiliki mitra aktif di kategori tersebut. **Jangan** menampilkan `AggregateRating` sebelum ada ulasan terbit nyata (`rating_count > 0`).

---

## 4. Format Direktori Mitra (Transparan & Anti-Bypass)

Pada halaman `/mitra` dan cuplikan beranda `/`, tampilkan informasi ringkas yang menjawab kebutuhan pelanggan tanpa membocorkan nomor pribadi mitra:

1. **Bar Ringkasan Jumlah Mitra Aktif (di atas tabel/daftar):**
   - Format baku: *"Menampilkan **{total_vendors}** usaha mitra terverifikasi · **{total_team_members}** total personel/tim aktif."*
   - Semua angka menggunakan `tabular-nums` dan dihitung dari kueri database (`verification_status = 'verified'`).
   - Jika memakai data *seed* saat pengembangan, tampilkan penanda kecil `[DATA SEED]` selama `is_demo = true`.
2. **Kolom Wajib per Baris Direktori (`<x-vendor.directory-row>`):**
   - **Nama Bisnis & Pemilik:** Mis. `Rapi Jaya Teknik` *(baris kedua kecil: `Pemilik: Hendra Pratama`)*
   - **Kategori Layanan:** Maks 2 *badge* + `+N lainnya`
   - **Wilayah Layanan:** Kota/area utama + `+N area`
   - **Jumlah Mitra / Tim:** Mis. `4 orang` (`tabular-nums`)
   - **Rating & Selesai:** Mis. `4,8 (19 ulasan) · 27 selesai` — atau `Mitra baru` jika `rating_count = 0`
   - **Status:** `<x-vendor.verification-badge>` (`Terverifikasi`)
   - **Aksi:** Tautan `Lihat Profil` (`/mitra/{slug}`)
3. **Yang Sengaja Disembunyikan dari Publik:** Nomor telepon/WhatsApp pribadi mitra, alamat lengkap basis usaha (`base_address`), email, serta catatan verifikasi internal.

---

## 5. Template Pesan WhatsApp Resmi (`0812-9205-9125`)

Semua tautan WA memakai format `https://wa.me/6281292059125?text={rawurlencode($pesan)}` dan **selalu** di-encode melalui `rawurlencode()` agar karakter spasi, baris baru, dan tanda baca valid.

### A. Tombol WA Melayang — Umum (Beranda / Informasi)
```text
Halo YaJasa, saya ingin bertanya tentang layanan jasa yang tersedia di yajasa.id.
```

### B. Dari Halaman Kategori (`/kategori/{slug}`)
```text
Halo YaJasa, saya membutuhkan jasa {Nama Kategori} di area {Area jika dipilih}. Mohon informasi ketersediaan mitra dan estimasinya.
```

### C. Konfirmasi Setelah Buat Tiket (`/lacak?ticket=YJ-...`)
```text
Halo YaJasa, saya sudah membuat pesanan melalui yajasa.id.
Kode Tiket: {ticket_code}
Kategori: {Nama Kategori}
Area: {Nama Area}
Mohon dibantu proses penugasan mitranya. Terima kasih.
```

### D. Bantuan Kendala Tiket (`/lacak` / `/bantuan`)
```text
Halo YaJasa, saya membutuhkan bantuan terkait pesanan dengan Kode Tiket {ticket_code}. Kendala saya: {ringkasan}.
```

### E. Pertanyaan Pendaftaran Mitra (`/gabung-mitra`)
```text
Halo YaJasa, saya pemilik usaha {Nama Bisnis} dan ingin berkonsultasi mengenai pendaftaran serta verifikasi mitra di yajasa.id.
```
