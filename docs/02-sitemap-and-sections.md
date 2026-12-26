# 02 — Sitemap Multi-Halaman & Rute Laravel

Dokumen ini memetakan seluruh halaman publik, panel mitra, dan panel admin **YaJasa (`yajasa.id`)**, lengkap dengan metode HTTP, nama rute Laravel, controller, tujuan halaman, urutan *section* inti (bervariasi anti-monoton), dan CTA utama.

---

## 1. Ringkasan Peta Rute

### A. Rute Publik
| URL | Method | Route Name | Controller / Action | Layout |
| --- | --- | --- | --- | --- |
| `/` | `GET` | `home` | `Public\HomeController@index` | `layouts.app` |
| `/kategori` | `GET` | `categories.index` | `Public\CategoryController@index` | `layouts.app` |
| `/kategori/{slug}` | `GET` | `categories.show` | `Public\CategoryController@show` | `layouts.app` |
| `/mitra` | `GET` | `vendors.index` | `Public\VendorDirectoryController@index` | `layouts.app` |
| `/mitra/{slug}` | `GET` | `vendors.show` | `Public\VendorDirectoryController@show` | `layouts.app` |
| `/gabung-mitra` | `GET` | `partner.register` | `Public\PartnerRegistrationController@create` | `layouts.app` |
| `/gabung-mitra` | `POST` | `partner.store` | `Public\PartnerRegistrationController@store` | redirect |
| `/cara-kerja` | `GET` | `pages.how-it-works` | `Public\PageController@howItWorks` | `layouts.app` |
| `/tentang-kami` | `GET` | `pages.about` | `Public\PageController@about` | `layouts.app` |
| `/bantuan` | `GET` | `pages.help` | `Public\PageController@help` | `layouts.app` |
| `/kontak` | `GET` | `pages.contact` | `Public\PageController@contact` | `layouts.app` |
| `/kontak` | `POST` | `pages.contact.store` | `Public\PageController@storeContact` | redirect |
| `/pesan` | `GET` | `orders.create` | `Public\OrderController@create` | `layouts.app` |
| `/pesan` | `POST` | `orders.store` | `Public\OrderController@store` | redirect |
| `/lacak` | `GET` | `tracking.index` | `Public\TrackingController@index` | `layouts.app` |
| `/lacak` | `POST` | `tracking.lookup` | `Public\TrackingController@lookup` | redirect/view |
| `/lacak/{ticket_code}/review` | `POST` | `tracking.review.store` | `Public\TrackingController@storeReview` | redirect |
| `/robots.txt` | `GET` | `seo.robots` | static/controller | text |
| `/sitemap.xml` | `GET` | `seo.sitemap` | `Public\SitemapController@index` | xml |

### B. Rute Panel Mitra (Role: `mitra`)
| URL | Method | Route Name | Middleware | Controller / Action |
| --- | --- | --- | --- | --- |
| `/mitra/login` | `GET` | `mitra.login` | `guest` | `Mitra\AuthController@showLogin` |
| `/mitra/login` | `POST` | `mitra.login.attempt` | `guest`, `throttle:auth` | `Mitra\AuthController@login` |
| `/mitra/logout` | `POST` | `mitra.logout` | `auth`, `role:mitra` | `Mitra\AuthController@logout` |
| `/mitra/dashboard` | `GET` | `mitra.dashboard` | `auth`, `role:mitra` | `Mitra\DashboardController@index` |
| `/mitra/penugasan/{assignment}` | `GET` | `mitra.assignments.show` | `auth`, `role:mitra` | `Mitra\AssignmentController@show` |
| `/mitra/penugasan/{assignment}/terima` | `POST` | `mitra.assignments.accept` | `auth`, `role:mitra` | `Mitra\AssignmentController@accept` |
| `/mitra/penugasan/{assignment}/tolak` | `POST` | `mitra.assignments.reject` | `auth`, `role:mitra` | `Mitra\AssignmentController@reject` |
| `/mitra/penugasan/{assignment}/status` | `PATCH` | `mitra.assignments.update-status` | `auth`, `role:mitra` | `Mitra\AssignmentController@updateStatus` |
| `/mitra/penugasan/{assignment}/bukti` | `GET` | `mitra.assignments.evidence` | `auth`, `role:mitra` | `Mitra\AssignmentController@evidence` *(stream disk privat)* |
| `/mitra/profil` | `GET` / `PATCH` | `mitra.profile` / `mitra.profile.update` | `auth`, `role:mitra` | `Mitra\ProfileController` |

