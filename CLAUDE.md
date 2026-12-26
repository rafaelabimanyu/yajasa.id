# CLAUDE.md — Panduan Kerja Agent Proyek YaJasa (`yajasa.id`)

Konstitusi kerja utama proyek ini berada di [`AGENTS.md`](AGENTS.md). **Baca dan patuhi `AGENTS.md` beserta seluruh dokumen `docs/` sebelum mengubah kode, tampilan, migrasi, atau seeder.**

## Identitas Resmi (WAJIB)
- **Brand mandiri:** **YaJasa** (`yajasa.id`)
- **Alamat resmi:** Jalan Waru No. 69, Cilangkap, Cipayung, Jakarta Timur
- **Telepon / WhatsApp resmi:** `0812-9205-9125` (`https://wa.me/6281292059125`)
- **Email operasional:** `config('yajasa.brand.email')` / `halo@yajasa.id` *(konfirmasi mailbox aktif sebelum rilis produksi)*
- **Bahasa & zona waktu:** Bahasa Indonesia (`id`), `Asia/Jakarta` (WIB)
- **Zero Tolerance:** Dilarang mencantumkan, menyiratkan, atau meninggalkan jejak nama entitas maupun merek lain di luar **YaJasa (`yajasa.id`)** pada UI, meta tag, OpenGraph, JSON-LD, footer, dokumen legal, seeder, atau aset publik. Daftar blokir (*denylist*) internal tercatat di [`AGENTS.md`](AGENTS.md).

## Aturan Desain & Anti-AI Slop
- Ikuti [`docs/01-design-system.md`](docs/01-design-system.md): tanpa *hero glassmorphism* berlebihan, tanpa *gradient* neon, tanpa *floating blobs*, tanpa deretan kartu 3 kolom monoton, dan tanpa *placeholder* generik (`Lorem ipsum`, `PT Maju Jaya`, `John Doe`, atau angka statistik fiktif tanpa label `[DATA SEED]`).
- Palet terkunci: Primary Navy `#0A2E63`, Secondary Blue `#0F4C9C`, Accent Orange `#F57C00` (teks pada tombol oranye **wajib** `#0A2E63` atau `#0F172A` agar lulus WCAG AA — dilarang teks putih di `#F57C00`).
- Permukaan dominan `#FFFFFF` dan `#F8FAFC`, border `#E2E8F0`, teks utama `#0F172A`.
- Font: `Plus Jakarta Sans` (fallback `Inter`, `system-ui`, `sans-serif`) + `tabular-nums` untuk kode tiket, harga/estimasi, rating, dan metrik.

## Stack & Referensi Dokumentasi
- **Stack:** PHP `^8.3`, Laravel `^13.17`, Tailwind CSS `^4.0.0` (`@tailwindcss/vite`, `@theme` di `resources/css/app.css` tanpa `tailwind.config.js`), Vite `^8.0.0`, PHPUnit `^12.5.12`, Pint `^1.27`.
- **Dokumen acuan:**
  - [`AGENTS.md`](AGENTS.md) — Konstitusi kerja, standar struktur, git commit, dan Definition of Done
  - [`docs/01-design-system.md`](docs/01-design-system.md) — Token warna/tipografi, kontras WCAG, navbar, footer, WA button, UI states
  - [`docs/02-sitemap-and-sections.md`](docs/02-sitemap-and-sections.md) — Peta halaman, rute, dan struktur *section*
  - [`docs/03-database-erd-and-mitra.md`](docs/03-database-erd-and-mitra.md) — Skema database, indeks, ERD, dan *state machine*
  - [`docs/04-workflows-and-routing.md`](docs/04-workflows-and-routing.md) — Alur pelanggan/mitra, *single-partner rotation*, dan anti-*bypass*
  - [`docs/05-content-and-seo-spec.md`](docs/05-content-and-seo-spec.md) — Copywriting, SEO, JSON-LD, direktori mitra, dan template WhatsApp
  - [`docs/06-security-and-qa.md`](docs/06-security-and-qa.md) — RBAC, FormRequest, *rate limit*, upload privat, QA, dan *rollback*
  - [`docs/07-roadmap-and-deploy.md`](docs/07-roadmap-and-deploy.md) — Roadmap 7 tahap, *seeders*, dan panduan deploy produksi

## Verifikasi Sebelum Selesai
- Jalankan `npm run build` untuk perubahan frontend/CSS/JS.
- Jalankan `php artisan test` dan `./vendor/bin/pint --test` untuk perubahan kode PHP/Blade.
- Pastikan tidak ada string terlarang, `dd()`, `dump()`, atau file sampah di `git status`.
