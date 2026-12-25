# SIPETA - Sistem Informasi Pelaporan Transparansi
**Pengadilan Agama Gorontalo**

SIPETA adalah aplikasi portal keterbukaan informasi publik, pemantauan kelengkapan laporan transparansi, serta layanan REST API v1 resmi untuk Pengadilan Agama Gorontalo. Seluruh 15 kategori laporan dikelola dengan alur 2 langkah seragam (**Buat Periode Tahun -> Tambahkan Nama Dokumen & Tautan Google Drive / URL**), tanpa pengisian angka manual atau impor Excel yang rawan galat.

---

## Daftar Isi
1. [Fitur Utama](#1-fitur-utama)
2. [Spesifikasi Teknis (Tech Stack)](#2-spesifikasi-teknis-tech-stack)
3. [Panduan Penggunaan Aplikasi](#3-panduan-penggunaan-aplikasi)
4. [Instalasi & Pengujian Lokal](#4-instalasi--pengujian-lokal)
5. [Update Otomatis via GitHub Actions](#5-update-otomatis-via-github-actions)
6. [Panduan Deploy 1: Shared Hosting cPanel (Tanpa Terminal / SSH)](#6-panduan-deploy-1-shared-hosting-cpanel-tanpa-terminal--ssh)
7. [Panduan Deploy 2: VPS (Ubuntu / Debian + Nginx + PHP-FPM)](#7-panduan-deploy-2-vps-ubuntu--debian--nginx--php-fpm)
8. [Checklist Keamanan Pasca-Deploy](#8-checklist-keamanan-pasca-deploy)

---

## 1. Fitur Utama

### Portal Transparansi Publik (`/`)
- **15 Kategori Laporan Transparansi Terpadu**:
  - *Keuangan & Anggaran*: DIPA, RKA-KL, Neraca Keuangan, CALK, Realisasi Anggaran, Realisasi PNBP, Laporan Keuangan.
  - *Perkara & Layanan Publik*: Biaya Perkara (Laporan Keuangan Biaya Perkara), Informasi Publik (PPID), Pelayanan Pengaduan.
  - *Kinerja & Kepatuhan*: Laporan Tahunan, LKjIP (SAKIP), Aset & Inventaris, LHKPN, LHKASN / LHK.
- **Tata Letak Master-Detail & Pencarian Cepat**: Pencarian instan langsung di hero (pintasan keyboard `/`), direktori kategori lengket di sisi kiri, chip tahun tersedia, dan tampilan dokumen langsung di atas lipatan layar.
- **Widget Embed (`/informasi` dan `/informasi/{kode}`)**: Tampilan ringkas bebas chrome untuk disematkan pada website utama PA Gorontalo (`pa-gorontalo.go.id`).
- **Penilaian Kepuasan Masyarakat**: Pemilih bintang interaktif 1 sampai 5, perlindungan 1 penilaian per alamat IP, ringkasan skor, bar distribusi, dan grafik Chart.js.

### Panel Monitoring & Administrasi (`/auth`)
- **Monitoring Kelengkapan (`/monitoring`)**: Ring progres SVG beranimasi dan filter cepat status per tahun (`Sudah Diunggah`, `Belum Ada Detail`, `Belum Diunggah`) bagi peran **Administrator** maupun **Monitoring** (Sekretaris / Kasubbag PTIP).
- **Alur CRUD Seragam 2 Langkah**: Untuk semua 15 laporan, admin cukup menambahkan **Tahun**, lalu klik **Kelola Dokumen** dan mengisi **Nama Dokumen** serta **Tautan Google Drive / URL HTTPS**.
- **Manajemen API Keys Mitra (`/apikeys`)**: Penerbitan kunci `X-API-Key` berformat `spk_...` yang hanya disimpan dalam bentuk hash SHA-256, tampil sekali saat dibuat/diputar ulang, pengaturan kuota rate-limit per menit, aktif/nonaktif, rotasi kunci, dan pelacakan `last_used_at`.
- **Backup Database MySQL 1-Klik (`/backup`)**: Mengunduh file dump `.sql` (atau `.sql.gz`) lengkap beserta struktur tabel (`CREATE TABLE`) dan seluruh isi data secara murni menggunakan PHP (tanpa `exec`/`mysqldump`, aman dijalankan pada Shared Hosting cPanel tanpa terminal).
- **Master Data**: Manajemen Pengguna, Jabatan, Pangkat/Golongan, dan moderasi Penilaian Masyarakat.

### REST API v1 & Kompatibilitas Lama (`/api/docs`)
- **REST API v1 (`/api/v1/*`)**: Format amplop JSON standar (`data`, `meta`, `links`), pagination, pencarian, filter tahun, ETag (`304 Not Modified`), autentikasi Bearer Token untuk tulis/admin, `X-API-Key` untuk kuota mitra, dan format galat standar **RFC 9457** (`application/problem+json`).
- **Spesifikasi OpenAPI 3.1.0**: Tersedia di `/api/v1/openapi.yaml` dan katalog interaktif di `/api/docs`.
- **Adapter API Lama (`GET /api?kode=...&tahun=...`)**: Dipertahankan sementara untuk kompatibilitas aplikasi lama dengan header `Deprecation`, `Sunset`, dan `Link`.

---

## 2. Spesifikasi Teknis (Tech Stack)

| Komponen | Teknologi / Versi |
| :--- | :--- |
| **Bahasa Backend** | PHP `8.2` sampai `8.4` (direkomendasikan PHP `8.3` / `8.4`) |
| **Framework Backend** | CodeIgniter `4.7.7` (`codeigniter4/framework ^4.7`) |
| **Database Produksi** | MariaDB `10.6+` atau MySQL `8.0+` (driver `MySQLi`, charset `utf8mb4`) |
| **Database Preview / Test** | SQLite 3 (otomatis untuk PHPUnit dan mode lokal `SIPETA_DB_GROUP=sqlite`) |
| **Frontend UI** | Bootstrap `5.3.3`, Bootstrap Icons `1.11.3`, Chart.js `4.4.3`, Vanilla ES6 (tanpa jQuery / AdminLTE lama) |
| **Tipografi** | `Newsreader` (Display), `Plus Jakarta Sans` + `tabular-nums` (UI/Tabel), `JetBrains Mono` (API/Kode) |
| **Pengujian Otomatis** | PHPUnit `11.5` (Unit + Feature Tests: keamanan, RBAC, REST API v1, API Keys, Backup SQL, Migrasi) |
| **CI/CD** | GitHub Actions (`ci.yml`, `deploy-cpanel-ftp.yml`, `deploy-vps-ssh.yml`) |

### Ekstensi PHP yang Wajib Aktif
- `intl`, `mbstring`, `mysqli`, `json`, `xml`, `curl`, `fileinfo`, `openssl`, `zlib` (opsional untuk `.sql.gz`), `gd` (untuk unggah foto profil).

### Lapisan Keamanan yang Diterapkan
- **AutoRoute Dinonaktifkan** (`Config\Routing::$autoRoute = false`); seluruh rute dideklarasikan eksplisit dengan kata kerja HTTP yang tepat.
- **Autentikasi & Password**: Upgrade otomatis hash SHA-1 lama menjadi `password_hash()` (Bcrypt/Argon) saat login, throttling login anti brute-force, regenerasi sesi, dan validasi status aktif pengguna di setiap permintaan.
- **Otorisasi RBAC Server-Side**: `FilterAuth`, `RoleFilter` (`admin` vs `monitor`), `ApiAuthFilter` (Bearer token SHA-256), dan `ApiRateLimitFilter`.
- **Proteksi Web**: CSRF berbasis sesi pada seluruh aksi mutasi POST, Content Security Policy (CSP) ketat, SecureHeaders, validasi URL eksternal (menolak skema `javascript:` / `data:`), dan proteksi skrip di `public/uploads/.htaccess`.

### Struktur Direktori Penting
```text
sipeta/
├── .github/workflows/          # Workflow GitHub Actions (CI, cPanel FTPS, VPS SSH)
├── app/
│   ├── Config/                 # Routes, ReportCatalog (15 laporan), Security, CSP, Filters
│   ├── Controllers/            # BaseUnifiedReportController, Backup, ApiKeys, Api/V1/*
│   ├── Database/Migrations/    # 3 migrasi idempoten + migrasi data tabel lama
│   ├── Filters/                # FilterAuth, RoleFilter, ApiAuthFilter, ApiRateLimitFilter
│   ├── Models/                 # LaporanTahunModel, LaporanDokumenModel, ApiKeyModel, dll.
│   ├── Services/               # TransparencyService, MonitoringService, ReportApiService, DatabaseBackupService
│   └── Views/                  # Layout Public + Admin Sidebar Shell + Split Auth + Views
├── database/dumps/             # Folder lokal untuk arsip SQL (diabaikan oleh .gitignore)
├── public/                     # Webroot aplikasi (index.php, .htaccess, assets/, uploads/, openapi.yaml)
├── tests/                      # Suite pengujian PHPUnit 11 (unit & feature)
├── writable/                   # Cache, log, sesi, dan folder runtime (harus writable oleh web server)
├── .env.example                # Contoh konfigurasi environment produksi
└── composer.json               # Daftar dependensi PHP
```

---

## 3. Panduan Penggunaan Aplikasi

### A. Untuk Masyarakat (Portal Publik)
1. Buka alamat utama SIPETA (`https://domain-anda/`).
2. Ketik kata kunci laporan (misalnya `DIPA`, `LHKPN`, `Biaya Perkara`, atau `Pengaduan`) pada kotak pencarian di bagian atas, atau pilih langsung kategori di **Direktori Laporan** sebelah kiri.
3. Klik tombol **Tahun** yang tersedia untuk memuat daftar dokumen, lalu klik **Buka Dokumen** untuk membaca/mengunduh file pada Google Drive.
4. Untuk memberi masukan, klik tab **Penilaian Masyarakat**, isi nama, pilih 1 sampai 5 bintang, tulis saran (opsional), lalu klik **Kirim Penilaian**.

### B. Untuk Petugas Monitoring (Sekretaris / Kasubbag PTIP)
1. Klik **Masuk Petugas** (`/auth`) dan login dengan akun monitoring.
2. Halaman **Monitoring Kelengkapan** (`/monitoring`) menampilkan persentase kelengkapan 15 laporan dalam tahun berjalan.
3. Klik salah satu kartu status (**Sudah Diunggah**, **Belum Ada Detail**, **Belum Diunggah**) untuk menyaring tabel secara instan.

### C. Untuk Administrator
1. Login melalui `/auth` menggunakan akun Administrator (`id_jabatan = 1`).
2. **Mengelola 15 Kategori Laporan** (misalnya `DIPA`, `Realisasi Anggaran`, `Biaya Perkara`, `Pelayanan Pengaduan`, dll.):
   - Pilih menu laporan di sidebar kiri.
   - Klik **Tambah Tahun**, masukkan 4 digit tahun anggaran (misalnya `2026`), lalu klik **Simpan Tahun**.
   - Pada baris tahun yang baru dibuat, klik **Kelola Dokumen**.
   - Klik **Tambah Dokumen**, isi **Nama Dokumen** (contoh: `Realisasi Anggaran Triwulan I 2026`) dan tempel **Tautan Google Drive / URL** (pastikan berbagi file Google Drive diatur ke *Siapa saja yang memiliki link dapat melihat*), lalu klik **Simpan Dokumen**.
3. **Mengelola API Keys Mitra (`/apikeys`)**:
   - Buka menu **Administrasi > API Keys Mitra**, klik **Buat API Key**, isi nama aplikasi mitra dan kuota permintaan per menit (`300` sampai `10000`).
   - Segera salin kunci `spk_...` yang tampil satu kali di kotak kuning. Kunci lama dapat dinonaktifkan atau diputar ulang (`Putar Ulang Kunci`) kapan saja.
4. **Backup Database 1-Klik (`/backup`)**:
   - Buka menu **Administrasi > Backup Database**.
   - Klik **Unduh Backup SQL (.sql)** (atau **Unduh Terkompresi (.sql.gz)**). Browser akan langsung mengunduh file dump lengkap struktur + data yang siap dipulihkan melalui phpMyAdmin.

### D. Untuk Pengembang Mitra (REST API v1)
- Katalog endpoint: `GET /api/v1/reports`
- Ambil dokumen laporan (contoh DIPA tahun 2026):
  ```bash
  curl -s "https://sipeta.pa-gorontalo.go.id/api/v1/dipa?tahun=2026" \
    -H "Accept: application/json" \
    -H "X-API-Key: spk_kunci_mitra_anda"
  ```
- Login untuk memperoleh Bearer Token (endpoint tulis/admin):
  ```bash
  curl -X POST "https://sipeta.pa-gorontalo.go.id/api/v1/auth/login" \
    -H "Content-Type: application/json" \
    -d '{"username":"admin","password":"PASSWORD_ANDA","device_name":"server-mitra"}'
  ```
- Dokumentasi lengkap endpoint tersedia pada `/api/docs` dan spesifikasi mentah pada `/api/v1/openapi.yaml`.

---

## 4. Instalasi & Pengujian Lokal

### Opsi 1: Menjalankan dengan MySQL / MariaDB Lokal
```bash
git clone <url-repositori-anda> sipeta
cd sipeta
composer install
cp .env.example .env
```
Edit `.env` sesuai konfigurasi lokal:
```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
app.forceGlobalSecureRequests = false
cookie.secure = false

database.default.hostname = localhost
database.default.database = sipeta_lokal
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```
Buat kunci enkripsi dan jalankan migrasi + server:
```bash
php spark key:generate
php spark migrate --all
php spark db:seed TestSeeder
php spark serve
```
Aplikasi aktif di `http://localhost:8080` (akun seeder uji: `admin` / `AdminPass123!`, `monitor` / `LegacyPass123!`).

### Opsi 2: Preview Lokal Cepat dengan SQLite (Tanpa Mengubah `.env`)
```bash
# PowerShell (Windows)
$env:SIPETA_DB_GROUP = 'sqlite'
php spark migrate --all
php spark db:seed TestSeeder
php spark serve
```

### Menjalankan Pengujian Otomatis (PHPUnit 11)
```bash
php vendor/phpunit/phpunit/phpunit --testdox --no-coverage
```

---

## 5. Update Otomatis via GitHub Actions

Repositori ini sudah menyertakan **3 workflow siap pakai** di folder `.github/workflows/`:

1. **[ci.yml](.github/workflows/ci.yml)**: Otomatis berjalan di setiap `push` / `pull_request` untuk menguji PHP 8.3 & 8.4, `composer audit`, sintaks PHP, dan seluruh PHPUnit 11.
2. **[deploy-cpanel-ftp.yml](.github/workflows/deploy-cpanel-ftp.yml)**: **Auto-deploy ke Shared Hosting cPanel tanpa perlu Terminal/SSH**. Setiap `push` ke `main`/`master`, GitHub otomatis menjalankan tes, membangun folder `vendor/` produksi (tanpa dev dependencies), lalu mengunggah hanya file yang berubah ke cPanel melalui **FTPS** tanpa pernah menimpa `.env`, log, sesi, maupun foto unggahan.
3. **[deploy-vps-ssh.yml](.github/workflows/deploy-vps-ssh.yml)**: **Auto-deploy ke VPS via SSH + `rsync`**, sekaligus otomatis menjalankan `php spark migrate --all` dan `php spark cache:clear` di server.

> Secara default, kedua workflow deploy tidak aktif sampai Anda menambahkan **Repository Variable** (`ENABLE_CPANEL_DEPLOY` atau `ENABLE_VPS_DEPLOY` bernilai `true`) sehingga push pertama tidak akan gagal.

---

## 6. Panduan Deploy 1: Shared Hosting cPanel (Tanpa Terminal / SSH)

Panduan ini dirancang khusus untuk shared hosting cPanel yang **tidak menyediakan akses Terminal/SSH**.

### Tahap 1: Siapkan Database & Versi PHP di cPanel
1. Masuk ke **cPanel** hosting Anda.
2. Buka **Select PHP Version** (atau **MultiPHP Manager**):
   - Pilih versi **PHP 8.3** atau **PHP 8.4**.
   - Pastikan ekstensi berikut dicentang: `intl`, `mbstring`, `mysqli`, `nd_mysqli`, `xml`, `zip`, `gd`, `fileinfo`, `curl`.
3. Buka **MySQL Databases** (atau **Database Wizard**):
   - Buat database baru (atau gunakan database lama yang sudah berisi data SIPETA).
   - Buat user database dengan **password baru yang kuat**, lalu hubungkan (*Add User to Database*) dengan **ALL PRIVILEGES**.
   - Jika memindahkan data lama, buka **phpMyAdmin**, pilih database tersebut, lalu **Import** file `.sql` lama Anda.

### Tahap 2: Pilih Struktur Folder Domain di cPanel
- **Cara Terbaik (Subdomain / Addon Domain)**: Di menu **Domains**, arahkan **Document Root** domain/subdomain (misalnya `sipeta.pa-gorontalo.go.id`) langsung ke folder `.../sipeta/public`. Dengan cara ini `.env`, `app/`, dan `writable/` berada di luar jangkauan web.
- **Cara Alternatif (`public_html` root)**: Jika hosting memaksa menempatkan aplikasi langsung di `public_html/`, file `.htaccess` bawaan di root repositori sudah disiapkan untuk memblokir akses langsung ke `.env`, `app/`, `writable/`, `vendor/`, dan meneruskan semua permintaan secara otomatis ke `public/`.

### Tahap 3: Buat File `.env` Sekali Saja via File Manager
1. Buka **File Manager** di cPanel, masuk ke folder proyek SIPETA Anda (di luar `public/`, sejajar dengan `app/` dan `public/`).
2. Klik **Settings** (kanan atas) dan centang **Show Hidden Files (dotfiles)**.
3. Salin `.env.example` menjadi `.env`, klik kanan -> **Edit**, lalu sesuaikan nilai asli:
   ```ini
   CI_ENVIRONMENT = production

   app.baseURL = 'https://sipeta.pa-gorontalo.go.id/'
   app.forceGlobalSecureRequests = true
   app.CSPEnabled = true

   # Isi 64 karakter hex acak (contoh buat di lokal dengan: php spark key:generate)
   encryption.key = hex2bin:ISI_DENGAN_64_KARAKTER_HEX_ACAK_ANDA

   database.default.hostname = localhost
   database.default.database = NAMA_DATABASE_CPANEL
   database.default.username = USER_DATABASE_CPANEL
   database.default.password = PASSWORD_DATABASE_CPANEL
   database.default.DBDriver = MySQLi
   database.default.port = 3306

   cookie.secure = true
   cookie.httponly = true
   cookie.samesite = Lax

   api.corsAllowedOrigins = 'https://pa-gorontalo.go.id,https://www.pa-gorontalo.go.id,https://sipeta.pa-gorontalo.go.id'
   ```
4. Pastikan folder `writable/`, `writable/cache/`, `writable/logs/`, `writable/session/`, `writable/uploads/`, `writable/backups/`, dan `public/uploads/foto/` memiliki izin **0755**.

### Tahap 4A: Deploy & Update Otomatis via GitHub Actions (FTPS) - Direkomendasikan
1. Di **cPanel > FTP Accounts**, buat satu akun FTP khusus deploy (misalnya `deploy@domain-anda.go.id`) dan arahkan **Directory** tepat ke folder instalasi SIPETA Anda (folder yang berisi `app/` dan `public/`).
2. Di repositori GitHub Anda, buka **Settings > Secrets and variables > Actions**:
   - Pada tab **Secrets**, klik **New repository secret** dan tambahkan:
     | Nama Secret | Nilai |
     | :--- | :--- |
     | `CPANEL_FTP_SERVER` | Hostname FTP cPanel (contoh: `ftp.pa-gorontalo.go.id` atau IP server) |
     | `CPANEL_FTP_USERNAME` | Username akun FTP penuh (contoh: `deploy@pa-gorontalo.go.id`) |
     | `CPANEL_FTP_PASSWORD` | Password akun FTP tersebut |
     | `CPANEL_FTP_SERVER_DIR` | `./` (jika direktori akun FTP sudah menunjuk langsung ke root SIPETA) |
   - Pada tab **Variables**, tambahkan:
     | Nama Variable | Nilai |
     | :--- | :--- |
     | `ENABLE_CPANEL_DEPLOY` | `true` |
     | `CPANEL_FTP_PROTOCOL` | `ftps` *(ubah ke `ftp` hanya jika server cPanel menolak TLS)* |
     | `CPANEL_FTP_PORT` | `21` |
3. Push perubahan ke branch `main`/`master` (atau buka tab **Actions > Auto-Deploy Shared Hosting cPanel > Run workflow**). GitHub akan mengetes kode, membangun `vendor/` produksi, dan mengunggah semua perubahan otomatis tanpa menyentuh `.env` Anda.

### Tahap 4B: Deploy Manual via File Manager (Jika Tidak Pakai GitHub Actions)
1. Di komputer lokal, jalankan:
   ```bash
   composer install --no-dev --optimize-autoloader --classmap-authoritative
   ```
2. Kompres isi proyek menjadi `sipeta-release.zip` (**jangan sertakan** `.env`, `.git/`, `tests/`, `database/dumps/`, `writable/*.sqlite`).
3. Unggah `sipeta-release.zip` lewat **cPanel > File Manager > Upload**, klik kanan -> **Extract**, lalu hapus file ZIP tersebut setelah selesai.

### Tahap 5: Upgrade Database di cPanel Tanpa Terminal (Via phpMyAdmin atau Cron Jobs)
Upgrade ini **wajib dijalankan sekali** saat memperbarui SIPETA versi lama ke versi baru. Seluruh tabel lama tidak dihapus dan seluruh tautan dokumen arsip lama otomatis disalin ke `laporan_tahun` dan `laporan_dokumen`.

**Cara 5A (Paling Mudah - Langsung via phpMyAdmin):**
1. Buka **cPanel > phpMyAdmin**, klik database produksi Anda (misalnya `pagoron1_sipeta`).
2. **WAJIB backup dulu**: klik tab **Export > Quick > SQL > Go**, simpan file `.sql` di komputer Anda.
3. Klik tab **Import**, pilih file `database/sql/upgrade_v2_phpmyadmin.sql`, lalu klik **Import / Go**.
4. Selesai: tabel `api_tokens`, `api_keys`, `laporan_tahun`, `laporan_dokumen`, dan `migrations` langsung terbuat dan seluruh arsip tautan lama otomatis termigrasi.

**Cara 5B (Alternatif - via cPanel Cron Jobs):**
1. Buka **cPanel > Cron Jobs**.
2. Pada bagian **Add New Cron Job**, atur jadwal sekali jalan (misalnya 2 menit dari waktu server saat ini) dan masukkan perintah:
   ```bash
   /usr/local/bin/php /home/USERNAME_CPANEL/FOLDER_SIPETA/spark migrate --all >> /home/USERNAME_CPANEL/FOLDER_SIPETA/writable/logs/migrate-cron.log 2>&1
   ```
   *(Jika hosting memakai CloudLinux alt-php, path PHP biasanya `/opt/alt/php83/usr/bin/php` atau `/opt/cpanel/ea-php83/root/usr/bin/php`)*
3. Tunggu 2 menit, lalu cek isi file `writable/logs/migrate-cron.log` lewat File Manager. Jika muncul `Migrations complete.`, **hapus cron job tersebut** agar tidak berjalan berulang.

---

## 7. Panduan Deploy 2: VPS (Ubuntu 22.04/24.04 + Nginx + PHP-FPM + MariaDB)

### Tahap 1: Instalasi Stack Server
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mariadb-server git unzip rsync certbot python3-certbot-nginx \
  php8.3-fpm php8.3-cli php8.3-intl php8.3-mbstring php8.3-mysql php8.3-xml php8.3-curl php8.3-zip php8.3-gd
```
Pasang Composer secara global:
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### Tahap 2: Siapkan Database MariaDB
```bash
sudo mysql_secure_installation
sudo mysql -u root -p
```
```sql
CREATE DATABASE pagoron1_sipeta CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'sipeta_user'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD_KUAT_ANDA';
GRANT ALL PRIVILEGES ON pagoron1_sipeta.* TO 'sipeta_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```
*(Jika memiliki dump lama, impor dulu: `mysql -u sipeta_user -p pagoron1_sipeta < pagoron1_sipeta.sql`)*

### Tahap 3: Clone Aplikasi, Konfigurasi `.env` & Migrasi
```bash
sudo mkdir -p /var/www/sipeta
sudo chown -R $USER:www-data /var/www/sipeta
git clone <url-repositori-anda> /var/www/sipeta
cd /var/www/sipeta

composer install --no-dev --optimize-autoloader --classmap-authoritative
cp .env.example .env
nano .env   # Isi app.baseURL, kredensial DB, dan api.corsAllowedOrigins
php spark key:generate
php spark migrate --all

sudo chown -R www-data:www-data /var/www/sipeta/writable /var/www/sipeta/public/uploads
sudo chmod -R 775 /var/www/sipeta/writable /var/www/sipeta/public/uploads
```

### Tahap 4: Konfigurasi Nginx & SSL HTTPS
Buat file `/etc/nginx/sites-available/sipeta`:
```nginx
server {
    listen 80;
    server_name sipeta.pa-gorontalo.go.id;
    root /var/www/sipeta/public;
    index index.php;

    client_max_body_size 16M;

    # Blokir dotfile dan file sensitif
    location ~ /\.(?!well-known) {
        deny all;
    }

    # Blokir eksekusi PHP di folder uploads
    location ~* ^/uploads/.*\.php$ {
        deny all;
    }

    location / {
        try_files $uri $uri/ /index.php$is_args$args;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }

    location ~* \.(css|js|png|jpg|jpeg|webp|ico|svg|woff2)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }
}
```
Aktifkan site dan pasang sertifikat HTTPS Let's Encrypt:
```bash
sudo ln -s /etc/nginx/sites-available/sipeta /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
sudo certbot --nginx -d sipeta.pa-gorontalo.go.id
```

### Tahap 5: Aktifkan Update Otomatis ke VPS via GitHub Actions
1. Di VPS, buat pasangan SSH key khusus deploy (tanpa passphrase):
   ```bash
   ssh-keygen -t ed25519 -C "github-actions-sipeta" -f ~/.ssh/sipeta_deploy -N ""
   cat ~/.ssh/sipeta_deploy.pub >> ~/.ssh/authorized_keys
   cat ~/.ssh/sipeta_deploy   # Salin isi PRIVATE key ini ke GitHub Secret VPS_SSH_KEY
   ```
2. Di GitHub (**Settings > Secrets and variables > Actions**):
   - Tambahkan **Secrets**:
     - `VPS_HOST`: IP atau domain VPS Anda
     - `VPS_USER`: User SSH deploy (contoh: `deploy` atau `ubuntu`)
     - `VPS_SSH_KEY`: Isi private key `sipeta_deploy`
     - `VPS_APP_DIR`: `/var/www/sipeta`
   - Tambahkan **Variables**:
     - `ENABLE_VPS_DEPLOY`: `true`
     - `VPS_PORT`: `22` *(opsional jika SSH memakai port kustom)*
3. Setelah aktif, setiap `push` ke `main`/`master` akan otomatis menjalankan pengujian PHPUnit, menyinkronkan kode + `vendor/` produksi ke VPS via `rsync`, menjalankan `php spark migrate --all`, dan membersihkan cache.

---

## 8. Checklist Keamanan Pasca-Deploy

- [ ] `CI_ENVIRONMENT = production`, `app.forceGlobalSecureRequests = true`, dan `cookie.secure = true` aktif di `.env`.
- [ ] `encryption.key` sudah terisi nilai unik 32-byte (`php spark key:generate`).
- [ ] Akses ke `https://domain-anda/.env` dan `https://domain-anda/app/Config/Database.php` mengembalikan **403 / 404**.
- [ ] Password akun database produksi dan akun Administrator telah diperbarui dengan kata sandi kuat.
- [ ] Uji unduh **Backup Database (`/backup`)** dari panel Admin dan pastikan file `.sql` tersimpan rutin di penyimpanan luar server.
- [ ] Tidak ada file `.sql`, `.zip`, atau folder `source/` yang tertinggal di `public/` maupun `public_html/`.