### C. Rute Panel Admin (Role: `admin`)
| URL | Method | Route Name | Middleware | Controller / Action |
| --- | --- | --- | --- | --- |
| `/admin/login` | `GET` | `admin.login` | `guest` | `Admin\AuthController@showLogin` |
| `/admin/login` | `POST` | `admin.login.attempt` | `guest`, `throttle:auth` | `Admin\AuthController@login` |
| `/admin/logout` | `POST` | `admin.logout` | `auth`, `role:admin` | `Admin\AuthController@logout` |
| `/admin/dashboard` | `GET` | `admin.dashboard` | `auth`, `role:admin` | `Admin\DashboardController@index` |
| `/admin/router` | `GET` | `admin.router.index` | `auth`, `role:admin` | `Admin\RouterController@index` |
| `/admin/orders` | `GET` | `admin.orders.index` | `auth`, `role:admin` | `Admin\OrderController@index` |
| `/admin/orders/{order}` | `GET` | `admin.orders.show` | `auth`, `role:admin` | `Admin\OrderController@show` |
| `/admin/orders/{order}/assign` | `POST` | `admin.orders.assign` | `auth`, `role:admin` | `Admin\RouterController@assign` |
| `/admin/orders/{order}/status` | `PATCH` | `admin.orders.status` | `auth`, `role:admin` | `Admin\OrderController@updateStatus` |
| `/admin/orders/{order}/bukti` | `GET` | `admin.orders.evidence` | `auth`, `role:admin` | `Admin\OrderController@evidence` *(stream disk privat)* |
| `/admin/vendors` | `GET` | `admin.vendors.index` | `auth`, `role:admin` | `Admin\VendorController@index` |
| `/admin/vendors/{vendor}/verify` | `PATCH` | `admin.vendors.verify` | `auth`, `role:admin` | `Admin\VendorController@verify` |
| `/admin/categories` | `GET/POST/PATCH` | `admin.categories.*` | `auth`, `role:admin` | `Admin\CategoryController` |
| `/admin/areas` | `GET/POST/PATCH` | `admin.areas.*` | `auth`, `role:admin` | `Admin\AreaController` |
| `/admin/logs` | `GET` | `admin.logs.index` | `auth`, `role:admin` | `Admin\AuditLogController@index` |

> **Catatan Urutan Rute:** Pastikan `/mitra/login` dan `/mitra/dashboard` (serta `/mitra/penugasan/*`, `/mitra/profil`) didaftarkan **di atas** `/mitra/{slug}` di `routes/web.php`, atau batasi constraint `{slug}` agar tidak bertabrakan dengan segmen `login`, `logout`, `dashboard`, `penugasan`, dan `profil`.

---

## 2. Spesifikasi Detail Per Halaman

### 1. `/` — Beranda (`home`)
- **Tujuan:** Mengarahkan pelanggan langsung memesan atau mencari kategori jasa, sekaligus membuktikan transparansi direktori mitra terverifikasi tanpa dekorasi berlebihan.
- **Section Inti (ritme bervariasi):**
  1. **Split Hero Fungsional:** Kolom kiri berisi H1 jelas, proposisi nilai singkat, tautan sekunder `Lacak Tiket`; kolom kanan berisi panel ringkas *Pencarian / Permintaan Cepat* (pilih kategori + area → teruskan ke `/pesan`).
  2. **Quick-Request Bar / Ringkasan Operasional:** Strip horizontal `#F8FAFC` dengan border `#E2E8F0` menampilkan jumlah kategori aktif, jumlah mitra terverifikasi, dan jumlah area layanan (diambil langsung dari DB, `tabular-nums`, tanpa angka fiktif).
  3. **Daftar Kategori Jasa (Compact Grid / Directory Index):** Daftar ringkas kategori jasa dengan ikon garis, cakupan singkat, dan jumlah mitra aktif.
  4. **Alur Kerja 4 Langkah (Horizontal Timeline):** Pesan → Rotasi Mitra Tunggal → Konfirmasi & Pekerjaan → Selesai & Ulasan (memakai garis konektor, bukan kartu 3-kolom ulang).
  5. **Cuplikan Direktori Mitra (Tabel / Row List):** 5 baris mitra terverifikasi terbaru menampilkan nama bisnis, pemilik/tim, area, jumlah tim, dan rating (`tabular-nums`).
  6. **Blok Editorial Kemitraan:** Split 2 kolom (penjelasan kurasi YaJasa vs ajakan bergabung bagi pemilik usaha jasa).
