# Sistem RPS Politeknik LP3I Pekanbaru

Sistem Informasi Rencana Pembelajaran Semester berbasis **Laravel 11**, siap deploy ke shared hosting DomaiNesia/cPanel.

---

## Teknologi

| Komponen | Versi |
|---|---|
| PHP | 8.2+ |
| Laravel | 11 |
| Database | MySQL / MariaDB |
| Frontend | Bootstrap 5 + Bootstrap Icons |
| PDF | barryvdh/laravel-dompdf |
| Excel | maatwebsite/excel |
| QR Code | simplesoftwareio/simple-qrcode |
| Testing | PHPUnit 11 |

---

## Instalasi Lokal

```bash
git clone / extract project
cd sistem-rps

composer install
cp .env.example .env
php artisan key:generate

# Edit .env: DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan migrate --seed
php artisan storage:link
php artisan test
php artisan serve
```

Akses: **http://localhost:8000**

---

## Akun Default

| Role | Email | Password |
|---|---|---|
| Super Admin | admin@lp3ipekanbaru.ac.id | password123 |
| Admin Prodi | prodi@lp3ipekanbaru.ac.id | password123 |
| Dosen | dosen@lp3ipekanbaru.ac.id | password123 |
| Mahasiswa | mahasiswa@lp3ipekanbaru.ac.id | password123 |

---

## Struktur Database

### Tabel Utama

| Tabel | Keterangan |
|---|---|
| `users` | Semua user (4 role) |
| `program_studi` | Data program studi |
| `dosen` | Profil dosen |
| `mahasiswa` | Profil mahasiswa |
| `mata_kuliah` | Data mata kuliah |
| `kurikulum` | Manajemen kurikulum (OBE, MBKM, dll) |
| `cpl` | Capaian Pembelajaran Lulusan (relasional) |
| `cpmk` | Capaian Pembelajaran Mata Kuliah |
| `sub_cpmk` | Sub CPMK |
| `rps` | Data RPS utama |
| `rps_details` | Detail 16 pertemuan |
| `rps_cpl` | Pivot RPS ↔ CPL |
| `rps_cpmk` | Pivot RPS ↔ CPMK |
| `rps_sub_cpmk` | Pivot RPS ↔ Sub CPMK |
| `rps_revisions` | Riwayat revisi & approval |
| `activity_logs` | Audit log semua aktivitas |
| `campus_settings` | Identitas kampus (nama, logo, alamat, dll) |
| `templates_rps` | Template format PDF |
| `document_numbers` | Auto-increment nomor dokumen per prodi/tahun |
| `digital_signatures` | Tanda tangan digital dosen/validator |
| `backup_histories` | Riwayat backup database |

---

## Role & Hak Akses

### Super Admin
- Kelola semua data (user, prodi, dosen, mahasiswa, MK, kurikulum)
- Kelola CPL/CPMK/Sub CPMK
- Review & approve semua RPS
- Pengaturan identitas kampus
- Backup database
- Import data Excel
- Export laporan

### Admin Prodi
- Kelola data prodi sendiri (dosen, mahasiswa, MK, kurikulum)
- Kelola CPL/CPMK prodi
- Review & approve RPS prodi
- Import data Excel
- Export laporan prodi

### Dosen
- Buat, edit, submit RPS
- Lihat status validasi
- Cetak PDF RPS
- Upload tanda tangan digital
- Duplikat RPS semester sebelumnya

### Mahasiswa
- Lihat RPS yang sudah disetujui (filter otomatis by prodi)
- Download PDF RPS

---

## Alur Workflow RPS

```
Dosen Buat RPS (Draft)
        ↓
Dosen Submit → Status: "Diajukan"
        ↓
Admin Prodi / Super Admin Review
        ↓
    ┌───┴───┐
  Setuju   Revisi
    ↓         ↓
"Disetujui"  "Revisi" → Dosen Edit → Submit lagi
    ↓
PDF tersedia untuk mahasiswa
```

Setiap perubahan status tersimpan di `rps_revisions` dengan catatan, user, dan timestamp.

---

## Fitur Lengkap

### Manajemen Data
- ✅ CRUD Program Studi, Dosen, Mahasiswa, Mata Kuliah
- ✅ Manajemen Kurikulum (OBE, MBKM, dll) per prodi
- ✅ CPL/CPMK/Sub CPMK relasional (bukan text biasa)
- ✅ Import data via Excel (Mahasiswa, Dosen, Mata Kuliah)
- ✅ Download template CSV untuk import

### RPS
- ✅ Form RPS lengkap (data umum, CPL/CPMK relasional, 16 pertemuan)
- ✅ Auto-save draft setiap 30 detik
- ✅ AJAX load CPMK berdasarkan mata kuliah
- ✅ Nomor dokumen otomatis (format: RPS/PRODI/TAHUN/001)
- ✅ Duplikat RPS dari semester sebelumnya
- ✅ Workflow: Draft → Diajukan → Revisi → Disetujui
- ✅ Riwayat revisi lengkap dengan catatan

### PDF & Export
- ✅ PDF format LP3I (kop, identitas MK, pengesahan, CPL, tabel 16 pertemuan, evaluasi)
- ✅ Tanda tangan digital di PDF (upload PNG transparan)
- ✅ Nomor dokumen otomatis di PDF
- ✅ Export daftar RPS ke Excel
- ✅ Komponen evaluasi & kriteria evaluasi di PDF

### Pengaturan
- ✅ Identitas kampus (nama, logo, alamat, direktur, kaprodi, header/footer PDF)
- ✅ Tanda tangan digital per user
- ✅ Backup database manual + download

### Keamanan
- ✅ Middleware role-based access
- ✅ Form Request validation
- ✅ CSRF protection
- ✅ Password bcrypt
- ✅ Activity log semua aksi
- ✅ Filter otomatis data per role

---

## Deployment DomaiNesia

Lihat **README-DEPLOYMENT.md** untuk panduan lengkap.

Ringkasan:
1. Upload folder Laravel ke luar `public_html` (misal: `~/sistem-rps/`)
2. Upload isi folder `public/` ke `public_html/`
3. Edit `public_html/index.php` — ubah path ke `../sistem-rps/`
4. Buat database MySQL di cPanel
5. Upload `.env` dengan konfigurasi database
6. Generate APP_KEY via terminal atau manual
7. Import SQL dump atau jalankan `php artisan migrate --seed`
8. Set permission `storage/` dan `bootstrap/cache/` → 755
9. Set PHP version 8.2+ di cPanel

---

## Dokumentasi API AJAX

| Endpoint | Method | Parameter | Response |
|---|---|---|---|
| `/ajax/cpmk` | GET | `mata_kuliah_id` | Array CPMK |
| `/ajax/cpl` | GET | `prodi_id` | Array CPL |
| `/rps/{id}/autosave` | POST | field-field RPS | `{saved: true, time: "HH:MM:SS"}` |

---

## Internal API

- Base path utama: `/api/v1`
- Endpoint:
  - `GET /api/v1/rps`
  - `GET /api/v1/stats`
- Autentikasi: `Authorization: Bearer YOUR_TOKEN`
- Token disimpan secara hashed dan hanya ditampilkan sekali saat dibuat
- Query parameter `?token=` tidak didukung

---

## Testing

Menjalankan test:

```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS sistem_rps_test;"
php artisan test
```

Coverage test saat ini fokus pada:
- login dasar
- scope akses role/prodi
- keamanan API token
- restore versi RPS
