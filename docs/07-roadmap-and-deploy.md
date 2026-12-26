# 07 — Roadmap 7 Tahap, Seeders & Panduan Deploy

Dokumen ini memuat rencana eksekusi berurutan **7 tahap** untuk membangun **YaJasa (`yajasa.id`)** hingga siap tayang di server Linux/Nginx/SSL, lengkap dengan *checklist* verifikasi tiap tahap, rancangan *seeder* awal, dan SOP *backup*.

---

## 1. Roadmap Implementasi 7 Tahap

### Tahap 1 — Fondasi Repository, Brand & Design System `[SELESAI]`
- [x] Perbarui `.env.example` & `config/app.php` (`APP_NAME=YaJasa`, `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`, `timezone => 'Asia/Jakarta'`).
- [x] Buat `config/yajasa.php` (identitas resmi, WA `0812-9205-9125`, alamat Cilangkap, parameter rotasi).
- [x] Perbarui `vite.config.js` dan `resources/css/app.css` agar memakai `Plus Jakarta Sans` dan token Tailwind v4 (`@theme` sesuai [`01-design-system.md`](01-design-system.md)).
- [x] Siapkan slot aset di `public/images/README.md` *(penempatan file final logo & `og-yajasa.png` tetap dilakukan manual sebelum go-live)*.
- [x] Buat `layouts/app.blade.php` + komponen `<x-navbar />`, `<x-footer />`, `<x-wa-floating />`, serta komponen dasar `<x-ui.*>`.
- **Verifikasi:** `npm run build` sukses; teks pada `#F57C00` memakai `#0A2E63`/`#0F172A`; tidak ada entitas terlarang.

### Tahap 2 — Database, Enum, Model & Seeders `[SELESAI]`
- [x] Buat PHP Backed Enum di `app/Enums/` (`UserRole`, `VerificationStatus`, `OrderStatus`, `AssignmentStatus`).
- [x] Buat 9 migration (`users` extension, `categories`, `service_areas`, `vendors`, `category_vendor`, `service_area_vendor`, `orders`, `order_assignments`, `order_logs`, `reviews`, `contact_messages`) dengan indeks pendek kompatibel SQLite & MySQL.
- [x] Bangun model Eloquent + relasi + atribut Laravel 13 `#[Fillable]`/`#[Hidden]` + `OrderCodeService` (`YJ-YYYYMMDD-XXXX`).
- [x] Buat seeders idempoten (`CategorySeeder`, `ServiceAreaSeeder`, `AdminUserSeeder` dari `.env`, `DemoDataSeeder` dengan `is_demo = true`).
- **Verifikasi:** `migrate:fresh --seed` (2×), `db:seed` (double-seed), dan `migrate:rollback --step=9` lulus penuh.

### Tahap 3 — Halaman Publik, SEO & Form Pemesanan / Pelacakan `[SELESAI]`
- [x] Implementasikan 13 rute & controller publik (`/`, `/kategori`, `/kategori/{slug}`, `/mitra`, `/mitra/{slug}`, `/gabung-mitra`, `/cara-kerja`, `/tentang-kami`, `/bantuan`, `/kontak`, `/pesan`, `/lacak`, `/sitemap.xml`).
- [x] Tambahkan `OrderCodeService`, `EvidenceUploadService`, `FormRequest`, *rate limiter* (`auth`, `order-submit`, `tracking`, `public-form`).
- [x] Pasang metadata OpenGraph & JSON-LD (`Organization`, `BreadcrumbList`, `FAQPage`, `Service`).
- [x] Tambahkan halaman error bertema YaJasa (`403`, `404`, `419`, `429`, `500`).
- **Verifikasi:** `PublicPagesTest` lulus; kontak pribadi mitra tidak pernah bocor di `/mitra` maupun `/mitra/{slug}`.

### Tahap 4 — Autentikasi, RBAC & Pendaftaran/Kurasi Mitra `[SELESAI]`
- [x] Implementasikan middleware `EnsureUserHasRole` (`role:mitra`, `role:admin`, cek `is_active`), `redirectGuestsTo()`, `VendorPolicy`, dan `OrderPolicy`.
- [x] Implementasikan `POST /gabung-mitra`, `/mitra/login`, `/admin/login`, logout, regenerasi sesi, `/mitra/dashboard`, dan `/mitra/profil`.
- [x] Implementasikan `/admin/vendors` (verifikasi `verified` / `rejected` / `suspended` dengan catatan wajib dan log `vendor_verification_changed`).
- **Verifikasi:** `AuthAndVendorCurationTest` lulus penuh.

