# 04 — Alur Bisnis End-to-End, Admin Router & Anti-Bypass

Dokumen ini menjelaskan proses operasional penuh **YaJasa (`yajasa.id`)** dari pesanan masuk sampai ulasan terbit, termasuk aturan **single-partner rotation**, penanganan **reject/timeout**, pencatatan **audit log**, dan **penyamaran kontak sebelum deal**.

---

## 1. Alur Pelanggan (Pesan → Lacak → Ulasan)

```mermaid
flowchart LR
    A["Pelanggan di / atau /kategori"] --> B["Isi form /pesan"]
    B --> C["Validasi FormRequest + Rate Limit"]
    C --> D["Generate ticket_code YJ-YYYYMMDD-XXXX"]
    D --> E["Order status: new + order_logs"]
    E --> F["Redirect /lacak?ticket=..."]
    F --> G["Admin Router assign 1 mitra"]
    G --> H["Status: awaiting_partner -> accepted"]
    H --> I["in_progress -> completed"]
    I --> J["Ulasan 1-5 di /lacak/{ticket}/review"]
```

### Langkah Rinci
1. **Pembuatan Pesanan (`POST /pesan`):**
   - `OrderController@store` memvalidasi input melalui `StoreOrderRequest`.
   - Nomor telepon dinormalisasi ke format `628...` dan disimpan `customer_phone_last4` untuk verifikasi `/lacak`.
   - Jika pelanggan mengunggah foto keluhan, `EvidenceUploadService` menyimpannya di disk privat (`storage/app/private/evidence/`).
   - `OrderCodeService` menghasilkan kode tiket unik `YJ-YYYYMMDD-XXXX` (4 karakter alfanumerik aman tanpa karakter ambigu seperti `0/O`, `1/I`).
   - `orders.status` disetel ke `new`, lalu `OrderLogService` mencatat `order_created` (`actor_role = 'customer'`).
2. **Konfirmasi & Pelacakan (`/lacak`):**
   - Setelah redirect ke halaman sukses, pelanggan melihat kode tiket (`tabular-nums`), tombol *Salin Kode*, dan tombol opsional konfirmasi via WhatsApp resmi `0812-9205-9125` (pesan pra-isi).
   - Saat melacak manual di `/lacak`, pelanggan memasukkan **kode tiket + 4 digit terakhir nomor telepon**. Pencocokan memakai `hash_equals()`.
   - Informasi yang tampil ke pelanggan: status terbaru, *timeline* proses, nama bisnis & pemilik mitra setelah `accepted`, **tanpa** menampilkan catatan internal admin atau alasan penolakan mitra sebelumnya.
3. **Ulasan Terverifikasi (`POST /lacak/{ticket_code}/review`):**
   - Hanya terbuka jika `status = completed` dan belum ada baris `reviews` untuk `order_id` tersebut.
   - Wajib memverifikasi ulang `customer_phone_last4` (atau sesi terverifikasi dari lookup `/lacak`).
   - Setelah tersimpan, `VendorRatingService` menghitung ulang `vendors.rating_avg` dan `vendors.rating_count` dalam transaksi database.

---

## 2. Alur Pendaftaran & Kurasi Mitra

1. **Pengajuan (`/gabung-mitra`):**
   - Calon mitra mengisi data akun (`name`, `email`, `phone`, `password`) dan profil usaha (`owner_name`, `business_name`, `team_size`, `categories[]`, `service_areas[]`, `base_address`, `service_hours`, `bio`).
   - Dalam satu `DB::transaction()`: membuat `users` (`role = 'mitra'`, `is_active = true`), `vendors` (`verification_status = 'pending'`, `is_available = false`), serta menyinkronkan pivot `category_vendor` dan `service_area_vendor`.
   - Calon mitra dapat login ke `/mitra/dashboard` untuk melihat status **"Menunggu Verifikasi Admin"**, tetapi **tidak tampil** di `/mitra` dan **tidak masuk** kandidat rotasi.
2. **Kurasi di Admin (`/admin/vendors`):**
   - Admin meninjau kelengkapan profil, wilayah jangkauan, ukuran tim (`team_size`), dan melakukan verifikasi manual (telepon/WA resmi `0812-9205-9125`).
   - Keputusan admin:
     - **`verified`**: set `verified_at = now()`, `verified_by = auth()->id()`, `is_available = true`. Mitra langsung muncul di direktori publik `/mitra` dan masuk antrean rotasi.
     - **`rejected`**: wajib mengisi `verification_note`. Tidak tampil di publik dan tidak menerima *offer*.
     - **`suspended`**: menangguhkan sementara mitra yang melanggar SOP/anti-*bypass* (`is_available = false`). Jika mitra punya *offer* aktif `offered`, sistem otomatis membatalkan *offer* tersebut dan merotasi ke kandidat berikutnya.

