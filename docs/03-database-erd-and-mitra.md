# 03 — Skema Database, ERD, Mitra & State Machine

Dokumen ini mendefinisikan rancangan basis data relasional **YaJasa (`yajasa.id`)** untuk 8 tabel inti (+ 2 tabel pivot relasi *many-to-many* mitra + 1 tabel pendukung kontak), indeks performa, *constraints*, serta *state machine* pesanan dan rotasi penugasan tunggal (*single-partner rotation*).

> **Kompatibilitas DB:** Semua skema kompatibel dengan **MySQL 8+ / MariaDB 10.6+** (target produksi) dan **SQLite** (pengujian/lokal repo saat ini). Hindari *enum* bawaan SQL agar migrasi perubahan status tidak mengunci tabel; gunakan `VARCHAR` dengan PHP Backed Enum di layer aplikasi.

---

## 1. Diagram ERD (Mermaid)

```mermaid
erDiagram
    USERS ||--o| VENDORS : "owns_profile"
    USERS ||--o{ ORDERS : "optional_customer"
    USERS ||--o{ ORDER_LOGS : "acts_as"
    CATEGORIES ||--o{ ORDERS : "classifies"
    SERVICE_AREAS ||--o{ ORDERS : "locates"
    CATEGORIES }o--o{ VENDORS : "category_vendor"
    SERVICE_AREAS }o--o{ VENDORS : "service_area_vendor"
    VENDORS ||--o{ ORDER_ASSIGNMENTS : "receives"
    ORDERS ||--o{ ORDER_ASSIGNMENTS : "routed_via"
    ORDERS ||--o{ ORDER_LOGS : "audited_by"
    ORDERS ||--o| REVIEWS : "reviewed_once"
    VENDORS ||--o{ REVIEWS : "rated_by"
```

---

## 2. Spesifikasi 8 Tabel Inti (+ Pivot & Pendukung)

### 2.1 `users` (Memperluas migrasi bawaan Laravel)
Migrasi awal repo sudah memiliki `id`, `name`, `email` (unique), `email_verified_at`, `password`, `remember_token`, `timestamps`. Tambahkan kolom berikut lewat *migration* baru:

| Kolom | Tipe | Null | Default | Keterangan & Indeks |
| --- | --- | --- | --- | --- |
| `phone` | `varchar(24)` | Ya | `NULL` | Normalisasi `628...`; **INDEX** (`phone`) |
| `role` | `varchar(20)` | Tidak | `'customer'` | Enum `UserRole`: `customer`, `mitra`, `admin`; **INDEX** (`role`, `is_active`) |
| `is_active` | `boolean` | Tidak | `true` | Nonaktifkan tanpa menghapus histori audit |
| `last_login_at` | `timestamp` | Ya | `NULL` | Jejak keamanan login terakhir |

---

### 2.2 `categories`
| Kolom | Tipe | Null | Default | Keterangan & Indeks |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Tidak | PK | Auto-increment |
| `name` | `varchar(100)` | Tidak | — | Nama kategori (mis. `Perbaikan AC`) |
| `slug` | `varchar(120)` | Tidak | — | **UNIQUE** (`slug`) |
| `icon` | `varchar(60)` | Ya | `NULL` | Nama ikon vektor garis UI |
| `short_description` | `varchar(255)` | Tidak | — | Ringkasan 1–2 baris untuk indeks & meta |
| `description` | `text` | Ya | `NULL` | Penjelasan cakupan layanan halaman `/kategori/{slug}` |
| `estimate_note` | `varchar(180)` | Ya | `NULL` | Catatan rentang/mekanisme estimasi (bukan harga mutlak) |
| `sort_order` | `smallint unsigned` | Tidak | `0` | Urutan tampil; **INDEX** (`is_active`, `sort_order`) |
| `is_active` | `boolean` | Tidak | `true` | Status tampil di publik |
| `timestamps` | `timestamp` | Ya | `NULL` | `created_at`, `updated_at` |

---

### 2.3 `service_areas`
| Kolom | Tipe | Null | Default | Keterangan & Indeks |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Tidak | PK | Auto-increment |
| `name` | `varchar(100)` | Tidak | — | Nama wilayah/kecamatan/kota (mis. `Cipayung, Jakarta Timur`) |
| `city` | `varchar(80)` | Tidak | — | Kota/kabupaten administratif |
| `province` | `varchar(80)` | Tidak | `'DKI Jakarta'` | Provinsi |
| `slug` | `varchar(120)` | Tidak | — | **UNIQUE** (`slug`) |
| `is_active` | `boolean` | Tidak | `true` | **INDEX** (`is_active`, `city`) |
| `timestamps` | `timestamp` | Ya | `NULL` | `created_at`, `updated_at` |

