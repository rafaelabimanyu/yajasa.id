# 01 — Design System & Konsistensi Visual YaJasa (`yajasa.id`)

Dokumen ini menjadi acuan tunggal (*single source of truth*) untuk warna, tipografi, *spacing*, komponen inti, *states*, dan larangan visual pada **YaJasa (`yajasa.id`)**.

> **Catatan Stack:** Repository menggunakan **Tailwind CSS v4** (`@tailwindcss/vite`). Semua token didefinisikan langsung di `resources/css/app.css` melalui blok `@theme` (tanpa file `tailwind.config.js`).

---

## 1. Token Warna & Aturan Kontras

### Palet Brand Resmi
| Peran | Nama Token | Hex | Kegunaan Utama |
| --- | --- | --- | --- |
| Primary Navy | `--color-brand-navy` | `#0A2E63` | Header gelap opsional, *footer*, judul utama, tombol sekunder gelap, *brand mark* |
| Primary Navy Hover | `--color-brand-navy-dark` | `#072149` | State `:hover` / `:active` tombol navy |
| Secondary Blue | `--color-brand-blue` | `#0F4C9C` | Tautan aktif, tombol primer alternatif, aksen ikon informasi, *focus ring* |
| Secondary Blue Hover | `--color-brand-blue-dark` | `#0C3D7D` | State `:hover` tautan / tombol biru |
| Secondary Blue Soft | `--color-brand-blue-soft` | `#EFF6FF` | Latar *callout* informasi, *badge* status `offered`/info, sorotan baris |
| Accent Orange | `--color-brand-accent` | `#F57C00` | Garis aksen, ikon, sorotan kata pada judul besar |
| Accent Orange Button | `--color-brand-accent-btn` | `#EA580C` | Latar tombol CTA utama dengan teks putih bersih (`text-white`) |
| Accent Orange Button Hover | `--color-brand-accent-btn-hover` | `#D95B00` | State `:hover` tombol CTA oranye |
| Accent Orange Text | `--color-brand-accent-text` | `#C2410C` | Teks *eyebrow* & aksen oranye di atas latar putih |
| Accent Orange Soft | `--color-brand-accent-soft` | `#FFF4E8` | Latar *highlight* halus untuk *badge* / ikon |

### Permukaan & Netral (Light-Dominant)
| Peran | Nama Token | Hex | Kegunaan |
| --- | --- | --- | --- |
| Surface Primary | `--color-surface` | `#FFFFFF` | Latar halaman utama, *panel* formulir, tabel, *header* sticky |
| Surface Subtle | `--color-surface-subtle` | `#F8FAFC` | Latar *section* selang-seling, header tabel, area filter |
| Surface Muted | `--color-surface-muted` | `#F1F5F9` | *Skeleton loading*, *input disabled*, *badge* netral |
| Border Default | `--color-border` | `#E2E8F0` | Garis pemisah *section*, tepi input, garis baris tabel |
| Border Strong | `--color-border-strong` | `#CBD5E1` | Tepi input saat *hover*, pemisah blok penting |
| Text Primary | `--color-ink` | `#0F172A` | Judul, isi utama, angka metrik, kode tiket |
| Text Secondary | `--color-ink-secondary` | `#334155` | Deskripsi pendukung, label formulir, sel tabel sekunder |
| Text Muted | `--color-ink-muted` | `#475569` | *Caption*, metadata tanggal, *helper text* (tetap >= 4.5:1 di `#FFFFFF`) |

### Warna Status Semantik
| Status | Teks | Latar | Border | Pemakaian |
| --- | --- | --- | --- | --- |
| Sukses | `#15803D` | `#F0FDF4` | `#BBF7D0` | Mitra terverifikasi, order `completed`, tombol konfirmasi |
| Peringatan | `#B45309` | `#FFFBEB` | `#FDE68A` | `pending`, `waiting_review`, *countdown* mendekati batas |
| Bahaya / Tolak | `#B91C1C` | `#FEF2F2` | `#FECACA` | `rejected`, `timed_out`, `cancelled`, *error* validasi |
| Info / Proses | `#0F4C9C` | `#EFF6FF` | `#BFDBFE` | `offered`, `in_progress`, catatan sistem |