- **CTA Utama:** `Pesan Jasa Sekarang` (`/pesan`) · Sekunder: `Lihat Semua Mitra` (`/mitra`), `Gabung Mitra` (`/gabung-mitra`).

### 2. `/kategori` — Indeks Kategori Jasa (`categories.index`)
- **Tujuan:** Menampilkan seluruh kategori layanan aktif agar pelanggan cepat menemukan jenis pekerjaan yang sesuai.
- **Section Inti:** *Header* ringkas + pencarian kata kunci kategori; daftar kategori berpola tabel/baris terstruktur (nama, deskripsi ringkas, jumlah mitra aktif, tombol lihat); *callout* *"Kategori belum tersedia?"* menuju `/pesan` atau WhatsApp.
- **CTA Utama:** Pilih kategori menuju `/kategori/{slug}` atau `Ajukan Permintaan Khusus` (`/pesan`).

### 3. `/kategori/{slug}` — Detail Kategori (`categories.show`)
- **Tujuan:** Halaman *landing* SEO & konversi untuk satu kategori jasa.
- **Section Inti:** *Breadcrumb*; header kategori + ringkasan jenis pekerjaan yang ditangani; estimasi cakupan biaya/mekanisme *(transparan, bukan janji harga mutlak)*; **daftar mitra terverifikasi khusus kategori tersebut** (filter area); FAQ spesifik kategori; CTA pemesanan ter-prefill (`?category={slug}`).
- **CTA Utama:** `Pesan Layanan [Nama Kategori]` (`/pesan?category={slug}`).

### 4. `/mitra` — Direktori Mitra (`vendors.index`)
- **Tujuan:** Transparansi jaringan mitra aktif YaJasa (tanpa membocorkan nomor telepon pribadi mitra untuk mencegah *bypass*).
- **Section Inti:** *Header* dengan penghitung dinamis *"Menampilkan X mitra terverifikasi (Y total personel/tim)"*; bar filter horizontal (Kategori, Area Layanan, Urutkan: Rating / Terbaru / Paling Berpengalaman); **tabel/daftar direktori responsif** (Nama Bisnis, Nama Pemilik, Kategori, Area, Ukuran Tim, Rating, Status Verifikasi); *pagination*.
- **CTA Utama:** `Lihat Profil` (`/mitra/{slug}`) dan `Pesan via YaJasa` (`/pesan`).

### 5. `/mitra/{slug}` — Profil Mitra (`vendors.show`)
- **Tujuan:** Menampilkan rekam jejak terverifikasi satu usaha mitra.
- **Section Inti:** *Breadcrumb*; header profil (Nama Bisnis, Nama Pemilik, *verification badge*, area & kategori, `team_size`, `completed_orders_count`, `rating_avg` — semua `tabular-nums`); deskripsi usaha & jam layanan; daftar ulasan pelanggan terverifikasi; catatan proteksi (*"Komunikasi & jadwal dikoordinasikan melalui YaJasa untuk jaminan pencatatan pesanan"*).
- **CTA Utama:** `Ajukan Pesanan` (`/pesan?vendor_ref={slug}` sebagai catatan preferensi opsional, tetap melewati Admin Router/aturan rotasi).

### 6. `/gabung-mitra` — Pendaftaran Mitra (`partner.register`)
- **Tujuan:** Mengumpulkan calon mitra usaha jasa untuk dikurasi admin.
- **Section Inti:** Split header (keuntungan & aturan anti-*bypass* yang jujur vs alur verifikasi 3 tahap); formulir terstruktur (`name`, `email`, `phone`, `password`, `business_name`, `owner_name`, `team_size`, pilih kategori, pilih area, alamat basis usaha, catatan pengalaman, persetujuan syarat kemitraan); panel syarat dokumen verifikasi.
- **CTA Utama:** `Kirim Pendaftaran Mitra` (`POST /gabung-mitra`).

### 7. `/cara-kerja` — Alur Layanan (`pages.how-it-works`)
- **Tujuan:** Menjelaskan alur pemesanan, *single-partner rotation*, penyamaran kontak sebelum *deal*, dan standar kualitas.
- **Section Inti:** *Vertical timeline* untuk pelanggan (4 langkah); *vertical timeline* untuk mitra (4 langkah); tabel perbandingan transparansi (*Sebelum Diterima* vs *Setelah Diterima*); FAQ singkat tentang rotasi dan pembatalan.
- **CTA Utama:** `Pesan Jasa` (`/pesan`) · Sekunder: `Gabung Mitra` (`/gabung-mitra`).

