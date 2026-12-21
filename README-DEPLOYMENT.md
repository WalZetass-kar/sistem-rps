# Panduan Deployment ke DomaiNesia / cPanel

## Persiapan

### Persyaratan Hosting
- PHP 8.2 atau lebih baru
- MySQL / MariaDB
- Ekstensi PHP: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd`
- Composer (opsional, jika tersedia di terminal hosting)

---

## Metode A: Folder Laravel di Luar public_html (Direkomendasikan)

Struktur ini lebih aman karena file `.env` dan kode aplikasi tidak bisa diakses publik.

### Langkah 1: Upload File

Melalui **File Manager cPanel** atau **FTP**:

```
home/
├── public_html/          ← isi dengan konten folder public/ Laravel
│   ├── index.php         ← DIMODIFIKASI (lihat langkah 3)
│   ├── .htaccess
│   ├── css/, js/, dll.
└── sistem-rps/           ← upload seluruh folder Laravel di sini
    ├── app/
    ├── bootstrap/
    ├── config/
    ├── database/
    ├── resources/
    ├── routes/
    ├── storage/
    ├── vendor/
    ├── .env
    └── ...
```

**Cara upload:**
1. Buat folder `sistem-rps` di luar `public_html` (sejajar dengan `public_html`)
2. Upload semua file Laravel ke folder `sistem-rps/` **kecuali** folder `public/`
3. Upload isi folder `public/` Laravel ke `public_html/`

### Langkah 2: Modifikasi index.php di public_html

Edit file `public_html/index.php`, ubah path menjadi:

```php
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../sistem-rps/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../sistem-rps/vendor/autoload.php';

(require_once __DIR__.'/../sistem-rps/bootstrap/app.php')
    ->handleRequest(Request::capture());
```

### Langkah 3: Buat Database MySQL

Di cPanel → **MySQL Databases**:
1. Buat database baru, contoh: `username_sistemrps`
2. Buat user MySQL baru
3. Assign user ke database dengan **All Privileges**
4. Catat: nama database, username, password

### Langkah 4: Konfigurasi .env

Upload file `.env` ke folder `sistem-rps/` (bukan public_html):

```env
APP_NAME="Sistem RPS LP3I Pekanbaru"
APP_ENV=production
APP_KEY=                          # akan diisi setelah generate
APP_DEBUG=false
APP_URL=https://namadomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=username_sistemrps
DB_USERNAME=username_dbuser
DB_PASSWORD=password_db

SESSION_DRIVER=file
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
```

### Langkah 5: Generate APP_KEY

Jika hosting menyediakan **Terminal** (SSH):

```bash
cd ~/sistem-rps
php artisan key:generate
```

Jika tidak ada terminal, generate key secara manual:
1. Buka https://generate-random.org/laravel-key-generator
2. Copy key yang dihasilkan
3. Paste ke `.env` pada `APP_KEY=base64:xxxxx`

### Langkah 6: Jalankan Migration

Via **Terminal cPanel**:

```bash
cd ~/sistem-rps
php artisan migrate --seed --force
```

Jika tidak ada terminal, import SQL dump:
1. Jalankan `php artisan migrate --seed` di lokal
2. Export database lokal: `mysqldump -u root sistem_rps > dump.sql`
3. Import di cPanel → **phpMyAdmin** → Import

### Langkah 7: Storage Link

```bash
cd ~/sistem-rps
php artisan storage:link
```

Atau buat symlink manual di cPanel File Manager:
- `public_html/storage` → `../sistem-rps/storage/app/public`

### Langkah 8: Set Permission

```bash
chmod -R 755 ~/sistem-rps/storage
chmod -R 755 ~/sistem-rps/bootstrap/cache
```

Di cPanel File Manager: klik kanan folder → **Change Permissions** → 755

---

## Metode B: Semua File di public_html

Gunakan jika hosting tidak mengizinkan folder di luar `public_html`.

### Langkah 1: Upload Semua File

Upload seluruh project Laravel ke `public_html/`:

```
public_html/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/          ← JANGAN hapus, tapi isi juga di root
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env
├── index.php        ← buat file ini (lihat di bawah)
└── .htaccess        ← buat file ini (lihat di bawah)
```

### Langkah 2: Buat index.php di root public_html

```php
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/vendor/autoload.php';

(require_once __DIR__.'/bootstrap/app.php')
    ->handleRequest(Request::capture());
```

### Langkah 3: Buat .htaccess di root public_html

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule ^(.*)$ /public/$1 [L,QSA]
</IfModule>
```

### Langkah 4: Proteksi File Sensitif

Tambahkan di `.htaccess`:

```apache
# Blokir akses ke file sensitif
<FilesMatch "^\.env">
    Order allow,deny
    Deny from all
</FilesMatch>

<FilesMatch "composer\.(json|lock)$">
    Order allow,deny
    Deny from all
</FilesMatch>
```

---

## Pengaturan PHP Version di cPanel

1. Login cPanel
2. Cari **Select PHP Version** atau **MultiPHP Manager**
3. Pilih PHP **8.2** atau **8.3**
4. Aktifkan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `gd`, `fileinfo`, `zip`

---

## Mengatasi Error Umum

### Error 500 Internal Server Error

1. Cek file `.env` sudah ada dan `APP_KEY` sudah diisi
2. Set `APP_DEBUG=true` sementara untuk melihat error detail
3. Cek permission folder `storage/` dan `bootstrap/cache/` → harus 755
4. Cek log error: `storage/logs/laravel.log`
5. Pastikan PHP version 8.2+

### Error "No application encryption key"

```bash
php artisan key:generate
```
Atau isi manual `APP_KEY` di `.env`.

### Error Database Connection

1. Pastikan nama database, username, password di `.env` benar
2. Di shared hosting, `DB_HOST` biasanya `localhost`
3. Pastikan user MySQL sudah di-assign ke database

### Error 403 Forbidden

1. Cek `.htaccess` sudah ada di `public_html/`
2. Pastikan `mod_rewrite` aktif (hubungi support hosting)
3. Cek permission file: file harus 644, folder harus 755

### Halaman Blank / White Screen

1. Set `APP_DEBUG=true` di `.env`
2. Cek `storage/logs/laravel.log`
3. Pastikan semua ekstensi PHP yang dibutuhkan aktif

### Error "Class not found"

```bash
composer dump-autoload
```

---

## Checklist Deployment

- [ ] PHP 8.2+ aktif
- [ ] Ekstensi PHP lengkap
- [ ] File `.env` sudah dikonfigurasi
- [ ] `APP_KEY` sudah diisi
- [ ] `APP_DEBUG=false` di production
- [ ] Database sudah dibuat dan dikonfigurasi
- [ ] Migration sudah dijalankan
- [ ] Permission `storage/` dan `bootstrap/cache/` = 755
- [ ] Storage link sudah dibuat
- [ ] `.htaccess` ada di public_html
- [ ] Test login dengan akun dummy

---

## Kontak Support DomaiNesia

- Live Chat: https://www.domainesia.com
- Tiket Support: https://client.domainesia.com
- Dokumentasi: https://www.domainesia.com/panduan/