### Audit Kontras WCAG AA (Wajib Dipatuhi)
| Pasangan Warna (Teks / Latar) | Rasio Kontras | Status WCAG | Keputusan Implementasi |
| --- | --- | --- | --- |
| `#0A2E63` di `#FFFFFF` | `13.26:1` | Lulus AAA | Aman untuk seluruh ukuran teks |
| `#0F172A` di `#FFFFFF` | `17.85:1` | Lulus AAA | Warna teks utama *default* |
| `#0F4C9C` di `#FFFFFF` | `8.29:1` | Lulus AAA | Aman untuk tautan & teks penekanan |
| `#FFFFFF` di `#0A2E63` | `13.26:1` | Lulus AAA | Footer, *badge* gelap, tombol navy |
| `#FFFFFF` di `#0F4C9C` | `8.29:1` | Lulus AAA | Tombol biru sekunder |
| `#FFFFFF` di `#EA580C` | `3.56:1` | Lulus AA UI / Teks Tebal | Standar tombol CTA oranye bersih sesuai keputusan desain v2.2 (segar & selaras prototipe) |
| `#C2410C` di `#FFFFFF` | `5.18:1` | **Lulus AA** | Warna teks *eyebrow* & tautan aksen oranye di latar putih |

### Definisi Token Tailwind v4 (`resources/css/app.css`)
Saat ini repository masih memakai `Instrument Sans` di `vite.config.js` dan `resources/css/app.css`. Pada tahap implementasi fondasi, perbarui `vite.config.js` agar memuat `Plus Jakarta Sans` (bobot `400, 500, 600, 700, 800`) dan gunakan blok `@theme` berikut:

```css
@import 'tailwindcss';

@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';

@theme {
    --font-sans: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;

    --color-brand-navy: #0A2E63;
    --color-brand-navy-dark: #072149;
    --color-brand-blue: #0F4C9C;
    --color-brand-blue-dark: #0C3D7D;
    --color-brand-blue-soft: #EFF6FF;
    --color-brand-accent: #F57C00;
    --color-brand-accent-dark: #DC6E00;
    --color-brand-accent-text: #BF360C;
    --color-brand-accent-soft: #FFF7ED;

    --color-surface: #FFFFFF;
    --color-surface-subtle: #F8FAFC;
    --color-surface-muted: #F1F5F9;
    --color-border: #E2E8F0;
    --color-border-strong: #CBD5E1;
    --color-ink: #0F172A;
    --color-ink-secondary: #334155;
    --color-ink-muted: #475569;

    --radius-sm: 0.375rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
    --radius-xl: 1rem;
    --radius-2xl: 1.25rem;

    --shadow-subtle: 0 1px 2px 0 rgb(10 46 99 / 0.05);
    --shadow-card: 0 4px 20px -4px rgb(15 23 42 / 0.06);
    --shadow-soft: 0 10px 30px -10px rgb(10 46 99 / 0.10);
    --shadow-floating: 0 8px 24px -6px rgb(10 46 99 / 0.16);
}

@utility hero-dot-grid {
    background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
    background-size: 24px 24px;
}

@layer base {
    html {
        scroll-behavior: smooth;
        font-family: var(--font-sans);
        color: var(--color-ink);
        background-color: var(--color-surface);
    }

    body {
        -webkit-font-smoothing: antialiased;
        text-rendering: optimizeLegibility;
    }

    :focus-visible {
        outline: 2px solid var(--color-brand-blue);
        outline-offset: 2px;
    }
}
```

---

## 2. Tipografi & Skala Ukuran