### Tahap 5 — Inti Bisnis: Admin Router, Single-Partner Rotation & Anti-Bypass `[SELESAI]`
- [x] Bangun `OrderRoutingService` (*deadlock-free lock order*: `orders` → `order_assignments`), `ContactMaskingService`, `OrderLogService` (termasuk `bypass_flag`), dan `VendorRatingService`.
- [x] Implementasikan `/admin/router`, `/admin/orders`, `/admin/orders/{order}`, `/admin/logs`, serta `/mitra/penugasan/{assignment}` (*countdown* `expires_at`, terima/tolak, progres kerja, upload bukti privat).
- [x] Bangun command `php artisan yajasa:expire-offers` dan jadwalkan tiap menit di `routes/console.php`.
- [x] Hubungkan `POST /lacak/{ticket_code}/review` (verifikasi `phone_last4`, 1 ulasan per tiket `completed`) dan pembatalan otomatis *offer* saat mitra di-*suspend*.
- **Verifikasi:** `OrderRoutingAndReviewTest` lulus penuh.

### Tahap 6 — Pengujian Otomatis, Audit Keamanan & QA Menyeluruh `[SELESAI]`
- [x] Tambahkan middleware `AddSecurityHeaders` (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`) pada stack `web`.
- [x] Hapus file orphan `resources/views/welcome.blade.php` dan audit `{!! ... !!}` / sisa debug (`0` temuan tidak aman).
- [x] Tambahkan `SecurityAndQaTest` (isolasi lintas mitra & pelanggan, upload file ilegal, *honeypot*, *rate limit* `429`, transisi status ilegal, dan *security headers*).
- [x] Jalankan `php artisan test`, `./vendor/bin/pint --test`, `npm run build`, dan audit *denylist*.

### Tahap 7 — Persiapan Produksi, Deploy Linux/Nginx/SSL & Monitoring `[ARTEFAK SIAP · EKSEKUSI SERVER MANUAL]`
- [x] Aset final di `public/images/` (`logo-yajasa.png`, `logo-yajasa-light.png`, `og-yajasa.png` 1200×630px, `favicon-32x32.png`, `apple-touch-icon.png`).
- [x] Artefak deploy di `deploy/`: `nginx-yajasa.conf`, `yajasa-scheduler.cron`, `backup-yajasa.sh`, `deploy.sh`, dan `env.production.example`.
- [x] Validasi lokal `config:cache`, `route:cache`, `view:cache`, `schedule:list`, serta isolasi `storage/app/private/evidence/`.
- [ ] Eksekusi server produksi Linux (`yajasa.id`): `.env` produksi, `composer install --no-dev`, MySQL migrate + seeder non-demo, Nginx + SSL Certbot, cron scheduler, backup harian, dan *smoke test* live.

---

## 2. Rancangan Seeders Awal

Semua data contoh **wajib** diberi penanda `is_demo = true` dan **tidak boleh** memakai nama *placeholder* klise (`John Doe`, `PT Maju Jaya`) atau merek terlarang.

| Seeder | Tujuan | Isi Awal yang Direkomendasikan |
| --- | --- | --- |
| `CategorySeeder` | Kategori jasa awal | 6–8 kategori nyata (mis. `Perbaikan AC`, `Instalasi Listrik`, `Pipa & Sanitasi`, `Tukang Bangunan & Renovasi`, `Kebersihan Rumah & Kantor`, `Servis Pompa Air`) dengan slug bersih & `estimate_note` wajar |
| `ServiceAreaSeeder` | Cakupan wilayah awal | Kecamatan/wilayah prioritas Jakarta Timur & sekitarnya (mis. `Cipayung`, `Ciracas`, `Pasar Rebo`, `Duren Sawit`, `Makasar`, `Kramat Jati`, `Depok`, `Bekasi`) — mudah diperluas admin |
| `AdminUserSeeder` | Akun admin awal | Email & password **diambil dari `.env`** (`YAJASA_ADMIN_EMAIL`, `YAJASA_ADMIN_PASSWORD`) — jangan pernah *hardcode* password produksi di repository! |
| `DemoDataSeeder` *(hanya `local`/`staging`)* | Uji alur direktori & rotasi | 4–6 mitra contoh dengan `is_demo = true` (kombinasi `verified`, `pending`, `team_size` berbeda, `last_assigned_at` bervariasi) + beberapa pesanan di status `new`, `awaiting_partner`, `completed`. **Jangan** dijalankan di produksi (`if (! app()->isProduction())`). |

---

## 3. Panduan Deploy (Linux / Nginx / SSL / Backup)

### A. Kebutuhan Server Minimal
- Ubuntu 22.04 / 24.04 LTS (2 vCPU, 2–4 GB RAM untuk tahap awal).
- PHP `8.3` atau `8.4` (`php-fpm`, `php-cli`, `php-mbstring`, `php-xml`, `php-curl`, `php-zip`, `php-intl`, `php-gd`, `php-mysql` atau `php-pgsql`, `php-bcmath`, `php-sqlite3` untuk test opsional).
- Composer 2, Node.js 20/22 LTS (untuk `npm run build` saat deploy), Nginx, MySQL 8+ / MariaDB 10.6+, Certbot.

### B. Variabel `.env` Produksi Kritis
```dotenv
APP_NAME=YaJasa
APP_ENV=production
APP_KEY=base64:...   # generate dengan php artisan key:generate
APP_DEBUG=false
APP_URL=https://yajasa.id
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=yajasa_prod
DB_USERNAME=yajasa_user
DB_PASSWORD=...

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local

YAJASA_OFFER_TIMEOUT_MINUTES=15
YAJASA_AUTO_ROTATE_ON_REJECT=true
YAJASA_AUTO_ROTATE_ON_TIMEOUT=true
YAJASA_MAX_ATTEMPTS_PER_ROUND=5
YAJASA_CONTACT_EMAIL=halo@yajasa.id
```

### C. Konfigurasi Nginx (`/etc/nginx/sites-available/yajasa.id`)
```nginx
server {
    listen 80;
    listen [::]:80;
    server_name yajasa.id www.yajasa.id;
    return 301 https://yajasa.id$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name yajasa.id;
    root /var/www/yajasa.id/public;
    index index.php;

    ssl_certificate     /etc/letsencrypt/live/yajasa.id/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/yajasa.id/privkey.pem;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    client_max_body_size 6M;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### D. Perintah Build & Deploy Standar
```bash
cd /var/www/yajasa.id
php artisan down --retry=60

git pull origin main
composer install --no-dev --prefer-dist --optimize-autoloader
npm ci && npm run build

php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan queue:restart

chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

php artisan up
```

### E. Scheduler Cron (Wajib untuk Offer Timeout)
Tambahkan pada `crontab -e -u www-data`:
```cron
* * * * * cd /var/www/yajasa.id && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
```
*(Jika memakai `QUEUE_CONNECTION=database` untuk notifikasi email/job asinkron, jalankan `php artisan queue:work --sleep=3 --tries=3 --max-time=3600` di bawah **Supervisor**.)*

### F. SSL & Perpanjangan Otomatis
```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d yajasa.id -d www.yajasa.id
sudo certbot renew --dry-run
```

### G. Strategi Backup & Retensi
1. **Backup Database Harian (02:00 WIB):** `mysqldump --single-transaction --routines --triggers yajasa_prod | gzip > /var/backups/yajasa/db-$(date +%F).sql.gz` (chmod `600`, simpan minimal 14 hari lokal + salin terenkripsi ke *object storage* eksternal).
2. **Backup File Privat Bukti (`storage/app/private/evidence/`):** `tar -czf` mingguan + sinkronisasi harian *incremental* (mis. `rclone` ke bucket privat).
3. **Uji Restore Berkala:** Minimal sebulan sekali, impor satu *dump* terbaru ke database sementara untuk memastikan file tidak korup.

---

## 4. Checklist Go-Live Akhir

- [ ] Seluruh `is_demo = true` telah dibersihkan dari database produksi.
- [ ] Akun admin produksi aktif dengan password kuat & `AdminUserSeeder` tidak menyimpan kredensial di repo.
- [ ] `APP_DEBUG=false`, HTTPS redirect aktif (`www` → non-`www`), `/up` mengembalikan `200 OK`.
- [ ] Cron `schedule:run` berjalan (cek `php artisan schedule:list` dan pastikan `yajasa:expire-offers` aktif).
- [ ] Pengujian *end-to-end* langsung di produksi: buat 1 tiket uji → assign → tolak/timeout → terima → selesai → hapus/arsipkan data uji sesuai SOP.
- [ ] Tidak ada entitas atau merek terlarang di seluruh halaman, metadata, footer, dan `sitemap.xml`.
- [ ] Backup pertama sudah tersimpan di luar server utama.