---

## 3. Mekanisme Single-Partner Rotation (Admin Router)

**Prinsip Utama:** Satu pesanan hanya boleh ditawarkan ke **satu mitra tunggal** pada satu waktu. **Tidak boleh** melakukan *broadcast* nomor pelanggan ke banyak mitra secara bersamaan (mencegah perang harga liar, spam, dan kebocoran data).

### Parameter Konfigurasi (`config/yajasa.php`)
```php
return [
    'brand' => [
        'name' => 'YaJasa',
        'domain' => 'yajasa.id',
        'address' => 'Jalan Waru No. 69, Cilangkap, Cipayung, Jakarta Timur',
        'phone_display' => '0812-9205-9125',
        'whatsapp_number' => '6281292059125',
        'email' => env('YAJASA_CONTACT_EMAIL', 'halo@yajasa.id'),
    ],
    'routing' => [
        'offer_timeout_minutes' => (int) env('YAJASA_OFFER_TIMEOUT_MINUTES', 15),
        'auto_rotate_on_reject' => (bool) env('YAJASA_AUTO_ROTATE_ON_REJECT', true),
        'auto_rotate_on_timeout' => (bool) env('YAJASA_AUTO_ROTATE_ON_TIMEOUT', true),
        'max_attempts_per_round' => (int) env('YAJASA_MAX_ATTEMPTS_PER_ROUND', 5),
    ],
];
```

### Algoritma Penawaran & Rotasi Adil
1. **Validasi Kondisi Awal (dalam `DB::transaction` + `lockForUpdate`):**
   - Pastikan tidak ada baris `order_assignments` dengan `status IN ('offered', 'accepted')` untuk `order_id` terkait.
   - Jika sudah ada, lempar `DomainException` (*"Pesanan masih memiliki penawaran aktif"*).
2. **Pemilihan Kandidat (Round-Robin Adil):**
   - **Syarat wajib:** `verification_status = 'verified'`, `is_available = true`, `user.is_active = true`, memiliki relasi ke `category_id` **dan** `service_area_id` pesanan, belum berstatus `offered`/`rejected`/`timed_out` di `rotation_round` yang sama.
   - **Urutan prioritas:**
     1. `last_assigned_at IS NULL` paling awal (mitra baru mendapat kesempatan pertama).
     2. `last_assigned_at ASC` (mitra paling lama menunggu giliran).
     3. `rating_avg DESC` (kualitas sebagai pembeda).
     4. `id ASC` (*tie-breaker* deterministik).
   - **Mode Manual Override Admin:** Di `/admin/router`, admin dapat memilih kandidat tertentu secara eksplisit (mis. preferensi khusus atau penanganan keluhan), namun sistem **wajib** mengisi catatan alasan dan mencatat `action = 'offer_sent_manual'` ke `order_logs`.
3. **Pembuatan Penawaran (`order_assignments`):**
   - Hitung `attempt_no = max(attempt_no) + 1`.
   - Set `offered_at = now()`, `expires_at = now()->addMinutes(config('yajasa.routing.offer_timeout_minutes'))`, `status = 'offered'`.
   - Perbarui `vendors.last_assigned_at = now()` (sehingga meski *offer* belum dijawab, mitra tidak menerima *flooding* dua kali berurutan).
   - Perbarui `orders.status = 'awaiting_partner'`, `orders.assigned_vendor_id = $vendor->id`.
   - Catat `order_logs`: `action = 'offer_sent'`, `meta = {vendor_id, assignment_id, attempt_no, rotation_round, expires_at}`.

---

## 4. Skenario Reject, Timeout & Exhausted