### 8. `/tentang-kami` — Tentang YaJasa (`pages.about`)
- **Tujuan:** Memperjelas identitas independen YaJasa (`yajasa.id`), prinsip kurasi, dan alamat resmi.
- **Section Inti:** Editorial singkat (`max-w-3xl`) visi & prinsip layanan; blok angka faktual dari sistem (atau keterangan transparan bila masih tahap awal); blok identitas & alamat resmi (**Jalan Waru No. 69, Cilangkap, Cipayung, Jakarta Timur**, WA `0812-9205-9125`).
- **CTA Utama:** `Hubungi Kami` (`/kontak`) atau `Pesan Jasa` (`/pesan`).

### 9. `/bantuan` — Pusat Bantuan / FAQ (`pages.help`)
- **Tujuan:** Menjawab pertanyaan umum pelanggan & mitra dengan bahasa ringkas.
- **Section Inti:** Filter topik (`Pelanggan`, `Pembayaran & Estimasi`, `Mitra & Penugasan`, `Keamanan Data`); daftar accordion `<details>/<summary>` (aksesibel tanpa JS berat); blok eskalasi ke WhatsApp resmi.
- **CTA Utama:** `Tanya via WhatsApp` (`0812-9205-9125`) atau `Kirim Pesan` (`/kontak`).

### 10. `/kontak` — Kontak Resmi (`pages.contact`)
- **Tujuan:** Kanal komunikasi resmi YaJasa.
- **Section Inti:** Split 2 kolom: kiri menampilkan alamat resmi, WA `0812-9205-9125`, email operasional, jam layanan; kanan menampilkan formulir kirim pesan (`name`, `phone`, `email`, `subject`, `message` dengan *honeypot* & *rate limit*).
- **CTA Utama:** `Kirim Pesan` (`POST /kontak`) & tombol `Chat WhatsApp`.

### 11. `/pesan` — Form Pemesanan Jasa (`orders.create`)
- **Tujuan:** Membuat tiket pesanan baru (`YJ-YYYYMMDD-XXXX`) dengan data lokasi dan keluhan yang jelas.
- **Section Inti:** Ringkasan langkah (3 poin singkat di sisi samping); formulir terkelompok:
  1. Layanan & Area (`category_id`, `service_area_id`, jadwal pilihan).
  2. Detail Pekerjaan (ringkasan masalah, catatan akses, estimasi anggaran opsional, unggah 1 foto keluhan opsional).
  3. Data Pemesan (`customer_name`, `customer_phone`, `customer_email` opsional, `address_detail`, patokan lokasi).
- **CTA Utama:** `Buat Tiket Pesanan` (`POST /pesan`) → diarahkan ke `/lacak?ticket=YJ-...` dengan pesan konfirmasi dan opsi tombol WA pra-isi.

### 12. `/lacak` — Pelacakan Tiket (`tracking.index`)
- **Tujuan:** Memungkinkan pelanggan memantau status tiket secara mandiri tanpa wajib login, serta mengirim ulasan setelah selesai.
- **Section Inti:** Form pencarian (`ticket_code` + **4 digit terakhir nomor telepon** untuk mencegah enumerasi); panel status pesanan (`<x-order.status-badge>`, `<x-order.ticket-code>`, `<x-order.timeline>`); info mitra ter-assign **tanpa nomor telepon langsung sebelum `deal_confirmed`**; form ulasan bintang 1–5 (hanya muncul bila `status = completed` dan belum diulas).
- **CTA Utama:** `Cek Status Tiket` (`POST /lacak`).

### 13. `/mitra/login` — Login Mitra (`mitra.login`)
- **Tujuan:** Akses terautentikasi ke panel operasional mitra.
- **Section Inti:** Layout autentikasi minimal satu kolom (`max-w-md`), logo YaJasa, form email/HP + password, toggle tampilkan password, catatan hanya untuk akun mitra yang sudah terdaftar, tautan ke `/gabung-mitra`.
- **CTA Utama:** `Masuk ke Panel Mitra`.

