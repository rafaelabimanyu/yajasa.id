# AGENTS.md — Konstitusi Kerja Proyek YaJasa (`yajasa.id`)

Dokumen ini adalah aturan wajib bagi seluruh *developer* dan AI *coding agent* yang bekerja di repository **YaJasa (`yajasa.id`)**. Setiap perubahan kode, tampilan, *migration*, *seeder*, teks antarmuka, dan dokumentasi wajib mematuhi ketentuan di bawah ini tanpa pengecualian.

> **Referensi Terkait:** Seluruh detail arsitektur berada di direktori [`docs/`](docs/):
> [`01-design-system.md`](docs/01-design-system.md) ·
> [`02-sitemap-and-sections.md`](docs/02-sitemap-and-sections.md) ·
> [`03-database-erd-and-mitra.md`](docs/03-database-erd-and-mitra.md) ·
> [`04-workflows-and-routing.md`](docs/04-workflows-and-routing.md) ·
> [`05-content-and-seo-spec.md`](docs/05-content-and-seo-spec.md) ·
> [`06-security-and-qa.md`](docs/06-security-and-qa.md) ·
> [`07-roadmap-and-deploy.md`](docs/07-roadmap-and-deploy.md)

---

## 1. Identitas Resmi & Larangan Brand (ZERO TOLERANCE)

YaJasa adalah platform direktori dan penghubung jasa lokal yang **berdiri sendiri secara penuh**.

### Data Resmi yang Wajib Digunakan
| Atribut | Nilai Resmi |
| --- | --- |
| Nama Brand | **YaJasa** |
| Domain | `yajasa.id` |
| Alamat Resmi | Jalan Waru No. 69, Cilangkap, Cipayung, Jakarta Timur |
| Telepon / WhatsApp Resmi | `0812-9205-9125` (`https://wa.me/6281292059125`) |
| Email Operasional | `halo@yajasa.id` *(konfirmasi mailbox aktif sebelum rilis produksi)* |
| Bahasa Antarmuka | Bahasa Indonesia baku, lugas, transaksional (`id`) |
| Zona Waktu Bisnis | `Asia/Jakarta` (WIB) |

### Larangan Mutlak (Zero Tolerance)
**DILARANG KERAS** mencantumkan, menyiratkan, atau meninggalkan jejak nama entitas maupun merek lain di mana pun pada salinan UI, *meta tag*, OpenGraph, JSON-LD, *footer*, dokumen legal, *seeder*, komentar kode publik, maupun nama aset:
- `PT Jawa Jaya Group`
- `PT Jawa Jaya Rooter`
- `Rootera Plumbing`
- `Drainusantara`
- Merek turunan, afiliasi, atau klaim naungan grup lain di luar **YaJasa (`yajasa.id`)**.

> **Catatan Pemeriksaan:** Daftar larangan di atas hanya boleh muncul pada dokumen aturan internal ini (dan skrip audit otomatis bila dibuat) untuk tujuan pemblokiran kata (*denylist*). Jangan pernah memunculkannya dalam `resources/views/`, `database/seeders/`, `config/`, atau `public/`.

---

## 2. Aturan Anti-AI Slop & Konsistensi Visual (WAJIB)

Setiap halaman dan komponen Blade wajib mengikuti [`docs/01-design-system.md`](docs/01-design-system.md):

1. **Dilarang efek dekoratif kosong:** Tanpa *hero glassmorphism* berlebihan, *gradient* ungu/pink/cyan neon, *floating blobs*, *glow* kabur, atau ilustrasi abstrak tak bermakna.
2. **Dilarang layout monoton:** Jangan menjadikan seluruh *section* sebagai *card* seragam 3 kolom yang berulang. Variasikan ritme halaman: *split hero* fungsional, *quick-request bar* terstruktur, tabel/daftar ringkas, blok editorial, dan *timeline* langkah kerja.
3. **Dilarang placeholder generik:** Dilarang menulis `Lorem ipsum`, `PT Maju Jaya`, `John Doe`, `Jane Doe`, `example.com`, atau angka statistik fiktif tanpa label eksplisit `[DATA SEED]` / `is_demo`.
4. **Permukaan & kontras:** Dominasi *light surface* (`#FFFFFF` dan `#F8FAFC`), *border* tipis (`#E2E8F0`), teks berkontras tinggi (`#0F172A`), dan *whitespace* lega.
5. **Token warna & font terkunci:**
   - Primary Navy: `#0A2E63`
   - Secondary Blue: `#0F4C9C`
   - Accent Orange: `#F57C00` *(pada tombol berlatar `#F57C00`, gunakan teks `#0A2E63` atau `#0F172A` agar memenuhi kontras WCAG AA — lihat rincian di `docs/01-design-system.md`)*
   - Font: `Plus Jakarta Sans` (fallback `Inter`, `system-ui`, `sans-serif`) + `tabular-nums` untuk kode tiket, harga/estimasi, rating, dan metrik.