| Skenario | Pemicu | Transisi & Tindakan Sistem | Catatan `order_logs` |
| --- | --- | --- | --- |
| **Mitra Menolak (`reject`)** | Mitra klik `Tolak Penugasan` + isi `reject_reason` wajib | `assignment.status = 'rejected'`, `responded_at = now()`, `orders.assigned_vendor_id = null`. Jika `auto_rotate_on_reject = true` dan `attempt_no < max_attempts_per_round`, langsung panggil `rotateToNext()` | `offer_rejected` (simpan `reject_reason`) lalu `offer_sent` berikutnya atau `routing_exhausted` |
| **Mitra Tidak Merespons (`timeout`)** | Scheduler `php artisan yajasa:expire-offers` tiap menit mendeteksi `status = 'offered'` & `expires_at <= now()` | Lock baris `order` dan `assignment`; pastikan status masih `offered` (anti race-condition jika mitra baru klik `Terima` di detik terakhir); set `assignment.status = 'timed_out'`, `responded_at = now()`, `orders.assigned_vendor_id = null`. Jika `auto_rotate_on_timeout = true`, panggil `rotateToNext()` | `offer_timed_out` (`actor_role = 'system'`) lalu `offer_sent` berikutnya atau `routing_exhausted` |
| **Kandidat Habis (`exhausted`)** | Tidak ada lagi mitra eligible **atau** mencapai `max_attempts_per_round` | `orders.status = 'routing_exhausted'`, `orders.assigned_vendor_id = null`. Pesanan otomatis disorot merah/oranye di antrean atas `/admin/router` | `routing_exhausted` |
| **Reset Round oleh Admin** | Admin menekan `Mulai Putaran Baru` di `/admin/router` (wajib alasan) | `rotation_round + 1`, mengizinkan kandidat yang sebelumnya `timed_out`/`rejected` ditawarkan ulang atau admin menunjuk mitra lintas area | `round_reset` (menyimpan alasan & `actor_id`) |
| **Race Condition Terima vs Timeout** | Mitra klik `Terima` tepat saat scheduler berjalan | Keduanya memakai `lockForUpdate()` pada baris `orders` lalu `order_assignments`. Siapa yang memperoleh lock duluan menang; proses kedua membaca status terbaru dan berhenti tanpa menimpa data | Tidak ada duplikasi status atau *double unlock* |

### Jadwal Command (`routes/console.php`)
```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('yajasa:expire-offers')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();
```

---

## 5. Aturan Penyamaran Kontak (Anti-Bypass)

Aturan ini wajib diterapkan **di server (Service + View/Resource)**, bukan sekadar disembunyikan lewat CSS `display: none` atau blur frontend.

| Tahap | Nama Pelanggan | Telepon Pelanggan | Alamat Detail | Foto Keluhan |
| --- | --- | --- | --- | --- |
| `new` | Tidak dikirim ke mitra | Tidak dikirim ke mitra | Tidak dikirim ke mitra | Tidak dikirim ke mitra |
| `awaiting_partner` (`offered`) | Nama depan + inisial (mis. `Budi S.`) | Masked (mis. `0812-****-9125`) | Hanya `service_area` + `address_landmark` (tanpa nomor rumah/RT/RW) | Boleh tampil via URL route terotorisasi bila tidak mengandung kontak |
| `accepted` & `in_progress` | Nama lengkap | **Utuh** (khusus mitra yang menerima) | **Utuh** (khusus mitra yang menerima) | Tampil via URL route terotorisasi |
| `completed` | Nama lengkap | Masked ulang setelah masa garansi opsional (default: *read-only* penuh sampai ditutup admin) | Area + ringkas | Arsip internal |
| `rejected` / `timed_out` / `cancelled` | Tidak dapat diakses lagi oleh mitra terkait | Tidak dikirim | Tidak dikirim | Akses ditolak (`403`) |

### Aturan Implementasi `ContactMaskingService`
- **Masking Telepon:** Tampilkan 4 digit awal dan 4 digit akhir dari format lokal (mis. `0812-****-9125`).
- **Masking Alamat:** Jangan pernah merender kolom `address_detail` pada Blade atau JSON saat `assignment.status !== 'accepted'` dan `order.status` belum `accepted`/`in_progress`.
- **Audit Pembukaan & Akses Kontak:**
  - Saat `accept()` sukses → set `orders.contact_unlocked_at = now()` dan catat `order_logs` dengan `action = 'contact_unmasked'`.
  - Saat mitra membuka halaman detail penugasan yang menampilkan nomor/alamat utuh → catat `action = 'contact_viewed'` (throttled per sesi/menit agar log tetap ramping).
- **Mitra di Direktori Publik (`/mitra`, `/mitra/{slug}`):** Nomor telepon pribadi mitra dan `base_address` **tidak pernah** ditampilkan ke publik; seluruh pemesanan diarahkan melalui `/pesan` atau WhatsApp resmi YaJasa (`0812-9205-9125`).
- **Deteksi Pola Anti-Bypass:**
  - Catatan `problem_summary` dan `reject_reason` yang mengandung pola nomor HP luar atau kata ajakan transaksi luar dicatat sebagai `action = 'bypass_flag'` (tanpa memblokir pesan pelanggan secara agresif, cukup ditandai di `/admin/logs` untuk tinjauan admin).