---

### 2.4 `vendors` (Profil Bisnis & Data Mitra)
Menyimpan data usaha mitra secara lengkap untuk direktori publik (`/mitra`, `/mitra/{slug}`), kurasi admin, dan algoritma rotasi adil.

| Kolom | Tipe | Null | Default | Keterangan & Indeks |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Tidak | PK | Auto-increment |
| `user_id` | `bigint unsigned` | Tidak | — | **FK** `users.id` (restrict/cascade), **UNIQUE** (`user_id`) |
| `owner_name` | `varchar(120)` | Tidak | — | Nama lengkap pemilik / penanggung jawab usaha |
| `business_name` | `varchar(140)` | Tidak | — | Nama bisnis / usaha jasa |
| `slug` | `varchar(160)` | Tidak | — | **UNIQUE** (`slug`) |
| `team_size` | `smallint unsigned` | Tidak | `1` | Jumlah mitra / teknisi / personel aktif dalam tim |
| `base_address` | `text` | Tidak | — | Alamat basis usaha (hanya tampil ke Admin, tidak ke publik) |
| `service_hours` | `varchar(120)` | Ya | `NULL` | Mis. `Senin–Sabtu, 08.00–17.00 WIB` |
| `bio` | `text` | Ya | `NULL` | Deskripsi pengalaman & jenis pekerjaan |
| `verification_status` | `varchar(24)` | Tidak | `'pending'` | Enum `VerificationStatus`: `pending`, `verified`, `rejected`, `suspended` |
| `verified_at` | `timestamp` | Ya | `NULL` | Waktu disetujui admin |
| `verified_by` | `bigint unsigned` | Ya | `NULL` | **FK** `users.id` (`nullOnDelete`) |
| `verification_note` | `text` | Ya | `NULL` | Catatan internal kurasi / alasan penolakan |
| `is_available` | `boolean` | Tidak | `true` | Sakelar ketersediaan terima tugas dari panel mitra |
| `rating_avg` | `decimal(3,2)` | Tidak | `0.00` | Rata-rata ulasan terbit (`0.00`–`5.00`) |
| `rating_count` | `int unsigned` | Tidak | `0` | Jumlah ulasan terbit |
| `completed_orders_count` | `int unsigned` | Tidak | `0` | Jumlah pesanan berstatus `completed` |
| `last_assigned_at` | `timestamp` | Ya | `NULL` | Waktu terakhir menerima *offer* rotasi (penentu keadilan antrean) |
| `is_demo` | `boolean` | Tidak | `false` | Penanda eksplisit data *seed/dummy* agar tidak tercampur produksi |
| `timestamps` | `timestamp` | Ya | `NULL` | `created_at`, `updated_at` |

**Indeks Komposit `vendors`:**
- `INDEX (verification_status, is_available, last_assigned_at)` — mempercepat kueri kandidat rotasi.
- `INDEX (verification_status, rating_avg, completed_orders_count)` — mempercepat pengurutan direktori `/mitra`.

#### Tabel Pivot Mitra
- **`category_vendor`**: `(category_id FK, vendor_id FK)`, **PRIMARY KEY** `(category_id, vendor_id)`.
- **`service_area_vendor`**: `(service_area_id FK, vendor_id FK)`, **PRIMARY KEY** `(service_area_id, vendor_id)`.

---