---

## 3. Kondisi Stack & Standar Laravel

Berdasarkan kondisi aktual repository saat konstitusi ini ditulis:

| Komponen | Versi / Konfigurasi Repo | Standar Proyek |
| --- | --- | --- |
| PHP | `^8.3` | Strict typing pada service/DTO, return type eksplisit |
| Framework | Laravel `^13.17` | Gunakan konvensi Laravel 13 (atribut model `#[Fillable]`, `#[Hidden]`, konfigurasi middleware di `bootstrap/app.php`) |
| Frontend Build | Vite `^8.0.0`, `laravel-vite-plugin ^3.1` | Build melalui `npm run build`, font via Bunny/Google/lokal `Plus Jakarta Sans` |
| CSS | Tailwind CSS `^4.0.0` (`@tailwindcss/vite`) | Pendekatan CSS-first `@theme` di `resources/css/app.css` (**jangan** membuat `tailwind.config.js` baru) |
| Testing | PHPUnit `^12.5.12` | Jalankan `php artisan test` untuk setiap perubahan alur inti |
| Code Style | Laravel Pint `^1.27` | Jalankan `./vendor/bin/pint --test` sebelum commit |

### Struktur Kode yang Diwajibkan
- **Controller tipis (`app/Http/Controllers/`):** Pisahkan namespace berdasarkan domain/peran:
  - `Public/` (`HomeController`, `CategoryController`, `VendorDirectoryController`, `OrderController`, `TrackingController`, `PageController`, `PartnerRegistrationController`)
  - `Mitra/` (`AuthController`, `DashboardController`, `AssignmentController`, `ProfileController`)
  - `Admin/` (`AuthController`, `DashboardController`, `RouterController`, `OrderController`, `VendorController`, `CategoryController`, `AreaController`, `AuditLogController`)
- **Validasi (`app/Http/Requests/`):** Semua endpoint `POST`/`PUT`/`PATCH` wajib memakai *FormRequest* khusus dengan pesan error Bahasa Indonesia.
- **Logika Bisnis (`app/Services/`):** Logika non-trivial wajib di Service, bukan di Controller atau Blade:
  - `OrderCodeService` — generator kode tiket unik `YJ-YYYYMMDD-XXXX`
  - `OrderRoutingService` — *single-partner rotation*, pemilihan kandidat adil, *reject/timeout*, dan penguncian transaksi (`lockForUpdate`)
  - `ContactMaskingService` — penyamaran nomor telepon & alamat sebelum status *deal*/diterima
  - `OrderLogService` — pencatatan *audit trail* *append-only* ke `order_logs`
  - `VendorRatingService` — kalkulasi ulang `rating_avg` dan `rating_count` dari `reviews` terbit
  - `EvidenceUploadService` — validasi MIME, ukuran, *rename* acak, dan penyimpanan aman pada disk privat
- **Otorisasi:** Middleware berbasis role (`customer`, `mitra`, `admin`) didaftarkan di `bootstrap/app.php` dan dipasangkan dengan *Policy* (`OrderPolicy`, `OrderAssignmentPolicy`, `VendorPolicy`).
- **Enum (`app/Enums/`):** Gunakan PHP Backed Enum untuk `UserRole`, `VerificationStatus`, `OrderStatus`, dan `AssignmentStatus` (tidak menggunakan *magic string* tersebar).

---

## 4. Struktur Komponen Blade

Simpan seluruh UI reusable di `resources/views/components/` agar tampilan konsisten dan bebas duplikasi:

```text
resources/views/
├── layouts/
│   ├── app.blade.php          # Layout publik (Navbar sticky, konten, Footer 4-kolom, tombol WA)
│   ├── mitra.blade.php        # Layout panel mitra (sidebar ringkas, header status ketersediaan)
│   └── admin.blade.php        # Layout panel admin (navigasi router, pesanan, mitra, audit log)
└── components/
    ├── ui/
    │   ├── button.blade.php
    │   ├── badge.blade.php
    │   ├── input.blade.php
    │   ├── select.blade.php
    │   ├── textarea.blade.php
    │   ├── alert.blade.php
    │   ├── empty-state.blade.php
    │   ├── skeleton.blade.php
    │   └── pagination.blade.php
    ├── layout/
    │   ├── navbar.blade.php
    │   ├── footer.blade.php
    │   ├── whatsapp-fab.blade.php
    │   └── breadcrumb.blade.php
    ├── order/
    │   ├── status-badge.blade.php
    │   ├── timeline.blade.php
    │   ├── ticket-code.blade.php     # selalu tabular-nums
    │   └── masked-contact.blade.php
    └── vendor/
        ├── directory-row.blade.php
        ├── rating-stars.blade.php
        └── verification-badge.blade.php
```