### 14. `/mitra/dashboard` — Panel Kerja Mitra (`mitra.dashboard`)
- **Tujuan:** Pusat penerimaan/penolakan penawaran tunggal (*single-partner offer*), pembaruan status pekerjaan, dan pengaturan ketersediaan.
- **Section Inti:** Header status verifikasi (`pending`/`verified`/`suspended`) + sakelar `Siap Menerima Tugas` (`is_available`); **Blok Prioritas Penawaran Aktif** (tampil paling atas dengan *countdown* `expires_at` dalam `tabular-nums`, detail area & keluhan, **kontak pelanggan disamarkan**, tombol `Terima` & `Tolak`); tabel riwayat penugasan; ringkasan metrik tugas bulan ini & rating (`tabular-nums`).
- **CTA Utama:** `Terima Penugasan` / `Tolak Penugasan` / `Perbarui Status`.

### 15. `/admin/login` — Login Admin (`admin.login`)
- **Tujuan:** Pintu masuk khusus operator/admin YaJasa.
- **Section Inti:** Form login bersih tanpa navigasi publik ramai, *rate limit* ketat, pesan error generik agar tidak membocorkan keberadaan akun.
- **CTA Utama:** `Masuk Panel Admin`.

### 16. `/admin/dashboard` — Panel Operasional Admin (`admin.dashboard`)
- **Tujuan:** Ringkasan operasional harian, antrean pesanan menunggu rotasi, pengajuan verifikasi mitra, dan akses cepat ke **Admin Router** (`/admin/router`).
- **Section Inti:** Strip KPI operasional (Pesanan Baru, Menunggu Respons Mitra, Kedaluwarsa / Perlu Rotasi Ulang, Mitra Menunggu Verifikasi — semua `tabular-nums`); tabel antrean pesanan prioritas dengan tombol `Assign Mitra`; daftar verifikasi mitra terbaru; tautan cepat ke *Audit Log* (`/admin/logs`).
- **CTA Utama:** `Buka Admin Router` (`/admin/router`).

---

## 3. Snippet Registrasi Rute (`routes/web.php`)

```php
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [Public\HomeController::class, 'index'])->name('home');
Route::get('/kategori', [Public\CategoryController::class, 'index'])->name('categories.index');
Route::get('/kategori/{slug}', [Public\CategoryController::class, 'show'])->name('categories.show');
Route::get('/gabung-mitra', [Public\PartnerRegistrationController::class, 'create'])->name('partner.register');
Route::post('/gabung-mitra', [Public\PartnerRegistrationController::class, 'store'])->middleware('throttle:public-form')->name('partner.store');
Route::get('/cara-kerja', [Public\PageController::class, 'howItWorks'])->name('pages.how-it-works');
Route::get('/tentang-kami', [Public\PageController::class, 'about'])->name('pages.about');
Route::get('/bantuan', [Public\PageController::class, 'help'])->name('pages.help');
Route::get('/kontak', [Public\PageController::class, 'contact'])->name('pages.contact');
Route::post('/kontak', [Public\PageController::class, 'storeContact'])->middleware('throttle:public-form')->name('pages.contact.store');
Route::get('/pesan', [Public\OrderController::class, 'create'])->name('orders.create');
Route::post('/pesan', [Public\OrderController::class, 'store'])->middleware('throttle:order-submit')->name('orders.store');
Route::get('/lacak', [Public\TrackingController::class, 'index'])->name('tracking.index');
Route::post('/lacak', [Public\TrackingController::class, 'lookup'])->middleware('throttle:tracking')->name('tracking.lookup');
Route::post('/lacak/{ticket_code}/review', [Public\TrackingController::class, 'storeReview'])->middleware('throttle:public-form')->name('tracking.review.store');

// Panel Mitra (WAJIB didefinisikan sebelum /mitra/{slug})
Route::prefix('mitra')->name('mitra.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Mitra\AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [Mitra\AuthController::class, 'login'])->middleware('throttle:auth')->name('login.attempt');
    });
    Route::middleware(['auth', 'role:mitra'])->group(function () {
        Route::post('/logout', [Mitra\AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [Mitra\DashboardController::class, 'index'])->name('dashboard');
        // ... penugasan & profil
    });
});

// Direktori Mitra Publik
Route::get('/mitra', [Public\VendorDirectoryController::class, 'index'])->name('vendors.index');
Route::get('/mitra/{slug}', [Public\VendorDirectoryController::class, 'show'])
    ->where('slug', '(?!login$|logout$|dashboard$|penugasan$|profil$)[a-z0-9-]+')
    ->name('vendors.show');

// Panel Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:auth')->name('login.attempt');
    });
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/router', [Admin\RouterController::class, 'index'])->name('router.index');
        // ... orders, vendors, categories, areas, logs
    });
});
```