### 2.5 `orders`
| Kolom | Tipe | Null | Default | Keterangan & Indeks |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Tidak | PK | Auto-increment |
| `ticket_code` | `varchar(24)` | Tidak | — | Format `YJ-YYYYMMDD-XXXX`; **UNIQUE** (`ticket_code`) |
| `customer_user_id` | `bigint unsigned` | Ya | `NULL` | **FK** `users.id` (`nullOnDelete`), opsional jika pelanggan punya akun |
| `category_id` | `bigint unsigned` | Tidak | — | **FK** `categories.id` (`restrictOnDelete`) |
| `service_area_id` | `bigint unsigned` | Tidak | — | **FK** `service_areas.id` (`restrictOnDelete`) |
| `assigned_vendor_id` | `bigint unsigned` | Ya | `NULL` | **FK** `vendors.id` (`nullOnDelete`); mitra aktif saat ini |
| `preferred_vendor_slug` | `varchar(160)` | Ya | `NULL` | Referensi opsional bila datang dari `/mitra/{slug}` (bukan penugasan langsung) |
| `customer_name` | `varchar(120)` | Tidak | — | Nama lengkap pemesan |
| `customer_phone` | `varchar(24)` | Tidak | — | Disimpan ternormalisasi `628...`; **disamarkan sebelum `accepted`** |
| `customer_phone_last4` | `char(4)` | Tidak | — | Untuk verifikasi `/lacak` tanpa membocorkan nomor penuh; **INDEX** (`ticket_code`, `customer_phone_last4`) |
| `customer_email` | `varchar(160)` | Ya | `NULL` | Opsional untuk notifikasi tiket |
| `address_detail` | `text` | Tidak | — | Alamat lengkap; **disamarkan sebelum `accepted`** |
| `address_landmark` | `varchar(180)` | Ya | `NULL` | Patokan umum (kelurahan/area) yang boleh tampil saat *offer* |
| `problem_summary` | `text` | Tidak | — | Uraian pekerjaan/keluhan pelanggan |
| `preferred_schedule` | `datetime` | Ya | `NULL` | Jadwal kunjungan pilihan pelanggan |
| `estimate_min` | `bigint unsigned` | Ya | `NULL` | Estimasi awal minimum (Rupiah, bilangan bulat) |
| `estimate_max` | `bigint unsigned` | Ya | `NULL` | Estimasi awal maksimum (Rupiah) |
| `final_price` | `bigint unsigned` | Ya | `NULL` | Nilai akhir kesepakatan (Rupiah) |
| `evidence_path` | `varchar(255)` | Ya | `NULL` | Path file pada disk privat `local` (`storage/app/private/evidence/...`) |
| `contact_unlocked_at` | `timestamp` | Ya | `NULL` | Diisi hanya ketika penugasan berstatus `accepted` (audit anti-*bypass*) |
| `status` | `varchar(32)` | Tidak | `'new'` | Enum `OrderStatus` (lihat Bagian 3) |
| `completed_at` | `timestamp` | Ya | `NULL` | Waktu penyelesaian |
| `cancelled_at` | `timestamp` | Ya | `NULL` | Waktu pembatalan |
| `cancel_reason` | `varchar(255)` | Ya | `NULL` | Alasan pembatalan |
| `timestamps` | `timestamp` | Ya | `NULL` | `created_at`, `updated_at` |

**Indeks Komposit `orders`:**
- `INDEX (status, created_at)` — antrean dashboard admin & Admin Router.
- `INDEX (category_id, service_area_id, status)` — filter operasional.
- `INDEX (assigned_vendor_id, status)` — kueri tugas aktif mitra.

---

### 2.6 `order_assignments` (Single-Partner Rotation + Offer Timeout)
Mencatat setiap siklus penawaran ke **satu mitra tunggal**. Sistem hanya mengizinkan **maksimal satu** baris aktif (`status IN ('offered', 'accepted')`) per `order_id`.

| Kolom | Tipe | Null | Default | Keterangan & Indeks |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Tidak | PK | Auto-increment |
| `order_id` | `bigint unsigned` | Tidak | — | **FK** `orders.id` (`cascadeOnDelete`) |
| `vendor_id` | `bigint unsigned` | Tidak | — | **FK** `vendors.id` (`restrictOnDelete`) |
| `assigned_by` | `bigint unsigned` | Ya | `NULL` | **FK** `users.id` (`nullOnDelete`); `NULL` jika auto-rotate oleh scheduler |
| `attempt_no` | `smallint unsigned` | Tidak | `1` | Urutan percobaan penawaran untuk pesanan tersebut |
| `rotation_round` | `smallint unsigned` | Tidak | `1` | Putaran rotasi (naik jika admin melakukan reset round) |
| `status` | `varchar(24)` | Tidak | `'offered'` | Enum `AssignmentStatus`: `offered`, `accepted`, `rejected`, `timed_out`, `cancelled`, `completed` |
| `offered_at` | `timestamp` | Tidak | — | Waktu penawaran dikirim |
| `expires_at` | `timestamp` | Tidak | — | Batas waktu respons (`offered_at + 15 menit` default) |
| `responded_at` | `timestamp` | Ya | `NULL` | Waktu mitra menekan terima/tolak atau *timeout* dieksekusi |
| `reject_reason` | `varchar(255)` | Ya | `NULL` | Wajib diisi saat `status = rejected` |
| `timestamps` | `timestamp` | Ya | `NULL` | `created_at`, `updated_at` |

