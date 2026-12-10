# Panduan Uji Konkurensi Paralel (Khusus MySQL `playrent_test`)

Pengujian konkurensi menggunakan `proc_open` untuk mengeksekusi dua proses PHP terpisah secara bersamaan terhadap baris database MySQL (`InnoDB` + `SELECT ... FOR UPDATE`), karena SQLite `:memory:` tidak mendukung `lockForUpdate` lintas proses.

## Prasyarat
- Layanan MySQL aktif di `127.0.0.1:3306`.
- Database `playrent_test` tersedia.

## Perintah Menjalankan (PowerShell)
```powershell
$env:DB_CONNECTION="mysql"
$env:DB_HOST="127.0.0.1"
$env:DB_PORT="3306"
$env:DB_DATABASE="playrent_test"
$env:DB_USERNAME="root"
$env:DB_PASSWORD=""

php docs/test/race-condition-check.php
php docs/test/race-payment-check.php
php docs/test/race-start-check.php
php docs/test/race-operations-check.php
```

Skrip akan keluar dengan `exit code 0` jika seluruh assertion DB terpenuhi, dan `exit code 1` bila terjadi kondisi balap (*race condition*).
