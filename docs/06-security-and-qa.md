# 06 — Keamanan, RBAC, Pengujian & Rollback Notes

Dokumen ini menjadi standar pengamanan aplikasi, validasi *FormRequest*, *rate limiting*, proteksi unggahan bukti foto, *checklist* pengujian rotasi *reject/timeout*, serta prosedur *rollback* untuk **YaJasa (`yajasa.id`)**.

---

## 1. RBAC Middleware & Kebijakan Akses

### Pendaftaran Middleware (Laravel 13 — `bootstrap/app.php`)
Buat middleware `app/Http/Middleware/EnsureUserHasRole.php` dan daftarkan alias `'role'` di `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'role' => \App\Http\Middleware\EnsureUserHasRole::class,
    ]);
})
```

### Matriks Hak Akses
| Aktor | Akses Diizinkan | Akses Ditolak (403 / Redirect) |
| --- | --- | --- |
| **Guest / Customer** | Halaman publik, `POST /pesan`, `POST /lacak` (dengan `ticket_code` + `last4`), `POST /lacak/{ticket}/review`, `POST /gabung-mitra`, `POST /kontak` | Seluruh `/mitra/*` (kecuali login & direktori publik) dan `/admin/*` |
| **`mitra`** | `/mitra/dashboard`, `/mitra/profil`, melihat & merespons `order_assignments` **miliknya sendiri**, akses bukti foto penugasan miliknya | Penugasan milik mitra lain (`403`), kontak utuh sebelum `accepted`, seluruh `/admin/*` (`403`), ubah `verification_status` / `rating_avg` sendiri |
| **`admin`** | Seluruh `/admin/*`, verifikasi mitra, Admin Router, lihat semua bukti foto, lihat `order_logs` (*read-only*) | Tidak boleh mengubah/menghapus baris `order_logs` |

### Aturan Policy Tambahan
- `OrderAssignmentPolicy`:
  - `view(User $user, OrderAssignment $assignment)`: `$user->vendor?->id === $assignment->vendor_id` dan status bukan `cancelled` atau `timed_out` untuk akses data sensitif.
  - `respond(User $user, OrderAssignment $assignment)`: hanya pemilik, `status === AssignmentStatus::Offered`, dan `now()->lte($assignment->expires_at)`.
  - `viewEvidence(User $user, OrderAssignment $assignment)`: pemilik penugasan yang sedang `offered`/`accepted`/`in_progress`/`completed`, atau `admin`.
- Pastikan saat login gagal di `/mitra/login` dan `/admin/login`:
  - Periksa `users.is_active === true` dan `users.role` sesuai panel; jika salah role, *logout* segera dan kembalikan pesan generik (*"Email atau kata sandi tidak sesuai."*).
  - Regenerasi ID sesi (`$request->session()->regenerate()`) setelah login berhasil, dan *invalidate* + regenerasi CSRF token saat logout.

---

## 2. Daftar FormRequest Wajib (`app/Http/Requests/`)

Seluruh input wajib melewati *FormRequest* dengan pesan Bahasa Indonesia (dan *trim/normalisasi* di `prepareForValidation()`):

| FormRequest | Rute | Aturan Kunci |
| --- | --- | --- |
| `StoreOrderRequest` | `POST /pesan` | `category_id` (exists & active), `service_area_id` (exists & active), `customer_name` (min:3, max:120), `customer_phone` (regex HP Indonesia 10–15 digit, dinormalisasi ke `628...`), `address_detail` (min:10, max:1000), `problem_summary` (min:10, max:2000), `preferred_schedule` (nullable, date, after_or_equal:today), `evidence` (nullable, image, mimes:jpg,jpeg,png,webp, max:3072 KB), honeypot `website` (`prohibited`/kosong) |
| `LookupTicketRequest` | `POST /lacak` | `ticket_code` (required, format `/^YJ-\d{8}-[A-Z2-9]{4}$/`), `phone_last4` (required, `digits:4`) |
| `StoreReviewRequest` | `POST /lacak/{ticket}/review` | `phone_last4` (required, `digits:4`), `rating` (required, integer, `between:1,5`), `comment` (nullable, string, max:1000) |
| `RegisterPartnerRequest` | `POST /gabung-mitra` | `name`, `email` (unique `users,email`), `phone` (HP Indonesia valid), `password` (`Password::min(8)->letters()->numbers()`, `confirmed`), `owner_name`, `business_name`, `team_size` (integer, `between:1,100`), `categories` (array, min:1, exists active), `service_areas` (array, min:1, exists active), `base_address` (min:10), `agreement` (`accepted`) |
| `StoreContactRequest` | `POST /kontak` | `name`, `phone`, `email` (nullable, email), `subject` (max:150), `message` (min:10, max:2000), honeypot `website` |
| `RejectAssignmentRequest` | `POST /mitra/penugasan/{id}/tolak` | `reject_reason` (required, string, min:5, max:255) |
| `UpdateAssignmentStatusRequest` | `PATCH /mitra/penugasan/{id}/status` | `status` (`in_progress` atau `completed`), `final_price` (nullable, integer, min:0), `note` (nullable, max:500) |
| `AssignOrderRequest` | `POST /admin/orders/{id}/assign` | `mode` (`auto` atau `manual`), `vendor_id` (required_if:mode,manual), `reason` (required_if:mode,manual, max:255) |
| `VerifyVendorRequest` | `PATCH /admin/vendors/{id}/verify` | `verification_status` (`verified`, `rejected`, `suspended`), `verification_note` (required_if:rejected/suspended, max:500) |

