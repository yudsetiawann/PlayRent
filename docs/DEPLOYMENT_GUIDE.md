# PANDUAN DEPLOYMENT & HOSTING SISTEM INFORMASI PLAYRENT

Dokumen ini merupakan panduan teknis resmi langkah demi langkah untuk menjalankan aplikasi **PlayRent (Sistem Informasi Rental PlayStation)** baik pada lingkungan lokal (pengujian dosen penguji / evaluasi UAS), shared hosting berbasis cPanel, maupun server berbasis Cloud Virtual Private Server (VPS Linux/Ubuntu).

---

## 1. Kebutuhan Sistem Minimum (System Requirements)

Pastikan server atau komputer lokal telah memenuhi spesifikasi berikut:

| Komponen | Persyaratan Minimum | Rekomendasi |
|:---|:---|:---|
| **Sistem Operasi** | Windows 10/11, macOS, atau Linux Ubuntu 22.04/24.04 LTS | Ubuntu 24.04 LTS |
| **PHP Runtime** | PHP >= 8.3 | **PHP 8.3 / 8.4** |
| **Ekstensi PHP Wajib** | `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd`, `curl` | Seluruh ekstensi aktif |
| **Database Server** | MySQL >= 8.0 atau MariaDB >= 10.6 | **MySQL 8.0+** |
| **Web Server** | Apache 2.4+ (dengan `mod_rewrite`) atau Nginx 1.20+ | Nginx 1.24+ |
| **Node.js & NPM** | Node.js >= 18.x & NPM >= 9.x | Node.js 20+ LTS |
| **Composer** | Composer >= 2.2 | Composer 2.8+ |

---

## 2. Cara Menjalankan di Lingkungan Lokal (Local Development / Pengujian Dosen)

Langkah-langkah cepat bagi dosen penguji atau pengembang untuk menjalankan aplikasi dari awal di komputer lokal:

### Langkah 1: Kloning / Ekstraksi Proyek
Buka terminal (PowerShell / Command Prompt / Terminal) dan arahkan ke direktori proyek:
```bash
cd "c:\Users\Administrator\Documents\Project\Laravel Project\PlayRent"
```

### Langkah 2: Instalasi Dependensi PHP & Frontend
```bash
composer install
npm install
npm run build
```

### Langkah 3: Konfigurasi Berkas Lingkungan (.env)
Salin berkas template konfigurasi jika belum ada:
```bash
cp .env.example .env
php artisan key:generate
```
Pastikan pengaturan database pada `.env` telah disesuaikan:
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=playrent
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 4: Migrasi & Inisialisasi Database Realistis
Terdapat dua opsi untuk menyiapkan database:

* **Opsi A (Rekomendasi - Migrasi & Seeder Otomatis):**
  ```bash
  php artisan migrate:fresh --seed
  ```
* **Opsi B (Impor Langsung Berkas SQL):**
  Buka MySQL CLI atau phpMyAdmin, buat database `playrent`, lalu impor berkas:
  ```bash
  mysql -u root -p playrent < database/playrent.sql
  ```

### Langkah 5: Pembuatan Symlink Penyimpanan Berkas & Menjalankan Server
```bash
php artisan storage:link
php artisan serve
```
Aplikasi kini dapat diakses melalui browser pada URL: **`http://localhost:8000`**

---

## 3. Akun Pengguna Demo untuk Pengujian Dosen (3 Role RBAC)

Dataset seeder realistis telah menyiapkan 3 akun demo resmi yang siap digunakan untuk menguji seluruh modul:

| Role / Peran | Alamat Email | Password | Hak Akses Utama |
|:---|:---|:---|:---|
| **Administrator** | `admin@playrent.test` | `password` | Akses seluruh menu, manajemen user & staf, manajemen role & permission RBAC, master unit & paket, dashboard analitik omzet, dan laporan transaksi keuangan (ekspor PDF/Excel). |
| **Kasir** | `kasir@playrent.test` | `password` | Meja kasir operasional: pendaftaran rental walk-in, check-in sewa mulai main, perpanjang jam rental, check-out selesai main (hitung denda otomatis), penerimaan pembayaran (tunai/transfer/QRIS), dan cetak struk POS thermal 80mm. |
| **Pelanggan** | `pelanggan@playrent.test` | `password` | Portal pelanggan mandiri: katalog ketersediaan konsol real-time, booking online mandiri, pemantauan status sewa aktif, riwayat sewa pribadi (data isolation), pembatalan booking pending, dan unduh struk pembayaran PDF pribadi. |

---

## 4. Panduan Deployment ke Shared Hosting (cPanel)

Shared hosting umumnya memiliki batasan akses terminal SSH root, namun PlayRent dapat dijalankan secara aman melalui panduan berikut:

### Struktur Direktori yang Aman di cPanel
Demi alasan keamanan, berkas inti Laravel **TIDAK BOLEH** diletakkan langsung di dalam folder publik `public_html`. Gunakan struktur direktori terpisah:

```
/home/username/
├── playrent_core/          <-- Seluruh folder proyek Laravel (kecuali folder public)
│   ├── app/
│   ├── config/
│   ├── database/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   └── .env
└── public_html/            <-- Isi dari folder 'public' proyek Laravel
    ├── build/              <-- Hasil kompilasi Vite (CSS & JS)
    ├── storage/            <-- Symlink ke /home/username/playrent_core/storage/app/public
    ├── .htaccess
    └── index.php
```

### Langkah-langkah Deployment cPanel:

1. **Unggah Berkas Proyek:**
   * Di komputer lokal, jalankan `npm run build` dan `composer install --no-dev --optimize-autoloader`.
   * Kompres seluruh folder proyek menjadi berkas `.zip`.
   * Di cPanel **File Manager**, buat folder `/home/username/playrent_core` dan ekstrak berkas `.zip` ke dalamnya.
   * Pindahkan seluruh isi dari `playrent_core/public/` ke dalam `public_html/`.

