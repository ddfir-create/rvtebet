# Panduan Lengkap Deploy Aplikasi & Database ke cPanel (Niagahoster) — `rvtebet.id`

Panduan ini menjelaskan langkah demi langkah untuk memindahkan aplikasi **`rvt-v2` (Laravel 12 + React/Vite)** beserta database MySQL ke shared hosting **cPanel (Niagahoster)** untuk domain **`https://rvtebet.id`**.

---

## 1. Persiapan di Komputer Lokal (Sebelum Upload)

### A. Build Aset Frontend Terbaru
Pastikan folder `public/build/` berisi hasil kompilasi produksi terbaru (shared hosting cPanel tidak perlu menjalankan `npm run dev`):

```bash
npm run build
```

### B. Export Database Lokal (`rvt_v2`)
Jika Anda ingin membawa seluruh data yang sudah ada di lokal (93 vaksin, jam kerja, sample pasien, token Fonnte):
1. Buka `http://localhost/phpmyadmin` di komputer lokal.
2. Pilih database **`rvt_v2`**.
3. Klik tab **Export** → pilih metode **Quick** → format **SQL** → klik **Export** (akan terunduh file misalnya `rvt_v2.sql`).

### C. Siapkan File `.zip` Project
Kompres folder `rvt-v2` menjadi `rvt-v2.zip` dengan ketentuan:
- **Wajib disertakan:** `app/`, `bootstrap/`, `config/`, `database/`, `public/` *(termasuk `public/build/`)*, `resources/`, `routes/`, `storage/`, `vendor/`, `artisan`, `composer.json`, `composer.lock`, `.env.production.example`.
- **Jangan disertakan (kecualikan agar ukuran kecil & aman):**
  - `node_modules/` *(tidak dipakai di server hosting)*
  - `.git/`
  - `.env` *(file `.env` lokal jangan ikut di-upload)*

---

## 2. Pengaturan PHP di cPanel Niagahoster

1. Login ke **cPanel** Niagahoster.
2. Buka menu **Select PHP Version** (atau **MultiPHP Manager**).
3. Pilih versi **PHP 8.2** atau **PHP 8.3** (wajib `>= 8.2` untuk Laravel 12).
4. Pastikan ekstensi PHP berikut aktif (dicentang):
   - `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip`.
   *(Ekstensi `gd` dan `dom` wajib aktif agar ekspor PDF DomPDF berjalan normal.)*

---

## 3. Membuat & Import Database di cPanel

### A. Buat Database & User MySQL
1. Di cPanel, buka menu **MySQL® Databases** (atau **Manage My Databases**).
2. Pada **Create New Database**, buat database baru, misalnya `rvtv2` (cPanel akan otomatis memberi prefix username, contoh: `u1234567_rvtv2`).
3. Pada **MySQL Users → Add New User**, buat user baru (contoh: `u1234567_adminrvt`) dengan password yang kuat, lalu klik **Create User**.
4. Pada **Add User To Database**, pilih User dan Database yang baru dibuat → klik **Add** → centang **ALL PRIVILEGES** → klik **Make Changes**.

### B. Import File SQL
1. Buka menu **phpMyAdmin** di cPanel.
2. Di panel kiri, klik database yang baru dibuat (`u1234567_rvtv2`).
3. Klik tab **Import** → pilih file **`rvt_v2.sql`** dari komputer Anda → klik **Go / Import**.

*(Alternatif jika ingin mulai dari database kosong tanpa import SQL: lewati langkah B ini, lalu nanti jalankan `php artisan migrate --seed --force` di Terminal cPanel pada Langkah 6.)*

---

## 4. Upload & Penempatan File di cPanel

Agar file sensitif seperti `.env`, `app/`, dan `storage/` **tidak bisa diakses langsung dari browser**, letakkan folder Laravel di **luar `public_html`**.

1. Buka **File Manager** di cPanel.
2. Masuk ke folder utama (`/home/username_cpanel/` — satu tingkat di atas `public_html`).
3. Buat folder baru bernama **`rvt-v2`**, masuk ke dalamnya, upload **`rvt-v2.zip`**, lalu klik **Extract**.
4. Sekarang tentukan cara mengarahkan domain **`rvtebet.id`**:

### Opsi A (Paling Praktis jika Mengubah Document Root di Menu *Domains*)
1. Buka menu **Domains** di cPanel.
2. Klik **Manage** pada `rvtebet.id`, ubah **Document Root** menjadi `/home/username_cpanel/rvt-v2/public`.
3. Selesai — tidak perlu memindahkan file dari `public/`!