- **Font Utama:** `Plus Jakarta Sans` (bobot `400` regular, `500` medium, `600` semibold, `700` bold, `800` extrabold hanya untuk display H1 bila perlu).
- **Fallback:** `Inter`, `ui-sans-serif`, `system-ui`, `sans-serif`.
- **Aturan `tabular-nums` (WAJIB):** Terapkan utilitas `tabular-nums` pada seluruh kode tiket (`YJ-20261226-0042`), nominal harga/estimasi (`Rp 150.000`), jumlah mitra/tim, rating (`4,8`), *countdown timer* rotasi, nomor halaman, dan angka metrik dashboard.

| Level | Ukuran (Mobile → Desktop) | Weight | Line Height | Tracking | Pemakaian |
| --- | --- | --- | --- | --- | --- |
| Display / H1 | `30px` → `44px` (`text-3xl md:text-5xl` maks `44px`) | `700` | `1.15` | `-0.02em` | Judul utama *split hero* |
| H2 | `24px` → `32px` | `700` | `1.25` | `-0.015em` | Judul *section* |
| H3 | `18px` → `20px` | `600` | `1.35` | `-0.01em` | Subjudul blok, nama kategori/mitra |
| Body Large | `16px` → `18px` | `400` | `1.6` | `0` | *Lead paragraph* hero |
| Body | `15px` → `16px` | `400` | `1.6` | `0` | Teks umum, paragraf editorial |
| Body Small / Tabel | `14px` | `400` / `500` | `1.5` | `0` | Daftar direktori, tabel admin/mitra |
| Caption / Label | `12px` → `13px` | `500` / `600` | `1.4` | `0.01em` | *Badge*, *helper text*, metadata tiket |

---

## 3. Spacing, Grid & Ritme Layout

- **Lebar Kontainer:** `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8` (1280px maksimal).
- **Lebar Bacaan Editorial:** `max-w-3xl` untuk artikel `/tentang-kami`, `/bantuan`, dan blok penjelasan panjang.
- **Jarak Antar Section:** `py-12 md:py-16 lg:py-20` (lega namun tidak membuang ruang layar di *mobile*).
- **Jarak Antar Elemen:** Skala 4px (`gap-2` = 8px, `gap-4` = 16px, `gap-6` = 24px, `gap-8` = 32px).
- **Elevation:** Prioritaskan *flat border* `1px solid #E2E8F0` di atas `#FFFFFF` / `#F8FAFC`. Gunakan `--shadow-card` untuk panel konten utama, `--shadow-soft` untuk *quick-request bar* dan banner kemitraan, serta `--shadow-floating` untuk tombol WA melayang.
- **Dot-Grid Hero:** Pola `.hero-dot-grid` (`radial-gradient(#cbd5e1 1px, transparent 1px)` dengan `background-size: 24px 24px` pada opasitas halus) hanya diizinkan pada latar hero publik untuk memberi tekstur hangat tanpa *floating blobs*.
- **Border Radius:** Konsisten moderat-hangat (`rounded-md`/`rounded-xl` untuk tombol & input, `rounded-2xl` untuk *panel*, *quick-request bar*, dan kontainer tabel utama, serta `rounded-3xl` khusus banner kemitraan navy).
- **Arah Layout Beranda (Simpel & Tenang):** Menggunakan *hero* tengah bersih (`.hero-dot-grid` halus) + *Quick Request Bar* 1 baris, kategori `grid-cols-2 md:grid-cols-4`, cara kerja 3 kartu sejajar bernomor, blok *Mengapa yajasa.id* (5/7 dengan grid 2×2), area *chips* + 4 kotak metrik aktual DB, banner kemitraan navy sederhana, blok kontak Cilangkap (5/7), dan footer 4 kolom. Tidak menggunakan *asymmetric split hero*, kartu simulasi UI, *bento grid*, atau *tab widget* ramai.
- **Target Sentuh Mobile:** Seluruh tombol aksi utama, input, select, dan *chip* filter memiliki tinggi sentuh minimal `44px` (`min-h-11`), dengan jarak aman bawah pada footer (`pb-24 lg:pb-8`) agar tombol WhatsApp melayang tidak menutupi tautan.
- **Catatan Tombol Oranye:** Sesuai arahan desain terbaru, tombol CTA utama menggunakan `--color-brand-accent-btn` (`#EA580C`, hover `#D95B00`) dengan teks putih bersih (`text-white`) di seluruh area aplikasi (Publik, Auth, Portal Mitra, Panel Admin, dan Error) agar tampilan seragam dan segar.
- **Standar Lintas Area:** Seluruh area aplikasi memakai bahasa visual yang sama: permukaan terang `#FFFFFF`/`#F8FAFC`, `border-slate-200`, kartu `rounded-2xl` + `--shadow-card`, tombol/input `rounded-xl` (`min-h-11`), header sticky dengan logo resmi `logo-yajasa.png` / `logo-yajasa-light.png` + drawer mobile aksesibel, warna status semantik tenang (`emerald`, `amber`, `rose`, `blue`), `tabular-nums`, dan `0` emoji.