**Indeks & Constraints:**
- `UNIQUE (order_id, rotation_round, vendor_id)` — mencegah satu mitra ditawarkan dua kali di putaran yang sama.
- `INDEX (status, expires_at)` — mempercepat *cron job* `yajasa:expire-offers` tiap menit.
- `INDEX (vendor_id, status, offered_at)` — mempercepat dashboard mitra.
- **Invarian Single-Partner:** Ditegakkan di `OrderRoutingService` memakai `DB::transaction()` + `Order::lockForUpdate()` sebelum membuat baris `offered` baru. Pada MySQL 8+/PostgreSQL dapat diperkuat dengan *generated column* unik `active_order_key` (bernilai `order_id` hanya saat `status IN ('offered', 'accepted')`, selain itu `NULL`).

---

### 2.7 `order_logs` (Audit Trail & Anti-Bypass — Append-Only)
Tabel *immutable*: aplikasi **dilarang** melakukan `UPDATE` atau `DELETE` terhadap baris `order_logs`.

| Kolom | Tipe | Null | Default | Keterangan & Indeks |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Tidak | PK | Auto-increment |
| `order_id` | `bigint unsigned` | Tidak | — | **FK** `orders.id` (`cascadeOnDelete`) |
| `actor_id` | `bigint unsigned` | Ya | `NULL` | **FK** `users.id` (`nullOnDelete`); `NULL` untuk aksi sistem/scheduler |
| `actor_role` | `varchar(20)` | Tidak | `'system'` | `customer`, `mitra`, `admin`, `system` |
| `action` | `varchar(60)` | Tidak | — | Contoh: `order_created`, `offer_sent`, `offer_accepted`, `offer_rejected`, `offer_timed_out`, `contact_unmasked`, `contact_viewed`, `status_changed`, `round_reset`, `bypass_flag` |
| `from_status` | `varchar(32)` | Ya | `NULL` | Status pesanan sebelum aksi |
| `to_status` | `varchar(32)` | Ya | `NULL` | Status pesanan sesudah aksi |
| `note` | `varchar(500)` | Ya | `NULL` | Keterangan ringkas |
| `meta` | `json` | Ya | `NULL` | Payload terstruktur (tanpa password/token/PII berlebih) |
| `ip_address` | `varchar(45)` | Ya | `NULL` | IPv4/IPv6 aktor |
| `user_agent` | `varchar(255)` | Ya | `NULL` | Ringkasan browser/agen (dipotong maks 255 karakter) |
| `created_at` | `timestamp` | Tidak | CURRENT | Tanpa `updated_at` |

**Indeks:** `INDEX (order_id, created_at)`, `INDEX (action, created_at)`, `INDEX (actor_id, created_at)`.

---

### 2.8 `reviews`
| Kolom | Tipe | Null | Default | Keterangan & Indeks |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Tidak | PK | Auto-increment |
| `order_id` | `bigint unsigned` | Tidak | — | **FK** `orders.id` (`cascadeOnDelete`), **UNIQUE** (`order_id`) |
| `vendor_id` | `bigint unsigned` | Tidak | — | **FK** `vendors.id` (`restrictOnDelete`) |
| `reviewer_name` | `varchar(120)` | Tidak | — | Nama tampil (mis. inisial atau nama depan pelanggan) |
| `rating` | `tinyint unsigned` | Tidak | — | Nilai `1` sampai `5` (validasi di FormRequest & CHECK constraint bila didukung) |
| `comment` | `text` | Ya | `NULL` | Ulasan singkat (maks 1000 karakter) |
| `is_published` | `boolean` | Tidak | `true` | Dapat dimoderasi admin jika mengandung spam/nomor kontak luar |
| `timestamps` | `timestamp` | Ya | `NULL` | `created_at`, `updated_at` |

**Indeks:** `INDEX (vendor_id, is_published, created_at)`.

---

### 2.9 Tabel Pendukung Ringan: `contact_messages` *(Opsional Tahap 3)*
Untuk menyimpan kiriman formulir `/kontak` agar tidak hanya bergantung pada email: `id`, `name`, `phone`, `email` (null), `subject`, `message`, `status` (`new`, `replied`, `closed`), `ip_address`, `timestamps`.

---

## 3. State Machine (`OrderStatus` & `AssignmentStatus`)

