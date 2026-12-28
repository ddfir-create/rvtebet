# Dokumentasi Handover & Panduan Instalasi MacBook (XAMPP) — Aplikasi Registrasi RV TEBET (`rvt-v2`)

Dokumen ini merangkum seluruh pekerjaan pengembangan aplikasi **`rvt-v2`** serta panduan lengkap untuk memindahkan dan menjalankannya di **MacBook (macOS + XAMPP)**.

---

## 1. Ringkasan Arsitektur & Teknologi
- **Backend:** Laravel 12 (PHP ^8.2), Spatie Laravel Permission (RBAC `admin` & `pasien`), Laravel Socialite (Google OAuth), Barryvdh Laravel DomPDF.
- **Frontend:** React 19 + TypeScript + Tailwind CSS v4 + Vite 6 + React Router 7 + Lucide Icons + Sonner.
- **Database:** MySQL (kompatibel juga dengan SQLite untuk pengujian).
- **Komunikasi Frontend ↔ Backend:** Session-based auth + CSRF (`XSRF-TOKEN` cookie via `resources/js/lib/api.ts`) + JSON endpoints (`/api/*`).

---

## 2. Daftar Pekerjaan & Fitur yang Sudah Dibangun

### A. Backend & Service Layer (`app/Services/`)
1. **`QueueEstimationService.php`**:
   - Menghitung nomor antrian terkecil yang tersedia (`>= 1`) pada tanggal tertentu.
   - Jika ada pasien yang membatalkan pendaftaran (`status = 'dibatalkan'`), slot nomor antrian & jam estimasi yang ditinggalkan otomatis diisi oleh pendaftar berikutnya tanpa menggeser jadwal pasien lain yang sudah terdaftar.
   - Mendukung hari kerja aktif/nonaktif (`WorkingTime.is_active`), durasi layanan (`ServiceDuration`), serta jam istirahat opsional (`break_start` / `break_finish` boleh kosong).
2. **`RegistrationService.php`**:
   - Menggunakan `DB::transaction()` + `lockForUpdate()` untuk mencegah *race condition*.
   - Memblokir pendaftaran pada **Hari Libur Klinik** (`holidays`).
   - Memblokir nomor WhatsApp yang terdaftar di **Blacklist Pasien** (`blacklist_patients`).
   - Mencegah pendaftaran ganda oleh pasien yang sama pada tanggal yang sama (kecuali pendaftaran sebelumnya berstatus `'dibatalkan'`).
3. **`FonnteWhatsappService.php`**:
   - Pengiriman notifikasi pendaftaran & pengingat antrian melalui API Fonnte (`https://api.fonnte.com/send`) menggunakan Laravel `Http` client dengan `timeout(10)` & `retry(2, 200)` serta dukungan CA bundle `storage/certs/cacert.pem` (sudah teruji & terkonfigurasi).
4. **`PdfReportService.php`**:
   - Ekspor PDF Laporan Harian & Laporan Rentang Tanggal melalui DomPDF (`resources/views/reports/daily.blade.php` & `range.blade.php`).
   - Ekspor PDF **Data Identitas / Surat Persetujuan Pasien Anak** ukuran **A5 Portrait (148mm × 210mm)** melalui `streamPatientConsent()` (`resources/views/reports/patient-consent.blade.php`).

### B. Keamanan & Autentikasi
- Registrasi mandiri (`POST /api/auth/register`) dan login Google (`SocialiteController.php`) selalu menetapkan role **`pasien`**.
- Fitur **Lupa Password & Reset Password** (`POST /api/auth/forgot-password` & `POST /api/auth/reset-password`) untuk akun non-Gmail, dengan halaman `/lupa-password` (`ForgotPasswordPage.tsx`) dan `/reset-password` (`ResetPasswordPage.tsx`) serta konfigurasi URL reset di `AppServiceProvider.php`.
- Seluruh rute admin (`/api/admin/*`) diproteksi middleware `auth` + `role:admin`.
- Pembatalan pendaftaran pasien (`PATCH /api/patient/registrations/{id}/cancel`) memverifikasi kepemilikan `biodata.user_id`.
- `resources/js/lib/api.ts` membaca cookie `XSRF-TOKEN` terbaru secara dinamis pada setiap request agar tidak terjadi error `CSRF token mismatch` setelah login/register.