2. **Sesuaikan Berkas `public_html/index.php`:**
   Ubah path pemuatan autoload dan bootstrap agar merujuk ke direktori `playrent_core`:
   ```php
   // Dari:
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';

   // Menjadi:
   require __DIR__.'/../playrent_core/vendor/autoload.php';
   $app = require_once __DIR__.'/../playrent_core/bootstrap/app.php';
   ```

3. **Buat Database & Impor Data di cPanel:**
   * Masuk ke menu **MySQL Databases** di cPanel.
   * Buat database baru (misal: `user_playrent`) dan user database baru, lalu hubungkan dengan hak akses penuh (*ALL PRIVILEGES*).
   * Buka **phpMyAdmin**, pilih database tersebut, lalu impor berkas `database/playrent.sql`.

4. **Konfigurasi Berkas `.env` di Server:**
   Buka berkas `/home/username/playrent_core/.env` dan sesuaikan nilainya:
   ```ini
   APP_NAME=PlayRent
   APP_ENV=production
   APP_KEY=base64:GANTI_DENGAN_APP_KEY_VALID
   APP_DEBUG=false
   APP_TIMEZONE=Asia/Jakarta
   APP_URL=https://namadomainanda.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=user_playrent
   DB_USERNAME=user_dbuser
   DB_PASSWORD=PasswordDatabaseKuatAnda
   ```

5. **Buat Symlink Storage di Shared Hosting:**
   Jika hosting menyediakan akses SSH Terminal:
   ```bash
   ln -s /home/username/playrent_core/storage/app/public /home/username/public_html/storage
   ```
   Jika tidak memiliki akses terminal SSH, buat berkas sementara `public_html/link_storage.php`:
   ```php
   <?php
   symlink('/home/username/playrent_core/storage/app/public', '/home/username/public_html/storage');
   echo "Symlink storage berhasil dibuat!";
   ```
   Akses `https://namadomainanda.com/link_storage.php` via browser sekali, lalu segera hapus berkas skrip tersebut.

6. **Konfigurasi Cron Job cPanel (Laravel Scheduler):**
   Masuk ke menu **Cron Jobs** di cPanel, pilih interval setiap menit (`* * * * *`), lalu masukkan perintah:
   ```bash
   /usr/local/bin/php /home/username/playrent_core/artisan schedule:run >> /dev/null 2>&1
   ```

---

## 5. Panduan Deployment ke Cloud / VPS (Ubuntu + Nginx + PHP 8.4 + MySQL)

Untuk performa dan skalabilitas maksimal, deployment VPS Ubuntu Linux direkomendasikan dengan konfigurasi berikut:

### Langkah 1: Persiapan Server Ubuntu
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server git curl unzip zip software-properties-common

# Tambahkan repositori PHP Ondrej
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.4-fpm php8.4-mysql php8.4-mbstring php8.4-xml php8.4-bcmath \
    php8.4-curl php8.4-gd php8.4-zip php8.4-intl php8.4-cli

# Instal Composer resmi
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### Langkah 2: Kloning Proyek ke `/var/www/playrent`
```bash
cd /var/www
sudo git clone https://github.com/username/playrent.git playrent
cd playrent
sudo composer install --no-dev --optimize-autoloader
```

### Langkah 3: Konfigurasi Permission & Berkas `.env`
```bash
sudo cp .env.production .env
sudo php artisan key:generate

# Atur kepemilikan direktori ke user web server (www-data)
sudo chown -R www-data:www-data /var/www/playrent
sudo chmod -R 775 /var/www/playrent/storage
sudo chmod -R 775 /var/www/playrent/bootstrap/cache

# Buat symlink storage
sudo php artisan storage:link
```

### Langkah 4: Migrasi Database di MySQL VPS
```bash
sudo mysql -u root
```
Di dalam MySQL console:
```sql
CREATE DATABASE playrent_prod CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'playrent_user'@'localhost' IDENTIFIED BY 'PasswordSangatKuatDanAman123!';
GRANT ALL PRIVILEGES ON playrent_prod.* TO 'playrent_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```
Jalankan impor data:
```bash
mysql -u playrent_user -p playrent_prod < database/playrent.sql
```

### Langkah 5: Konfigurasi Virtual Host Nginx
Buat berkas konfigurasi Nginx:
```bash
sudo nano /etc/nginx/sites-available/playrent
```
Isi konfigurasi berikut:
```nginx
server {
    listen 80;
    server_name playrent.namadomain.com;
    root /var/www/playrent/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php index.html;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```
Aktifkan konfigurasi Nginx dan uji sintaks:
```bash
sudo ln -s /etc/nginx/sites-available/playrent /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Langkah 6: Pasang Sertifikat SSL HTTPS Gratis (Certbot)
```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d playrent.namadomain.com
```

### Langkah 7: Jalankan Optimasi Cache Produksi
```bash
cd /var/www/playrent
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 6. Prosedur Backup & Pemeliharaan Berkala

1. **Backup Database Harian (mysqldump):**
   ```bash
   mysqldump -u playrent_user -p playrent_prod > /var/backups/playrent-$(date +%Y%m%d).sql
   ```
2. **Mengaktifkan Mode Pemeliharaan (*Maintenance Mode*):**
   ```bash
   php artisan down --secret="playrent-admin-rahasia" --render="errors::500"
   ```
   *(Staf teknis dapat melewati halaman maintenance dengan mengakses URL: `https://domain.com/playrent-admin-rahasia`)*
3. **Menonaktifkan Mode Pemeliharaan:**
   ```bash
   php artisan up
   ```