---

## 4. Spesifikasi Komponen Global

### A. Navbar Sticky (`<x-navbar />`)
- **Posisi:** `sticky top-0 z-40 bg-white/95 backdrop-blur-sm border-b border-border` (blur sangat tipis untuk keterbacaan saat *scroll*, **bukan** efek kaca dekoratif).
- **Tinggi:** `68px`–`72px` (`h-[70px]`).
- **Struktur Desktop (kiri → kanan):**
  1. **Brand Mark:** Logo **YaJasa** (SVG tajam atau PNG transparan) menuju `/` + tinggi maks `36px`. *(Sementara file logo resmi belum ada di repo, gunakan *wordmark* tipografi `YaJasa` dengan warna `#0A2E63` + aksen titik/ikon geometris `#F57C00`.)*
  2. **Navigasi Utama (ringkas, maks 5 item):** `Kategori`, `Direktori Mitra`, `Cara Kerja`, `Lacak Tiket`, `Bantuan`.
  3. **Aksi Kanan:** Tautan teks `Gabung Mitra` (`/gabung-mitra`) + tombol CTA utama `Pesan Jasa` (`/pesan`, latar `#F57C00`, teks `#0A2E63`, font `font-semibold`).
- **Mobile (`< lg`):** Logo kiri + tombol ringkas `Pesan` + tombol menu *drawer* (dengan `aria-expanded`, `aria-controls`, tutup via tombol `Esc` atau klik backdrop). Tidak menyembunyikan akses *Lacak Tiket* dan *Masuk Mitra*.

### B. Footer 4-Kolom (`<x-footer />`)
- **Latar:** `#0A2E63` (*Primary Navy*), teks utama `#FFFFFF`, teks sekunder `#CBD5E1` (kontras tinggi di navy), garis pemisah `#1E447A`.
- **Struktur Grid:** `grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 py-12`:
  1. **Kolom 1 — Identitas YaJasa:** Logo versi terang, deskripsi 2 baris tentang platform penghubung jasa lokal mandiri `yajasa.id`, alamat resmi: *Jalan Waru No. 69, Cilangkap, Cipayung, Jakarta Timur*.
  2. **Kolom 2 — Layanan & Jelajah:** Semua Kategori, Direktori Mitra, Pesan Jasa, Lacak Tiket.
  3. **Kolom 3 — Informasi & Kemitraan:** Cara Kerja, Tentang Kami, Gabung Mitra, Bantuan (FAQ), Kontak.
  4. **Kolom 4 — Kontak Resmi & Akses Panel:** WhatsApp `0812-9205-9125`, email operasional `halo@yajasa.id`, jam operasional layanan *(tandai bila perlu penyesuaian)*, tautan ringkas `Masuk Mitra` (`/mitra/login`).
- **Bottom Bar:** `© {{ date('Y') }} YaJasa (yajasa.id). Seluruh hak cipta dilindungi.` Tanpa tautan, logo, atau klaim afiliasi entitas/merek lain.