### C. Fitur Portal Publik, Pasien, & Panel Admin
- **Portal Publik:** Beranda (Hero, **Tata Cara Pendaftaran Online** beserta banner pemberitahuan Weekday/Weekend & persyaratan dokumen ICV / e-ICV, serta **11 Kategori Layanan Vaksinasi** interaktif; tanpa section *Layanan Vaksin Tersedia* karena sudah ada di Katalog Vaksin), Profil Klinik, Katalog Vaksin (`/vaksin` dengan ringkasan status interaktif, toggle tampilan Kartu ↔ Tabel Ringkas, pagination, sortir harga/nama, pencarian, filter hari/stok, & Modal Detail Vaksin), Jadwal Kerja & Hari Libur (`Tutup` / `Tanpa Istirahat`), dan Form Kontak (`contact_messages`).
- **Pendaftaran Online (`/pendaftaran-online`):**
  - Kalender **7 hari terhitung dari hari H** (`today` s/d `today + 6 hari`), otomatis menandai hari libur / hari tutup klinik.
  - Pilihan vaksin berupa **dropdown multi-select dengan pencarian**.
  - Form data pasien lengkap: Nama Lengkap, Jenis Pasien, Jenis Kelamin, Anak ke-, Agama, Tempat & Tanggal Lahir, No. WhatsApp, Email (otomatis), NIK Pasien, Nama & NIK Ibu Pasien, Metode Pembayaran (**`Non Asuransi`** / **`Asuransi`** + kolom **Nama Asuransi** dinamis), serta Alamat Lengkap (Alamat, RT, RW, Kelurahan, Kecamatan, Kab/Kota, Provinsi).
- **Riwayat & Biodata (`/riwayat-pendaftaran`):** Daftar riwayat pendaftaran, tombol **Batalkan Pendaftaran**, serta form edit biodata lengkap.
- **Notifikasi UI (`resources/js/main.tsx`):** Toast notification (`Sonner`) diatur `duration={1000}` (auto-close 1 detik) di seluruh aplikasi.
- **Panel Admin (`/admin`):**
  - Dashboard statistik & grafik kunjungan bulanan.
  - Antrian Harian (filter tanggal & status termasuk `Semua Status` dan `Dibatalkan`, ubah status datang/tidak datang/batalkan, kirim pengingat WA, serta tombol **Cetak Data Identitas / Surat Persetujuan Pasien Anak** ukuran **A5** di kolom **Aksi** via `GET /api/admin/registrations/{id}/print`).
  - Master Vaksin (kode vaksin otomatis format **`RVT-001`**, tampilan deskripsi penuh, sortir di setiap kolom, filter stok & pencarian, pagination 10 per halaman).
  - Jam Kerja & Durasi Layanan (toggle **Buka / Tutup** per hari, jam istirahat bisa dikosongkan).
  - Hari Libur Klinik, Blacklist Pasien, Laporan & Cetak PDF, Pesan Kontak Masuk, serta Pengaturan Profil & Token WhatsApp Fonnte.

### D. Database, Seeder & Automated Tests
- **Data Vaksin & Akun:**
  - **93 data vaksin** + **608 relasi hari layanan** (`vaccine_days`) sudah diekstrak bersih dari backup SQL lama ke database `rvt_v2`.
  - Admin: `admin@example.test` / password: `password`
  - Pasien default: `pasien@example.test` / password: `password`
  - 10 sample user pasien lengkap dengan biodata: `pasien1@example.test` s/d `pasien10@example.test` / password: `password`
- **Test Suite (`phpunit.xml`, `tests/Feature/ClinicFlowTest.php`, `FullSystemTest.php`):**
  - `phpunit.xml` dikonfigurasi memakai **SQLite `:memory:`** agar `php artisan test` tidak pernah menyentuh/mereset database MySQL `rvt_v2`.
  - Total **13 test (109 assertions)** seluruhnya lulus (`php artisan test`).
- **Template Production:** Tersedia di `.env.production.example` untuk domain **`https://rvtebet.id`**.