### 3.1 Transisi Status Pesanan (`orders.status`)
```mermaid
stateDiagram-v2
    [*] --> new
    new --> awaiting_partner : "Admin kirim offer tunggal"
    awaiting_partner --> accepted : "Mitra klik Terima"
    awaiting_partner --> routing_exhausted : "Semua kandidat menolak/timeout"
    awaiting_partner --> awaiting_partner : "Reject/Timeout -> offer mitra berikut"
    routing_exhausted --> awaiting_partner : "Admin reset round / tambah mitra"
    accepted --> in_progress : "Mitra mulai menuju/mengerjakan"
    in_progress --> completed : "Pekerjaan selesai (+ bukti opsional)"
    new --> cancelled : "Batal oleh admin/pelanggan"
    awaiting_partner --> cancelled : "Batal oleh admin"
    routing_exhausted --> cancelled : "Batal oleh admin"
    accepted --> cancelled : "Batal dengan alasan wajib"
    in_progress --> cancelled : "Batal eskalasi admin"
    completed --> [*]
    cancelled --> [*]
```

| Status | Arti Operasional | Visibilitas Kontak Pelanggan ke Mitra |
| --- | --- | --- |
| `new` | Tiket baru masuk, belum di-*assign* | Tidak tampil ke mitra mana pun |
| `awaiting_partner` | Sedang ditawarkan ke 1 mitra aktif (`offered`) | **Disamarkan** (nama depan/inisial, area, `0812-****-9125`) |
| `routing_exhausted` | Seluruh kandidat di putaran aktif sudah menolak/timeout | Tidak tampil ke mitra |
| `accepted` | Mitra menerima tugas & `contact_unlocked_at` terisi | **Terbuka** hanya untuk mitra yang menerima |
| `in_progress` | Mitra sedang menangani pekerjaan | Terbuka hanya untuk mitra yang menerima |
| `completed` | Pekerjaan selesai; form ulasan dibuka di `/lacak` | *Read-only* (arsip penugasan) |
| `cancelled` | Dibatalkan dengan alasan tercatat di `order_logs` | Disamarkan kembali / terkunci |

### 3.2 Transisi Penawaran (`order_assignments.status`)
| Status Awal | Aksi | Status Akhir | Efek Samping |
| --- | --- | --- | --- |
| *(baru)* | `assign()` | `offered` | Set `vendors.last_assigned_at = now()`, `orders.status = awaiting_partner`, log `offer_sent` |
| `offered` | Mitra `accept()` sebelum `expires_at` | `accepted` | Set `orders.status = accepted`, `orders.assigned_vendor_id`, `orders.contact_unlocked_at = now()`, log `offer_accepted` + `contact_unmasked` |
| `offered` | Mitra `reject()` dengan alasan | `rejected` | Lepas mitra, log `offer_rejected`, rotasi ke kandidat berikut (atau `routing_exhausted`) |
| `offered` | Scheduler mendeteksi `now() > expires_at` | `timed_out` | Lepas mitra, log `offer_timed_out`, rotasi ke kandidat berikut (atau `routing_exhausted`) |
| `offered` | Admin membatalkan order | `cancelled` | Log `offer_cancelled` |
| `accepted` | Pekerjaan ditandai selesai | `completed` | Inkremen `vendors.completed_orders_count`, set `orders.completed_at` |

---

## 4. Snippet Query Kandidat Rotasi Adil

```php
$eligibleVendor = Vendor::query()
    ->where('verification_status', VerificationStatus::Verified)
    ->where('is_available', true)
    ->whereHas('user', fn ($q) => $q->where('is_active', true))
    ->whereHas('categories', fn ($q) => $q->where('categories.id', $order->category_id))
    ->whereHas('serviceAreas', fn ($q) => $q->where('service_areas.id', $order->service_area_id))
    ->whereDoesntHave('assignments', fn ($q) => $q
        ->where('order_id', $order->id)
        ->where('rotation_round', $currentRound)
        ->whereIn('status', [
            AssignmentStatus::Offered,
            AssignmentStatus::Rejected,
            AssignmentStatus::TimedOut,
        ])
    )
    ->orderByRaw('CASE WHEN last_assigned_at IS NULL THEN 0 ELSE 1 END ASC')
    ->orderBy('last_assigned_at', 'asc')
    ->orderByDesc('rating_avg')
    ->orderBy('id', 'asc')
    ->lockForUpdate()
    ->first();
```