### Opsi B (Untuk Domain Utama yang Wajib Menggunakan `public_html`)
1. Pastikan isi `public_html` lama sudah dibackup/dibersihkan.
2. Masuk ke `/home/username_cpanel/rvt-v2/public/`, pilih semua file & folder di dalamnya (**Select All** — pastikan **Show Hidden Files** aktif di Settings agar `.htaccess` ikut terpilih!), lalu **Move** ke `/home/username_cpanel/public_html/`.
3. Buka `/home/username_cpanel/public_html/index.php` → klik **Edit**, lalu ubah 3 path berikut agar mengarah ke folder `../rvt-v2/`:
   ```php
   // 1. Maintenance mode
   if (file_exists($maintenance = __DIR__.'/../rvt-v2/storage/framework/maintenance.php')) {
       require $maintenance;
   }

   // 2. Composer autoloader
   require __DIR__.'/../rvt-v2/vendor/autoload.php';

   // 3. Bootstrap Laravel
   $app = require_once __DIR__.'/../rvt-v2/bootstrap/app.php';
   ```
4. Simpan perubahan `index.php`.

---

## 5. Konfigurasi `.env` Production

1. Di File Manager, masuk ke `/home/username_cpanel/rvt-v2/`.
2. Rename/salin file **`.env.production.example`** menjadi **`.env`**.
3. Edit file **`.env`** dan sesuaikan nilai berikut:

```env
APP_NAME="Rumah Vaksinasi Pusat Jakarta Timur"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://rvtebet.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u1234567_rvtv2
DB_USERNAME=u1234567_adminrvt
DB_PASSWORD=password_database_anda

SESSION_DRIVER=database
SESSION_DOMAIN=rvtebet.id
SESSION_SECURE_COOKIE=true

GOOGLE_CLIENT_ID=isi_google_client_id
GOOGLE_CLIENT_SECRET=isi_google_client_secret
GOOGLE_REDIRECT_URI=https://rvtebet.id/auth/google/callback
```

---

## 6. Menjalankan Perintah Artisan di Terminal cPanel

Buka menu **Terminal** di cPanel Niagahoster (atau SSH), lalu jalankan:

```bash
cd ~/rvt-v2

# 1. Generate APP_KEY baru untuk production
php artisan key:generate --force

# 2. Pastikan permission folder writable
chmod -R 775 storage bootstrap/cache

# 3. Sinkronkan migrasi (jika tadi import SQL)
php artisan migrate --force
# (Atau jika database tadi masih kosong, jalankan: php artisan migrate --seed --force)

# 4. Buat symlink storage agar upload logo/gambar bisa diakses publik
```
- **Jika pakai Opsi A:**
  ```bash
  php artisan storage:link
  ```
- **Jika pakai Opsi B (`public_html`):**
  ```bash
  ln -s ~/rvt-v2/storage/app/public ~/public_html/storage
  ```

```bash
# 5. Cache konfigurasi, route, dan view untuk performa maksimal
php artisan optimize
```

---

## 7. Aktivasi SSL (HTTPS), Google OAuth & Fonnte

1. **SSL / HTTPS:** Di cPanel, buka **SSL/TLS Status** → pastikan domain `rvtebet.id` dan `www.rvtebet.id` sudah memiliki sertifikat hijau (**AutoSSL** aktif). Karena `.env` memakai `SESSION_SECURE_COOKIE=true`, website wajib diakses lewat `https://rvtebet.id`.
2. **Google OAuth (Login Gmail):**
   - Buka **Google Cloud Console** → **Credentials** → edit OAuth Client ID Anda.
   - Tambahkan `https://rvtebet.id/auth/google/callback` di **Authorized redirect URIs**.
3. **WhatsApp Fonnte:**
   - Login ke `https://rvtebet.id/login` sebagai Admin → buka menu **Profil & Token WA** (`/admin/pengaturan`) → pastikan token Fonnte tersimpan dan device Fonnte berstatus `Connected`.

---

## 8. Checklist Verifikasi & Troubleshooting Cepat

| Gejala | Kemungkinan Penyebab & Solusi |
|---|---|
| **Halaman putih / Error 500** | Cek versi PHP (harus 8.2+), cek `APP_KEY` sudah terisi, dan lihat detail error di `~/rvt-v2/storage/logs/laravel.log`. |
| **Error 419 / CSRF token mismatch** | Pastikan akses via `https://rvtebet.id` (bukan `http://`), dan `SESSION_DOMAIN=rvtebet.id` sesuai dengan domain di browser. |
| **Aset CSS/JS tidak termuat** | Pastikan folder `build/` ada di dalam `public_html/build/` (Opsi B) atau `rvt-v2/public/build/` (Opsi A). |
| **Logo klinik tidak muncul di web/PDF** | Pastikan symlink `storage` sudah dibuat (`~/public_html/storage` mengarah ke `~/rvt-v2/storage/app/public`). |
| **Route `/vaksin` atau `/admin` 404 saat di-refresh** | Pastikan file `.htaccess` bawaan Laravel ada di `public_html/.htaccess` (atau `rvt-v2/public/.htaccess`). |