### C. Tombol WhatsApp Melayang (`<x-wa-floating />`)
- **Posisi:** `fixed bottom-5 right-5 z-30` (pada mobile naik menjadi `bottom-4 right-4` dan tidak menutupi tombol submit sticky jika ada).
- **Nomor Tujuan:** `https://wa.me/6281292059125?text=...` (URL-encoded, teks kontekstual per halaman dari [`docs/05-content-and-seo-spec.md`](05-content-and-seo-spec.md)).
- **Desain:** Berbentuk tombol ringkas (`rounded-full` atau kapsul kecil dengan label `WhatsApp` di desktop `sm:inline`, ikon saja + `aria-label` di mobile). Gunakan warna WhatsApp terkendali `#15803D` / `#16A34A` dengan teks putih yang kontras (pastikan rasio >= 4.5:1 → `#15803D` memiliki rasio `5.14:1` terhadap `#FFFFFF`), `--shadow-floating`, **tanpa** animasi *pulse/bounce* terus-menerus yang mengganggu.
- **Kapan Disembunyikan:** Tidak ditampilkan di `/admin/*` dan `/mitra/dashboard` agar tidak mengganggu tabel kerja operasional.

---

## 5. Pola UI States (Wajib di Setiap Halaman Dinamis)

| State | Spesifikasi Visual & Perilaku |
| --- | --- |
| **Empty State** (`<x-ui.empty-state>`) | Bingkai *dashed* atau *solid* `#E2E8F0` di atas `#F8FAFC`, ikon garis tipis 32px (`#475569`), judul jelas (mis. *"Belum ada mitra aktif di area ini"*), 1 kalimat penyebab + 1 tombol CTA pemulihan (mis. *"Reset Filter"* atau *"Ajukan Pesanan Manual"*). |
| **Loading State** (`<x-ui.skeleton>`) | *Skeleton* netral `#F1F5F9` dengan animasi `animate-pulse` halus mengikuti tinggi baris tabel/kartu sebenarnya (mencegah CLS). Untuk submit form, *disable* tombol, ubah label menjadi *"Memproses..."*, dan tampilkan *spinner* 16px. |
| **Error State** (Form & Sistem) | Pesan error inline tepat di bawah field (`text-sm text-[#B91C1C]`) dengan atribut `aria-invalid="true"` dan `aria-describedby`. Untuk error rotasi/server, tampilkan `<x-ui.alert type="danger">` berisi pesan Bahasa Indonesia yang actionable + kode tiket bila tersedia. |
| **Success / Confirmation** | `<x-ui.alert type="success">` ringkas di bagian atas halaman atau panel ringkasan tiket dengan tombol *salin kode tiket* (`tabular-nums`). |
| **Forbidden / Not Found** | Halaman `403.blade.php`, `404.blade.php`, `419.blade.php`, `500.blade.php` bertema YaJasa (bukan layar default Laravel) dengan tombol kembali ke `/` atau `/lacak`. |

---

## 6. Anti-Patterns Visual (Dilarang)

- ❌ *Hero glassmorphism* berlapis, latar penuh *gradient* ungu/pink/cyan/neon, atau *blob* abstrak melayang.
- ❌ Membuat seluruh *homepage* dari deretan *grid card 3 kolom* yang identik dari atas ke bawah.
- ❌ Ikon emoji berlebihan di judul, tombol, atau navigasi — gunakan ikon vektor garis konsisten (mis. SVG Lucide/Heroicons inline).
- ❌ *Shadow* tebal `shadow-2xl` pada kartu putih di atas latar putih.
- ❌ Teks putih di atas `#F57C00` (kontras gagal WCAG AA).
- ❌ Animasi *bounce/ping* terus-menerus pada tombol WA atau tombol CTA.
- ❌ *Placeholder* `Lorem ipsum`, nama fiktif generik (`John Doe`, `PT Maju Jaya`), atau *counter* statistik palsu tanpa tanda `[DATA SEED]`.
- ❌ Mengandalkan `tailwind.config.js` lama di proyek Tailwind v4.
