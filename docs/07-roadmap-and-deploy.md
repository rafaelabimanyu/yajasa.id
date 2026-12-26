# 07 — Roadmap 7 Tahap, Seeders & Panduan Deploy

Dokumen ini memuat rencana eksekusi berurutan **7 tahap** untuk membangun **YaJasa (`yajasa.id`)** hingga siap tayang di server Linux/Nginx/SSL, lengkap dengan *checklist* verifikasi tiap tahap, rancangan *seeder* awal, dan SOP *backup*.

---

## 1. Roadmap Implementasi 7 Tahap

### Tahap 1 — Fondasi Repository, Brand & Design System
- Perbarui `.env.example` & `config/app.php` (`APP_NAME=YaJasa`, `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`, `timezone => 'Asia/Jakarta'`).
- Buat `config/yajasa.php` (identitas resmi, WA `0812-9205-9125`, alamat Cilangkap, parameter rotasi).
- Perbarui `vite.config.js` dan `resources/css/app.css` agar memakai `Plus Jakarta Sans` dan token Tailwind v4 (`@theme` sesuai [`01-design-system.md`](01-design-system.md)).
- Tambahkan aset logo resmi YaJasa ke `public/images/` (dan gambar `og-yajasa.png` 1200×630px).
- Buat `layouts/app.blade.php` + komponen `<x-layout.navbar>`, `<x-layout.footer>`, `<x-layout.whatsapp-fab>`, serta komponen dasar `<x-ui.*>`.
- **Verifikasi:** `npm run build` sukses; teks pada `#F57C00` memakai `#0A2E63`/`#0F172A`; tidak ada entitas terlarang; responsif 360px → 1440px.

### Tahap 2 — Database, Enum, Model & Seeders
- Buat PHP Backed Enum di `app/Enums/` (`UserRole`, `VerificationStatus`, `OrderStatus`, `AssignmentStatus`).
- Buat migration tambahan untuk `users`, plus tabel `categories`, `service_areas`, `vendors`, `category_vendor`, `service_area_vendor`, `orders`, `order_assignments`, `order_logs`, `reviews` (dan `contact_messages`).
- Bangun model Eloquent + relasi + atribut Laravel 13 `#[Fillable]`/`#[Hidden]`.
- Buat seeders awal (lihat Bagian 2).
- **Verifikasi:** `php artisan migrate:fresh --seed` berhasil di SQLite & MySQL; uji `php artisan migrate:rollback` dan migrate ulang.

### Tahap 3 — Halaman Publik, SEO & Form Pemesanan / Pelacakan
- Implementasikan rute & controller publik: `/`, `/kategori`, `/kategori/{slug}`, `/mitra`, `/mitra/{slug}`, `/cara-kerja`, `/tentang-kami`, `/bantuan`, `/kontak`, `/pesan`, `/lacak`.
- Tambahkan `OrderCodeService`, `EvidenceUploadService`, `VendorRatingService`, `FormRequest`, *rate limiter*, dan `sitemap.xml` / `robots.txt`.
- Pasang metadata OpenGraph & JSON-LD sesuai [`05-content-and-seo-spec.md`](05-content-and-seo-spec.md).
- Tambahkan halaman error bertema YaJasa (`403`, `404`, `419`, `500`).
- **Verifikasi:** Seluruh 12 rute publik merender status `200`, tidak ada *layout* kartu 3 kolom monoton, *empty/loading/error state* tersedia, form `/pesan` membuat tiket unik dan dapat dilacak di `/lacak`.

### Tahap 4 — Autentikasi, RBAC & Pendaftaran/Kurasi Mitra
- Implementasikan middleware `EnsureUserHasRole` (`role:mitra`, `role:admin`) dan daftarkan di `bootstrap/app.php`.
- Implementasikan `/gabung-mitra`, `/mitra/login`, `/admin/login`, logout, regenerasi sesi, dan `/mitra/profil`.
- Implementasikan `/admin/vendors` (verifikasi `verified` / `rejected` / `suspended` dengan catatan wajib).
- **Verifikasi:** Mitra `pending` tidak muncul di `/mitra` publik; mitra tidak bisa membuka `/admin/*`; login gagal ter-*throttle*.

### Tahap 5 — Inti Bisnis: Admin Router, Single-Partner Rotation & Anti-Bypass
- Bangun `OrderRoutingService`, `ContactMaskingService`, dan `OrderLogService`.
- Implementasikan `/admin/router`, `/admin/orders`, `/admin/orders/{order}`, dan `/admin/logs`.
- Implementasikan `/mitra/dashboard` (penawaran aktif + *countdown* `expires_at`, tombol `Terima`/`Tolak`, pembaruan status `in_progress`/`completed`, sakelar `is_available`).
- Bangun command `php artisan yajasa:expire-offers` dan jadwalkan tiap menit di `routes/console.php`.
- **Verifikasi:** Hanya ada 1 offer aktif per pesanan; *reject* dan *timeout* merotasi otomatis ke mitra berikut; kontak tersamarkan sebelum `accepted` dan terbuka hanya setelah `accepted`; `order_logs` mencatat seluruh jejak.

### Tahap 6 — Pengujian Otomatis, Audit Keamanan & QA Menyeluruh
- Tulis Feature & Unit tests PHPUnit untuk seluruh skenario di [`06-security-and-qa.md`](06-security-and-qa.md) (rotasi, *reject*, *timeout*, *exhausted*, *reset round*, masking, RBAC, upload privat, review).
- Jalankan audit kata terlarang di `resources/views/`, `database/seeders/`, `config/`, dan `app/`.
- Jalankan `./vendor/bin/pint --test`, `php artisan test`, dan `npm run build`.
- **Verifikasi:** Seluruh test hijau, nol pelanggaran Pint, uji manual alur lengkap dari HP/desktop (*mobile-first*).

### Tahap 7 — Persiapan Produksi, Deploy Linux/Nginx/SSL & Monitoring
- Konfigurasi server Linux, PHP 8.3+ FPM, MySQL/MariaDB, Nginx, Certbot SSL, Cron scheduler, dan backup harian (lihat Bagian 3).
- Uji *smoke test* produksi: `/` `200`, SSL valid, form `/pesan` & `/lacak`, `/up` *health check*, cron `yajasa:expire-offers` berjalan, tidak ada `APP_DEBUG=true`.
- **Verifikasi:** Daftar cek go-live (Bagian 4) tercentang 100%, *backup* pertama berhasil diuji *restore* di lingkungan staging/lokal.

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
