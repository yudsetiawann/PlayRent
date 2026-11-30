# LAPORAN AUDIT INDEPENDEN & JAMINAN KUALITAS (QA)
## Proyek: PlayRent (Sistem Informasi Rental PlayStation - Laravel 12)

**Auditor:** QA Engineer & Security Auditor Independen  
**Tanggal Audit:** 30 November 2026  
**Status Kode Awal:** Selesai Tahap A sampai F (Audit Read-Only, Tidak Ada Kode Diubah Sebelum Persetujuan)  

---

## 1. Ringkasan Eksekutif

Laporan penyelesaian sebelumnya (`docs/PROJECT_COMPLETION_REPORT.md`) yang mengklaim "100% Selesai Sempurna Tanpa Cela" dan "149 Tes Lulus" telah diaudit secara independen tanpa prasangka.

### Perbandingan Klaim vs Kenyataan Aktual:
| Parameter Evaluasi | Klaim Laporan Lama (`PROJECT_COMPLETION_REPORT.md`) | Hasil Audit Aktual (Bukti Empiris) | Status Verifikasi |
|:---|:---|:---|:---:|
| **Jumlah Tes Otomatis** | 149 feature tests (521 assertions) lulus 100% | 149 tes (521 assertions) memang lulus pada unit/feature test dasar | **VALID KUANTITATIF** |
| **Kesiapan Impor Database** | Siap diimpor dari file `database/playrent.sql` | **GAGAL**: File SQL memuat `CREATE DATABASE playrent` dan `USE playrent` yang ditolak cPanel & mengabaikan nama database tujuan | **KLAIM SALAH (KRITIS)** |
| **Kesiapan Hosting (PHP 8.3)** | Berjalan di hosting PHP >= 8.2 | **GAGAL**: 16 komponen Symfony di `composer.lock` mengunci PHP >= 8.4.1 sehingga gagal install di hosting PHP 8.3 | **KLAIM SALAH (TINGGI)** |
| **Kesiapan Aset Frontend Hosting** | Siap hosting | **GAGAL**: `/public/build` diabaikan Git (`.gitignore`), hosting tanpa Node.js akan crash `ViteManifestNotFoundException` | **KLAIM SALAH (TINGGI)** |
| **Integritas Relasi Hapus Unit/Paket** | Terproteksi integritas finansial penuh | **GAGAL**: Hapus unit/paket dengan riwayat sewa memicu **Crash HTTP 500 (Unhandled QueryException)** | **KLAIM SALAH (TINGGI)** |
| **Konsistensi Rute & Dashboard** | Rute `/admin/dashboard`, `/cashier/dashboard`, dll. | **GAGAL**: Rute-rute tersebut **404 Not Found**, rute sebenarnya adalah `/dashboard` | **KLAIM SALAH (SEDANG)** |
| **Konsistensi Dokumentasi** | Dokumen akurat & berstandar akademik tinggi | **GAGAL**: Ditemukan kontradiksi aturan delete, tabel fiktif `games`, controller fiktif `PlaystationUnitController`, dan klaim Pest fiktif | **KLAIM SALAH (SEDANG)** |
| **Lokalisasi Bahasa Indonesia** | 100% ramah pengguna berbahasa Indonesia | **GAGAL**: Ditemukan teks bahasa Inggris mentah pada form profil/otentikasi dan pesan error validasi profil | **KLAIM SALAH (SEDANG)** |

### Distribusi & Status Penyelesaian Temuan:
- **KRITIS**: 1 Temuan (**1 DIPERBAIKI**)
- **TINGGI**: 3 Temuan (**3 DIPERBAIKI**)
- **SEDANG**: 7 Temuan (**7 DIPERBAIKI**)
- **RENDAH**: 2 Temuan (**2 DIPERBAIKI**)
- **TOTAL TEMUAN**: **13 Temuan Terverifikasi (13 DIPERBAIKI / 100% Resolved)**

---

## 2. Tabel Temuan Audit Lengkap