---

## 3. Rate Limiting (`AppServiceProvider::boot`)

Konfigurasikan *named rate limiter* di Laravel 13:

| Limiter | Batas | Kunci | Tujuan |
| --- | --- | --- | --- |
| `auth` | `5 req / menit` | `strtolower(email) + '|' + ip` | Mencegah *brute force* `/mitra/login` & `/admin/login` |
| `order-submit` | `5 req / 10 menit` | `ip` | Mencegah *spam* pembuatan tiket `/pesan` |
| `tracking` | `15 req / menit` | `ip` | Mencegah enumerasi kode tiket & `phone_last4` di `/lacak` |
| `public-form` | `5 req / 10 menit` | `ip` | Melindungi `/gabung-mitra`, `/kontak`, dan kirim ulasan |

```php
RateLimiter::for('auth', fn (Request $request) =>
    Limit::perMinute(5)->by(mb_strtolower((string) $request->input('email')).'|'.$request->ip())
);
RateLimiter::for('order-submit', fn (Request $request) =>
    Limit::perMinutes(10, 5)->by($request->ip())
);
RateLimiter::for('tracking', fn (Request $request) =>
    Limit::perMinute(15)->by($request->ip())
);
RateLimiter::for('public-form', fn (Request $request) =>
    Limit::perMinutes(10, 5)->by($request->ip())
);
```

---

## 4. Proteksi Upload Bukti Foto (`EvidenceUploadService`)

Foto keluhan pelanggan dan bukti pekerjaan dapat mengandung informasi pribadi (nomor rumah, wajah, plat kendaraan). Wajib simpan secara privat:

1. **Disk Privat:** Simpan ke disk `local` (`storage/app/private/evidence/YYYY/MM/{uuid}.{ext}`), **BUKAN** ke `public` / `storage:link`.
2. **Validasi Lapis Ganda:**
   - Ekstensi diizinkan: `jpg`, `jpeg`, `png`, `webp` (**tolak** `svg`, `php`, `html`, `pdf` yang tidak diperlukan).
   - Validasi MIME nyata dari isi file (`finfo` / aturan Laravel `mimes:` + `mimetypes:image/jpeg,image/png,image/webp`) serta `getimagesize()` agar file korup/polyglot tertolak.
   - Batas ukuran: maksimal `3 MB` (`3072 KB`).
3. **Nama File Acak:** Selalu ganti nama menggunakan `Str::uuid()` — jangan pernah memakai `getClientOriginalName()`.
4. **Hapus Metadata (Direkomendasikan):** Jika ekstensi PHP `gd`/`imagick` tersedia, *re-encode* gambar untuk menghapus EXIF GPS dan memperkecil resolusi sisi terpanjang ke `1600px`.
5. **Pengiriman Aman:** Layani melalui controller terotorisasi (`Storage::disk('local')->response($path, null, ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store'])`).
6. **Pembersihan:** Jangan meninggalkan file yatim (*orphan*) apabila transaksi `DB::transaction()` gagal (hapus file baru di blok `catch`).

---

## 5. Checklist Pengamanan Produksi Umum

- [ ] `APP_DEBUG=false`, `APP_ENV=production` di server produksi.
- [ ] HTTPS aktif penuh + `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`.
- [ ] Header keamanan Nginx: `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`.
- [ ] Perlindungan XSS: seluruh output Blade memakai `{{ ... }}`; tidak ada `{!! ... !!}` untuk input user.
- [ ] Perlindungan CSRF: aktif di seluruh form `POST`/`PATCH`/`DELETE`.
- [ ] Perlindungan SQL Injection: seluruh query memakai Eloquent / Query Builder *parameter binding* (tidak ada interpolasi string ke `DB::raw`).
- [ ] Perlindungan Mass Assignment: gunakan atribut `#[Fillable([...])]` secara eksplisit (standar Laravel 13); jangan pernah memasukkan `role`, `verification_status`, atau `contact_unlocked_at` ke `$fillable` form publik.
- [ ] Log aplikasi tidak mencatat `password`, `customer_phone` penuh, atau token sesi.

---

## 6. Checklist Pengujian Wajib (`php artisan test`)