---

## 3. Panduan Memindahkan & Instalasi di MacBook (XAMPP)

### Langkah 1: Copy Project ke MacBook
Salin folder `rvt-v2` ke folder kerja di MacBook Anda (misalnya `/Applications/XAMPP/htdocs/rvt-v2` atau `~/Projects/rvt-v2`).

> **Penting:** Folder `node_modules` dari Windows berisi binary Windows (seperti `esbuild.exe`) yang **tidak bisa dijalankan di macOS**. Anda boleh tidak ikut menyalin `node_modules`, atau hapus folder `node_modules` setibanya di MacBook lalu jalankan `npm install` ulang.

---

### Langkah 2: Nyalakan XAMPP & Buat Database di MacBook
1. Buka **XAMPP (manager-osx)** → tab **Manage Servers** → klik **Start** pada **MySQL Database** (dan **Apache Web Server** jika ingin membuka phpMyAdmin).
2. Pastikan port MySQL di XAMPP MacBook Anda (biasanya default **`3306`**).
3. Buka browser ke `http://localhost/phpmyadmin`, lalu buat database baru bernama **`rvt_v2`**.

---

### Langkah 3: Sesuaikan File `.env` di MacBook
Buka file `.env` di folder `rvt-v2`, lalu sesuaikan bagian database (perhatikan `DB_PORT` di Windows sebelumnya `3308`, ubah ke `3306` jika MySQL XAMPP Mac memakai `3306`):

```env
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rvt_v2
DB_USERNAME=root
DB_PASSWORD=
```

*(Jika ingin mengaktifkan Login dengan Gmail/Google OAuth, tambahkan juga:)*
```env
GOOGLE_CLIENT_ID=isi-client-id-anda
GOOGLE_CLIENT_SECRET=isi-client-secret-anda
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

*(Jika ingin mengaktifkan pengiriman email **Lupa Password** via SMTP Gmail, gunakan **App Password** 16 huruf dari Google Account — bukan password login biasa:)*
```env
MAIL_MAILER=smtp
MAIL_SCHEME=smtps
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=emailanda@gmail.com
MAIL_PASSWORD="16-huruf-app-password"
MAIL_FROM_ADDRESS="emailanda@gmail.com"
MAIL_FROM_NAME="Rumah Vaksinasi Tebet"
```

---

### Langkah 4: Setup Dependency, Build, & Migrasi di Terminal MacBook
Buka **Terminal** di macOS, masuk ke folder `rvt-v2`, lalu jalankan perintah berikut secara berurutan:

```bash
cd /Applications/XAMPP/htdocs/rvt-v2

# 1. Pastikan permission folder storage & cache aman di macOS
chmod -R 775 storage bootstrap/cache

# 2. (Jika folder vendor tidak ikut disalin) install dependency PHP
composer install

# 3. Install ulang node_modules khusus macOS dan build aset Vite
rm -rf node_modules
npm install
npm run build

# 4. Bersihkan cache konfigurasi, jalankan migrasi + seeder, dan link storage
# (Jika Anda import dump SQL rvt_v2 yang sudah berisi 93 vaksin & token Fonnte, cukup jalankan: php artisan migrate)
php artisan config:clear
php artisan migrate:fresh --seed
php artisan storage:link

# 5. (Opsional) Pastikan seluruh automated test lulus
php artisan test
```

*(Catatan: Jika di MacBook Anda memakai PHP bawaan XAMPP, pastikan `php` di Terminal mengarah ke `/Applications/XAMPP/xamppfiles/bin/php` atau PHP Homebrew `^8.2`.)*

---

### Langkah 5: Jalankan Aplikasi
```bash
php artisan serve
```
Buka browser di MacBook dan akses **`http://127.0.0.1:8000`**.

---

### Langkah 6: Tips Jika Melanjutkan Development di MacBook
- Untuk mode development frontend *hot-reload*, buka 2 tab Terminal:
  - Tab 1: `php artisan serve`
  - Tab 2: `npm run dev`
- Sebelum upload ke **cPanel / Shared Hosting**, selalu jalankan `npm run build` agar folder `public/build/` terbarui.
