# Checklist Deployment & Hosting Produksi — PlayRent

## 1. Konfigurasi Lingkungan (`.env`)
```env
APP_NAME=PlayRent
APP_ENV=production
APP_DEBUG=false
APP_TIMEZONE=Asia/Jakarta
APP_URL=https://domain-anda.test
ASSET_URL=https://domain-anda.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=playrent
DB_USERNAME=playrent_user
DB_PASSWORD=strong_password_here

PLAYRENT_OPENING_TIME=08:00
PLAYRENT_CLOSING_TIME=23:00

# Disarankan ubah password demo saat seeding produksi:
DEMO_USER_PASSWORD=GantiPasswordKuat123!
```
> **Catatan Keamanan**: Dengan `APP_ENV=production` dan `APP_DEBUG=false`, route dev Laravel Boost (`/_boost/browser-logs`) otomatis nonaktif.

## 2. Instalasi, Migrasi, & Seeding
```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan key:generate --force
php artisan storage:link
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
> **Catatan Build Vite Tanpa Dev Server**: Semua font (`@fontsource/space-grotesk` & `@fontsource/plus-jakarta-sans`), CSS Tailwind, dan Alpine.js dibundel ke `public/build/` oleh `npm run build` tanpa CDN eksternal. Bila server hosting tidak memiliki Node.js/npm, jalankan `npm ci && npm run build` secara lokal lalu unggah seluruh folder `public/build/` ke server, dan pastikan `APP_URL` serta `ASSET_URL` di `.env` sesuai dengan domain produksi agar `Vite::asset` dan `asset()` memuat berkas dari URL yang benar.
*(Alternatif impor langsung DB demo bersih: impor `docs/deliverables/playrent.sql` ke database MySQL target).*

## 3. Scheduler / Cron Wajib
Tambahkan entri cron berikut agar pembatalan *no-show* (> 30 menit) dan sinkronisasi status unit (`booked` dalam 30 menit sebelum mulai) berjalan otomatis setiap menit:
```cron
* * * * * cd /path/to/PlayRent && php artisan schedule:run >> /dev/null 2>&1
```
Verifikasi jadwal aktif dengan:
```bash
php artisan schedule:list
```
Pastikan terdaftar:
- `rentals:cancel-no-shows` (`* * * * *`, `withoutOverlapping`)
- `units:sync-status` (`* * * * *`, `withoutOverlapping`)

## 4. Akun Demo Per Role (`RoleSeeder`)
| Role | Email | Password Default | Catatan |
|---|---|---|---|
| `admin` | `admin@playrent.test` | `password` (atau `DEMO_USER_PASSWORD`) | Akses penuh, kelola user/role/laporan, cancel `in_progress` |
| `kasir` | `kasir@playrent.test` | `password` (atau `DEMO_USER_PASSWORD`) | Operasional rental, pembayaran, refund manual, cancel `booked` |
| `pelanggan` | `pelanggan@playrent.test` | `password` (atau `DEMO_USER_PASSWORD`) | Katalog, booking mandiri (08:00–23:00), riwayat & struk sendiri |