### Skenario Inti Single-Partner Rotation, Reject & Timeout
- [ ] **Satu offer aktif saja:** Memanggil `assign()` dua kali pada pesanan yang sudah memiliki `status = 'offered'` melempar exception dan tidak membuat baris kedua.
- [ ] **Round-robin adil:** Mitra dengan `last_assigned_at = null` dipilih sebelum mitra yang pernah menerima tugas; setelah itu dipilih yang paling lama (`last_assigned_at` tertua).
- [ ] **Filter eligibility:** Mitra `pending`, `rejected`, `suspended`, `is_available = false`, `user.is_active = false`, atau berbeda kategori/area **tidak pernah** dipilih.
- [ ] **Skenario reject + auto-rotate:** Saat mitra A menolak dengan alasan wajib → `assignment A = rejected`, `order_logs` mencatat `offer_rejected`, lalu sistem otomatis membuat `assignment B = offered` untuk mitra B tanpa menawarkan ulang mitra A di putaran yang sama.
- [ ] **Skenario timeout scheduler:** Saat `expires_at` berada di masa lalu (`Carbon::setTestNow()`), `php artisan yajasa:expire-offers` mengubah `assignment A = timed_out`, mencatat `offer_timed_out` (`actor_role = system`), lalu merotasi ke mitra B.
- [ ] **Offer belum kedaluwarsa tidak tersentuh:** `yajasa:expire-offers` tidak mengubah penawaran yang masih memiliki `expires_at > now()`.
- [ ] **Skenario routing_exhausted:** Jika hanya ada 1 mitra eligible dan ia menolak/timeout, `orders.status` berubah menjadi `routing_exhausted` dan tercatat di `order_logs`.
- [ ] **Reset round oleh admin:** Setelah `routing_exhausted`, admin dapat menaikkan `rotation_round` dengan alasan wajib dan penawaran baru kembali berjalan.
- [ ] **Penolakan terima setelah timeout:** Mitra yang mencoba `POST /terima` setelah `expires_at` ditolak, status tidak berubah, dan kontak tetap disamarkan.
- [ ] **Anti-bypass masking:** Pada respons HTML/JSON halaman `/mitra/penugasan/{id}` saat `status = offered`, nomor telepon utuh dan `address_detail` **tidak muncul** (`assertDontSee`). Setelah `accept()`, data tampil hanya untuk mitra tersebut (`assertSee`) dan `order_logs` mencatat `contact_unmasked`.
- [ ] **Isolasi lintas mitra:** Mitra B mendapat `403` saat mengakses penugasan atau bukti foto milik Mitra A.
- [ ] **Pelacakan `/lacak`:** `phone_last4` yang salah ditolak dengan pesan generik tanpa membocorkan status pesanan.
- [ ] **Ulasan sekali saja:** Pelanggan tidak dapat mengirim 2 ulasan untuk tiket yang sama, dan `rating_avg`/`rating_count` mitra diperbarui tepat setelah ulasan tersimpan.
- [ ] **Audit upload:** Upload file `.php`/`.svg` atau ukuran > 3 MB ditolak oleh `StoreOrderRequest`; file gambar valid disimpan di disk privat `local`, bukan `public`.
- [ ] **Audit brand bersih:** Tidak ada satupun string entitas/merek terlarang pada respons halaman publik utama.

---

## 7. Rollback Notes (Prosedur Pemulihan)

### Rollback Skema Database
1. Setiap file migration **wajib** memiliki method `down()` yang teruji (urutan drop FK aman: `reviews` → `order_logs` → `order_assignments` → `orders` → `service_area_vendor` → `category_vendor` → `vendors` → `service_areas` → `categories` → hapus kolom tambahan `users`).
2. Sebelum menjalankan `php artisan migrate --force` di produksi, **wajib** lakukan *backup* snapshot database (lihat [`docs/07-roadmap-and-deploy.md`](07-roadmap-and-deploy.md)).
3. Jika migrasi rilis baru bermasalah:
   - Aktifkan mode pemeliharaan: `php artisan down --retry=60`.
   - Rollback langkah batch terakhir: `php artisan migrate:rollback --step=1 --force`.
   - Kembalikan rilis kode sebelumnya (symlink/git checkout tag stabil).
   - Bersihkan cache: `php artisan optimize:clear`.
   - Jika data sudah terlanjur berubah secara struktural, *restore* dari *dump* pra-deploy (jangan memaksa `migrate:fresh` di produksi!).
   - Nonaktifkan mode pemeliharaan: `php artisan up`.

### Rollback Operasional Tanpa Downtime
- Fitur rotasi otomatis dapat dihentikan sementara lewat `.env` tanpa mengubah kode:
  - `YAJASA_AUTO_ROTATE_ON_REJECT=false`
  - `YAJASA_AUTO_ROTATE_ON_TIMEOUT=false`
  - lalu jalankan `php artisan config:cache`. (Admin tetap dapat menugaskan manual di `/admin/router`.)