Aturan Blade:
- Gunakan `<x-layout.*>`, `<x-ui.*>`, `<x-order.*>`, `<x-vendor.*>`.
- **Dilarang** menulis query Eloquent langsung di dalam file `.blade.php`.
- **Dilarang** menggunakan `{!! $userInput !!}` untuk data yang berasal dari pengguna; gunakan `{{ ... }}`.
- Setiap `<form>` yang memodifikasi state wajib menyertakan `@csrf` dan menampilkan `@error(...)` Bahasa Indonesia.
- Semua aset gambar publik harus memiliki atribut `alt` deskriptif Bahasa Indonesia, `width`/`height` eksplisit (menghindari CLS), dan `loading="lazy"` untuk gambar di bawah *fold*.

---

## 5. Aturan Git & Commit

- **Format pesan commit:** Gunakan *Conventional Commits* ringkas berbahasa Indonesia atau Inggris konsisten:
  - `feat(orders): tambah rotasi single-partner dengan offer timeout`
  - `fix(security): perketat validasi MIME upload bukti foto`
  - `docs: perbarui skema tabel order_assignments`
  - `chore(style): rapikan format kode dengan pint`
  - `test(routing): tambah skenario reject dan timeout penugasan`
- **Branch kerja:**
  - `main` harus selalu stabil dan siap *build*.
  - Fitur besar dikerjakan di branch `feat/<nama-singkat>` atau `fix/<nama-singkat>`.
- **Dilarang di-commit:** `.env`, kredensial API, file unggahan pengguna di `storage/app/private/`, `vendor/`, `node_modules/`, `public/build/` (kecuali strategi deploy secara eksplisit membutuhkannya), atau dump database produksi.
- Jangan menggabungkan perubahan fitur besar dengan *reformat* massal file yang tidak terkait.
- Sebelum push, jalankan pemeriksaan minimal: `php artisan test`, `./vendor/bin/pint --test`, dan `npm run build` (jika menyentuh aset frontend).

---

## 6. Larangan Operasional & Keamanan Inti

1. **Anti-bypass wajib:** Jangan pernah mengirim nomor telepon utuh atau alamat detail pelanggan ke browser/HTML/JSON mitra sebelum penugasan berstatus `accepted` (sesuai aturan [`docs/04-workflows-and-routing.md`](docs/04-workflows-and-routing.md)).
2. **Jangan pernah menginstal dependensi baru secara diam-diam:** Konfirmasi kebutuhan paket Composer/NPM terlebih dahulu jika tidak ada di roadmap.
3. **Jangan mengubah skema produksi secara destruktif:** Selalu siapkan `down()` yang valid dan catatan *rollback* di setiap *migration* ([`docs/06-security-and-qa.md`](docs/06-security-and-qa.md)).
4. **Satu perintah satu sumber kebenaran:** Jika dokumentasi dan kode berkonflik, perbarui keduanya dalam PR/commit yang sama agar tetap sinkron.

---

## 7. Definition of Done (DoD) per Tugas

Sebuah tugas baru dinyatakan **SELESAI** jika seluruh poin berikut terpenuhi:

- [ ] **Kepatuhan Brand:** Tidak ada satupun penyebutan entitas/merek terlarang pada UI, meta, footer, seeder, atau dokumen; identitas **YaJasa (`yajasa.id`)**, alamat, dan WA `0812-9205-9125` konsisten.
- [ ] **Kepatuhan Desain & Anti-AI Slop:** Memakai token warna `#0A2E63` / `#0F4C9C` / `#F57C00`, font `Plus Jakarta Sans`, `tabular-nums` untuk angka/tiket/harga, tidak ada *placeholder* generik, serta tersedia *empty/loading/error state*.
- [ ] **Keamanan & RBAC:** Rute terlindungi middleware role yang tepat, input tervalidasi lewat `FormRequest`, penyamaran kontak aktif sebelum `accepted`, dan aksi penting tercatat di `order_logs`.
- [ ] **Kualitas Kode:** Lolos `./vendor/bin/pint --test` tanpa pelanggaran.
- [ ] **Pengujian:** Fitur inti memiliki *Feature/Unit test* PHPUnit yang lulus (`php artisan test`).
- [ ] **Frontend Build:** `npm run build` berjalan sukses tanpa error apabila ada perubahan Blade/CSS/JS.
- [ ] **Dokumentasi Sinkron:** Perubahan rute, skema, enum, atau alur bisnis sudah diperbarui pada dokumen terkait di `docs/`.
- [ ] **Pemeriksaan Akhir:** `git status` bersih dari file sampah/debug (`dd()`, `dump()`, `console.log()` berlebih).