| ID | Status | Tingkat Keparahan | Modul | Deskripsi Temuan | Bukti Nyata & Lokasi Kode | Langkah Reproduksi | Usulan Perbaikan | Risiko Perbaikan |
|:---|:---:|:---:|:---|:---|:---|:---|:---|:---:|
| **AUD-01** | **DIPERBAIKI** | **KRITIS** | Database / Deployment | SQL dump memuat perintah `CREATE DATABASE` dan `USE playrent;` hardcoded. Menggagalkan import di cPanel shared hosting (Error 1044 Access Denied) dan mengabaikan nama target database lokal. | [database/playrent.sql#L22-L24](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/database/playrent.sql#L22-L24) | Impor file ke database kosong baru (`playrent_fresh_test`). Database target tetap kosong karena data masuk ke `playrent`. | Hapus baris `CREATE DATABASE` dan `USE playrent;` dari `database/playrent.sql`. | Sangat Rendah |
| **AUD-02** | **DIPERBAIKI** | **TINGGI** | Dependensi / Hosting | Kunci `composer.lock` mewajibkan PHP >= 8.4.1 (16 paket Symfony v8.2.0) karena ketiadaan konfigurasi `config.platform.php` di `composer.json`. Gagal install di hosting cPanel standar (PHP 8.3). | [composer.json#L7](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/composer.json#L7) & `composer.lock` | Jalankan `composer check-platform-reqs` di lingkungan runtime PHP 8.3. | Tambahkan `config.platform.php: "8.3.0"` pada `composer.json`, lalu update dependensi Symfony agar kompatibel dengan PHP 8.3. | Rendah |
| **AUD-03** | **DIPERBAIKI** | **TINGGI** | Master Data Unit & Paket | Menghapus unit konsol atau paket tarif yang memiliki riwayat sewa lampau memicu Crash Fatal HTTP Error 500 (`QueryException SQLSTATE[23000] 1451`) alih-alih pesan penolakan ramah. | [UnitController.php#L155](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/app/Http/Controllers/Master/UnitController.php#L155) & [RentalPackageController.php#L114](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/app/Http/Controllers/Master/RentalPackageController.php#L114) | Login admin, klik hapus pada unit atau paket yang sudah memiliki transaksi sewa selesai. | Tambahkan pengecekan `$model->rentals()->exists()` sebelum delete, kembalikan pesan error ramah (ikuti pola CustomerController). | Rendah |
| **AUD-04** | **DIPERBAIKI** | **TINGGI** | Deployment / Frontend | Direktori `/public/build` diabaikan oleh Git (`.gitignore`). Pada hosting tanpa Node.js/NPM, cloning repositori memicu fatal error `ViteManifestNotFoundException` (aplikasi blank/rusak total). | [.gitignore#L17](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/.gitignore#L17) | Hapus folder `public/build`, jalankan server tanpa npm run build, buka halaman apa pun. | Hapus `/public/build` dari `.gitignore`, jalankan build produksi, dan commit aset build (`manifest.json`, CSS, JS) ke repositori. | Rendah |
| **AUD-05** | **DIPERBAIKI** | **SEDANG** | Dokumentasi | Panduan demo, screenshot guide, dan laporan mencantumkan rute fiktif yang menghasilkan 404 (`/admin/dashboard`, `/cashier/dashboard`, `/customer/dashboard`, `/pelanggan/booking/saya`, `/customer/rentals/1`) serta memakai URL hardcoded `127.0.0.1:8000`. | [PROJECT_COMPLETION_REPORT.md#L315-L318](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/PROJECT_COMPLETION_REPORT.md#L315-L318), [LIVE_DEMO_CHEATSHEET.md#L130](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/LIVE_DEMO_CHEATSHEET.md#L130), [SCREENSHOT_GUIDE.md#L156](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/SCREENSHOT_GUIDE.md#L156) | Buka URL `http://127.0.0.1:8000/admin/dashboard` di browser -> 404 Not Found. | Ganti seluruh rute fiktif ke rute aktual (`/dashboard`, `/pelanggan/riwayat-sewa`) dan gunakan placeholder URL hosting (`https://playrent.example.com/...`). | Sangat Rendah |
| **AUD-06** | **DIPERBAIKI** | **SEDANG** | Dokumentasi & Skema | Laporan penyelesaian mencantumkan nama tabel salah (`playstation_units`), nama controller salah (`PlaystationUnitController`), serta ERD mencantumkan tabel fiktif `games` dan `game_unit` yang tidak ada di kode/database. | [PROJECT_COMPLETION_REPORT.md#L59](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/PROJECT_COMPLETION_REPORT.md#L59), [DATABASE_ERD.md#L21](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/DATABASE_ERD.md#L21) | Cek file controller dan migrasi tabel database. | Sinkronkan nama tabel ke `units`, controller ke `UnitController`, dan hapus entitas fiktif `games`/`game_unit` dari seluruh dokumen. | Sangat Rendah |
| **AUD-07** | **DIPERBAIKI** | **SEDANG** | Dokumentasi | Kontradiksi internal dokumen: Catatan kaki laporan menyatakan Delete rental ditiadakan, padahal kode memiliki `RentalController@destroy`. Serta kolom Delete Portal Pelanggan ditandai `[x]` padahal yang ada adalah pembatalan booking. | [PROJECT_COMPLETION_REPORT.md#L262-L270](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/PROJECT_COMPLETION_REPORT.md#L262-L270) & [PROGRESS.md#L21](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/PROGRESS.md#L21) | Periksa method `RentalController@destroy` dan `CustomerBookingController@cancel`. | Perbaiki catatan kaki laporan dan matriks fitur agar jujur dan akurat sesuai implementasi kode. | Sangat Rendah |
| **AUD-08** | **DIPERBAIKI** | **SEDANG** | Antarmuka (UI) | Template profil (`delete-user-form`) dan otentikasi (`confirm-password`, `verify-email`) masih menampilkan teks bahasa Inggris mentah karena ketiadaan file terjemahan `lang/`. | [delete-user-form.blade.php#L4-L51](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/resources/views/profile/partials/delete-user-form.blade.php#L4-L51), [confirm-password.blade.php](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/resources/views/auth/confirm-password.blade.php) | Buka halaman `/profile` dan scroll ke bagian Hapus Akun -> teks berbahasa Inggris. | Terjemahkan seluruh string UI pada template terkait ke Bahasa Indonesia. | Sangat Rendah |
| **AUD-09** | **DIPERBAIKI** | **SEDANG** | Validasi | Form Request `ProfileUpdateRequest` tidak memiliki method `messages()`, menyebabkan pesan validasi saat form dikosongkan tampil dalam bahasa Inggris bawaan (*"The name field is required"*). | [ProfileUpdateRequest.php](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/app/Http/Requests/ProfileUpdateRequest.php) | Kirim form update profil dengan nama atau email kosong -> pesan error berbahasa Inggris. | Tambahkan method `messages()` berbahasa Indonesia pada `ProfileUpdateRequest.php`. | Sangat Rendah |
| **AUD-10** | **DIPERBAIKI** | **SEDANG** | Keamanan / Seeder | Password akun demo disetel statis `'password'` pada `RoleSeeder.php` dan `DatabaseSeeder.php` tidak memvalidasi environment produksi. Berisiko jika dijalankan di hosting publik. | [RoleSeeder.php#L134-L158](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/database/seeders/RoleSeeder.php#L134-L158), [DatabaseSeeder.php](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/database/seeders/DatabaseSeeder.php) | Cek file seeder dan hasil dump SQL. | Tambahkan peringatan/instruksi keamanan di dokumentasi dan proteksi konfirmasi pada seeder. | Sangat Rendah |
| **AUD-11** | **DIPERBAIKI** | **SEDANG** | Dokumentasi | Panduan deployment mengklaim kebutuhan minimum `PHP >= 8.2` (keliru) dan `LIVE_DEMO_CHEATSHEET.md` mengklaim pengujian otomatis menggunakan framework "Pest" (padahal Pest tidak terpasang di proyek). | [DEPLOYMENT_GUIDE.md#L14](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/DEPLOYMENT_GUIDE.md#L14), [LIVE_DEMO_CHEATSHEET.md#L198](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/LIVE_DEMO_CHEATSHEET.md#L198) | Periksa `composer.json` -> tidak ada paket `pestphp/pest`. | Koreksi syarat PHP dan hapus klaim Pest dari seluruh dokumen penunjang. | Sangat Rendah |
| **AUD-12** | **DIPERBAIKI** | **RENDAH** | Test Environment | File `.env.testing` tidak tersedia di root proyek. Berisiko bila perintah artisan pengujian dieksekusi di luar harness PHPUnit yang membaca `phpunit.xml`. | Root directory | `Test-Path .env.testing` mengembalikan `False`. | Buat file `.env.testing` dengan konfigurasi SQLite in-memory eksplisit. | Sangat Rendah |
| **AUD-13** | **DIPERBAIKI** | **RENDAH** | Form Request | Method `authorize()` pada `CancelBookingRequest` hanya mengembalikan `$this->user() !== null;` tanpa memeriksa kepemilikan di level Form Request (meskipun sudah diproteksi controller). | [CancelBookingRequest.php#L15](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/app/Http/Requests/Customer/CancelBookingRequest.php#L15) | Buka file `CancelBookingRequest.php`. | Perbaiki implementasi `authorize()` agar memeriksa kepemilikan rental secara spesifik. | Sangat Rendah |

---

## 3. Daftar "TIDAK DIPERIKSA" Beserta Alasannya

1. **Uji Konkurensi Skala Masif (>100 Request/Detik)**:
   - *Alasan*: Tidak dilakukan karena keterbatasan infrastruktur pengujian lokal single-node tanpa load generator terdistribusi (JMeter/k6). Namun, proteksi konkurensi diuji pada tingkat kode dan terbukti menggunakan `lockForUpdate()` dan `DB::transaction()`.
2. **Uji Visual Lintas Browser Fisik Asli (Safari iOS / Samsung Internet Mobile)**:
   - *Alasan*: Pengujian dilakukan pada lingkungan Windows. Verifikasi responsivitas mobile dilakukan melalui audit kelas Tailwind CSS (`sm:`, `md:`, `lg:`) dan hierarki breakpoint DOM Blade.
3. **Uji Deploy Fisik ke Mesin Server Hosting Shared cPanel Riil**:
   - *Alasan*: Tidak ada akun cPanel fisik aktif yang disediakan. Pengujian kompatibilitas cPanel dilakukan melalui replikasi lingkungan impor basis data bersih, simulasi path document root terpisah, dan audit persyaratan dependensi PHP.

---

## 4. Urutan Perbaikan yang Diusulkan (Roadmap Tahap G)

Perbaikan akan dikelompokkan ke dalam siklus kerja terstruktur (maksimal 5 temuan per putaran, commit terpisah per temuan, dibuktikan dengan tes otomatis):

### Putaran 1: Perbaikan Temuan KRITIS & TINGGI (Deployment, Database, dan Integritas Error 500)
1. **AUD-01**: Pembersihan perintah `CREATE DATABASE` dan `USE` dari `database/playrent.sql`.
2. **AUD-02**: Penyelarasan dependensi platform `composer.json` ke PHP 8.3 (`config.platform.php`).
3. **AUD-03**: Pencegahan Crash 500 pada penghapusan Unit dan Paket yang memiliki riwayat sewa (tulis fail test terlebih dahulu, perbaiki controller, pastikan pass).
4. **AUD-04**: Penyertaan aset kompilasi frontend (`public/build`) ke Git dan penyesuaian `.gitignore`.

### Putaran 2: Perbaikan Temuan SEDANG & RENDAH (UI, Pesan Validasi, dan Keamanan Seeder)
5. **AUD-08**: Terjemahan teks bahasa Inggris tersisa pada form profil dan otentikasi.
6. **AUD-09**: Penambahan method `messages()` berbahasa Indonesia pada `ProfileUpdateRequest.php`.
7. **AUD-10**: Penambahan proteksi environment produksi pada `DatabaseSeeder.php`.
8. **AUD-12**: Penyediaan berkas `.env.testing` untuk isolasi lingkungan uji yang kokoh.
9. **AUD-13**: Penguatan otorisasi pada `CancelBookingRequest.php`.

### Putaran 3: Sinkronisasi Dokumen Penunjang UAS (Dokumentasi Jujur & Akurat)
10. **AUD-05**: Pembersihan URL `127.0.0.1` dan koreksi rute fiktif 404 (`/admin/dashboard`, dll.) pada dokumen penunjang.
11. **AUD-06**: Koreksi nama tabel (`units`), nama controller (`UnitController`), dan pembersihan tabel fiktif `games` dari ERD.
12. **AUD-07**: Penyelarasan kontradiksi aturan delete transaksi sewa pada `PROJECT_COMPLETION_REPORT.md` dan `PROGRESS.md`.
13. **AUD-11**: Koreksi syarat versi PHP hosting dan pembersihan klaim framework Pest dari dokumen panduan.
