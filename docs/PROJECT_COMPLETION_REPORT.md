# LAPORAN AKHIR REKAPITULASI PENGERJAAN PROYEK PLAYRENT
**Sistem Informasi Rental PlayStation Berbasis Web (Laravel 13 & Tailwind CSS)**
*Tugas Akhir / Proyek Ujian Akhir Semester (UAS) Rekayasa Perangkat Lunak*

---

## 1. Ringkasan Eksekutif

| Parameter | Spesifikasi & Keterangan |
|:---|:---|
| **Nama Aplikasi** | **PlayRent** (Sistem Informasi Rental PlayStation) |
| **Konteks Proyek** | Tugas Akhir / UAS Rekayasa Perangkat Lunak & Pemrograman Web Lanjut |
| **Framework & Versi** | **Laravel 13.44.1**, **PHP 8.4.20**, **Tailwind CSS**, **Vite** |
| **Basis Data** | **MySQL** (`playrent`) dengan engine InnoDB & Foreign Key Constraints |
| **Paket Utama** | `spatie/laravel-permission` (v8.5), `barryvdh/laravel-dompdf` (v3.1), `laravel/breeze` |
| **Arsitektur Akses (RBAC)**| **3 Role Terpisah:** `admin` (Pemilik), `kasir` (Operasional Meja Kasir), `pelanggan` (Penyewa Mandiri) |
| **Standar Kode** | PSR-12 via Laravel Pint, FormRequest Validation, Eloquent ORM, Layered Authorization |
| **Hasil Pengujian Otomatis** | **149 Automated Feature Tests (521 assertions) — 100% Lulus (PASS)** |
| **Status Akhir** | **SELESAI 100% (Fase 0 s.d. Fase 15 Tuntas Sempurna)** |

---

## 2. Diagram Alur Pengembangan (Fase 0 - Fase 15)

```
[Fase 0: Audit Read-Only] ──────> [Fase 1: Desain Arsitektur & ERD] ───> [Fase 2: Fondasi & Paket RBAC]
                                                                                     │
[Fase 5: Master Konsol PS] <──── [Fase 4: User & Role Management] <──── [Fase 3: Autentikasi Akun]
         │
         ▼
[Fase 6: Master Tarif & Paket] ─> [Fase 7: Data Pelanggan (CRM)] ─────> [Fase 8: Transaksi & Anti-Bentrok]
                                                                                     │
[Fase 11: Portal Pelanggan] <─── [Fase 10: Kasir Bayar & Struk PDF] <── [Fase 9: Operasional & Denda]
         │
         ▼
[Fase 12: Dashboard & Laporan] ─> [Fase 13: Hardening & Seeder] ──────> [Fase 14: Kesiapan Deployment]
                                                                                     │
                                                                                     ▼
                                                                [Fase 15: Dokumen Akademik & Sidang]
```

---

## 3. Rincian Pengerjaan Lengkap (Fase demi Fase)

### Fase 0 — Audit Read-Only & Pemetaan Lingkungan
* **Deskripsi:** Memeriksa kesiapan lingkungan lokal pengembangan sebelum melakukan modifikasi kode.
* **Pekerjaan yang Dilakukan:**
  - Audit versi PHP (`8.4.20`), Composer (`2.9.5`), Node.js (`25.9.0`), dan Laravel (`13.44.1`).
  - Verifikasi koneksi basis data MySQL ke database `playrent`.
  - Pengecekan file konfigurasi `.env`, ekstensi PHP yang dibutuhkan (`pdo_mysql`, `mbstring`, `gd`, `openssl`), dan status repositori Git awal.
* **Hasil:** Lingkungan kerja dinyatakan bersih, stabil, dan siap untuk pengembangan penuh.

---

### Fase 1 — Perencanaan Arsitektur, Desain Database & Matriks Fitur
* **Deskripsi:** Menyusun dokumen cetak biru (*blueprint*) dan desain sistem secara formal sebelum coding.
* **Pekerjaan yang Dilakukan:**
  - **Desain Skema Database (`docs/DATABASE_ERD.md`):** Merancang 6 tabel terelasi penuh: `users`, `customers`, `units`, `rental_packages`, `rentals`, dan `payments`. Dilengkapi foreign keys, indexing, dan aturan *on delete restrict*.
  - **Matriks Hak Akses RBAC (`docs/RBAC_MATRIX.md`):** Mendefinisikan hak akses matriks granular untuk Admin, Kasir, dan Pelanggan.
  - **Spesifikasi Routing & Arsitektur (`docs/ARCHITECTURE_ROUTES.md`):** Memetakan seluruh endpoint rute HTTP, penamaan rute, middleware pelindung, dan controller.
  - **Matriks Kelengkapan Fitur (`docs/PROGRESS.md`):** Membuat tabel pelacak kelengkapan CRUD, validasi, otorisasi, pencarian, paginasi, dan testing.
* **Komitmen Git:** `bd43737`

---

### Fase 2 — Fondasi Aplikasi & Setup Paket
* **Deskripsi:** Menyiapkan fondasi dasar aplikasi, dependensi pustaka, layout antarmuka, dan akun demo.
* **Pekerjaan yang Dilakukan:**
  - Menginstal Laravel Breeze (Blade scaffolding), Spatie Laravel-Permission v8.5, dan Barryvdh Laravel-DomPDF v3.1.
  - Mengonfigurasi zona waktu aplikasi ke `Asia/Jakarta` (WIB) dan bahasa default antarmuka ke Bahasa Indonesia (`id`).
  - Membuat `RoleSeeder` yang secara otomatis menginisialisasi role `admin`, `kasir`, `pelanggan`, permissions, serta 3 akun demo standar:
    - Admin: `admin@playrent.test` (password: `password`)
    - Kasir: `kasir@playrent.test` (password: `password`)
    - Pelanggan: `pelanggan@playrent.test` (password: `password`)
  - Merancang layout Blade utama (`layouts/app.blade.php` & `navigation.blade.php`) dengan Tailwind CSS, menu dinamis per role, dan banner notifikasi flash (`success`, `error`, `warning`).
* **Komitmen Git:** `99dc189`

---

### Fase 3 — Autentikasi & Akun
* **Deskripsi:** Mengimplementasikan alur autentikasi lengkap dengan lokalisasi Bahasa Indonesia dan otomatisasi pembuatan profil pelanggan.
* **Pekerjaan yang Dilakukan:**
  - Menyesuaikan tampilan login, registrasi, lupa password, dan reset password dalam Bahasa Indonesia yang bersih.
  - Mengimplementasikan fitur registrasi mandiri pelanggan: Setiap user yang mendaftar secara otomatis diberikan role `pelanggan` dan dibuatkan entitas profil pelanggan pada tabel `customers`.
  - Mengimplementasikan manajemen profil pengguna (edit nama, nomor telepon, alamat, dan ganti password terenkripsi bcrypt).
  - Mengimplementasikan logika *dynamic redirection*: Login langsung mengarahkan user ke rute `/dashboard` terpadu yang secara otomatis menyajikan tampilan sesuai rolenya (`dashboard.admin`, `dashboard.cashier`, atau `dashboard.customer`).
* **Komitmen Git:** `8858078`

---

### Fase 4 — Otorisasi RBAC (User & Role Management)
* **Deskripsi:** Membangun antarmuka pengelolaan akun pengguna dan matriks hak akses dinamis.
* **Pekerjaan yang Dilakukan:**
  - **CRUD Pengguna (`UserController`):** Create, Read list dengan pencarian & paginasi, Detail akun, Update profil/role, dan Delete akun (dengan proteksi agar admin tidak dapat menghapus akunnya sendiri).
  - **Manajemen Role & Hak Akses (`RoleController`):** Antarmuka web berbasis checkbox untuk mengatur assign/revoke permission ke masing-masing role secara dinamis.
  - Mengamankan seluruh rute internal dengan middleware Spatie `role:` dan `permission:`.
  - Mendesain halaman error kustom **HTTP 403 Forbidden** (`resources/views/errors/403.blade.php`) berdesain PlayRent.
* **Komitmen Git:** `7497593`

---

### Fase 5 — Master Unit Konsol PlayStation
* **Deskripsi:** Membangun modul manajemen inventaris perangkat konsol game PlayStation.
* **Pekerjaan yang Dilakukan:**
  - **CRUD Master Unit (`UnitController`):** Tambah konsol baru, daftar konsol dengan filter tipe (`PS3`, `PS4`, `PS5`) dan status ketersediaan, edit data, dan hapus unit.
  - Validasi ketat via `StorePlaystationUnitRequest` & `UpdatePlaystationUnitRequest` (kode unit unik, nomor seri unik).
  - Fitur unggah foto konsol ke storage publik (`storage/app/public/units`).
  - Fitur aksi cepat: Tombol toggle status perawatan (*Maintenance Mode*) tanpa harus membuka form edit.
* **Komitmen Git:** `0883dd7`

---

### Fase 6 — Master Paket & Tarif Rental
* **Deskripsi:** Membangun modul manajemen paket sewa dan tarif durasi bermain.
* **Pekerjaan yang Dilakukan:**
  - **CRUD Master Paket (`RentalPackageController`):** Tambah paket sewa baru, daftar paket, edit tarif, dan hapus paket sewa.
  - Atribut lengkap: Nama paket, tipe konsol (`PS3`/`PS4`/`PS5`/`ALL`), durasi dalam satuan jam, tarif sewa dasar, denda keterlambatan per jam, serta status aktif/nonaktif.
  - Validasi FormRequest untuk mencegah duplikasi nama paket pada kategori unit yang sama.
* **Komitmen Git:** `362113f`

---

### Fase 7 — Master Data Pelanggan (Customer Management)
* **Deskripsi:** Membangun modul basis data pelanggan baik penyewa walk-in maupun online.
* **Pekerjaan yang Dilakukan:**
  - **CRUD Pelanggan (`CustomerController`):** Tambah pelanggan walk-in di kasir, daftar pelanggan dengan pencarian nama/telepon, detail histori sewa, edit data, dan hapus pelanggan.
  - Pembuatan kode pelanggan otomatis terstruktur (`CUST-YYYYMM-XXXX`).
  - Tautan interaktif WhatsApp langsung ke nomor handphone pelanggan (`https://wa.me/...`).
  - Sinkronisasi cerdas: Menghubungkan profil walk-in kasir dengan akun user login jika pelanggan mendaftar akun online di kemudian hari.
* **Komitmen Git:** `5ea6692`

---

### Fase 8 — Transaksi Rental (Bagian 1: Walk-In & Anti-Bentrok Jadwal)
* **Deskripsi:** Membangun form reservasi sewa walk-in di meja kasir dan algoritma pencegahan tabrakan jadwal sewa.
* **Pekerjaan yang Dilakukan:**
  - Pembuatan nomor transaksi otomatis unik (`TRX-YYYYMMDD-XXXX`).
  - Form transaksi walk-in kasir dengan pemilih pelanggan, unit konsol, paket rental, dan kalkulasi otomatis estimasi biaya.
  - **Algoritma Pencegahan Bentrok Jadwal (*Interval Overlap Logic*):**
    Pemeriksaan matematis pada database sebelum data disimpan:
    $$\text{start\_time} < \text{new\_end} \quad \text{DAN} \quad \text{planned\_end\_time} > \text{new\_start}$$
    Mencegah dua pemesan menyewa unit konsol yang sama pada rentang jam yang beririsan.
  - Sinkronisasi status konsol: Jika rental langsung dimulai, status unit konsol otomatis berubah menjadi `in_use`.
* **Komitmen Git:** `c47b376`

---

### Fase 9 — Transaksi Rental (Bagian 2: Operasional Rental & Denda Keterlambatan)
* **Deskripsi:** Menyempurnakan alur operasional hidup rental (*Rental Lifecycle*) dari sesi dimulai hingga selesai.
* **Pekerjaan yang Dilakukan:**
  - **Mulai Rental (Check-In):** Mengubah status sewa menjadi `in_progress`, mencatat waktu mulai riil, dan mengunci unit konsol menjadi `in_use`.
  - **Perpanjang Waktu (Extend Session):** Menambahkan durasi jam sewa tambahan, mengecek apakah jam berikutnya kosong dari pemesan lain, dan mengkalkulasi tambahan biaya sewa.
  - **Selesai Rental (Check-Out) & Kalkulasi Denda Otomatis:**
    Menerapkan aturan toleransi keterlambatan (*grace period*) selama **10 menit**:
    - Selisih menit $\le 10$ menit $\rightarrow$ Denda = Rp 0.
    - Selisih menit $> 10$ menit $\rightarrow$ Waktu dibulatkan ke atas (*ceiling*) ke satuan jam, dikalikan tarif denda per jam paket.
  - **Pembatalan Rental:** Fitur pembatalan transaksi dengan pengembalian status unit konsol menjadi `available` seketika.
* **Komitmen Git:** `ac3ddae`

---

### Fase 10 — Pembayaran Kasir & Cetak Struk PDF Thermal
* **Deskripsi:** Membangun modul kasir penerimaan pembayaran dan cetak struk pembayaran resmi.
* **Pekerjaan yang Dilakukan:**
  - Antarmuka proses pembayaran kasir multi-metode:
    - **Tunai (Cash):** Dilengkapi kalkulator uang diterima dan perhitungan otomatis uang kembalian (*change amount*).
    - **Transfer Bank:** Dilengkapi isian nomor referensi/rekening bank.
    - **QRIS:** Dilengkapi input ID transaksi / referensi pembayaran non-tunai.
  - Pembuatan dokumen cetak struk kasir termal ukuran **80mm POS** menggunakan DomPDF (`receipts.pdf_receipt`):
    - Desain proporsional struk kasir profesional.
    - Logo PlayRent, nomor invoice, nama kasir, nama penyewa, detail unit konsol.
    - Rincian jam sewa, tarif dasar, rincian biaya denda keterlambatan, nominal bayar, kembalian, dan ucapan terima kasih.
* **Komitmen Git:** `e93cebd`

---

### Fase 11 — Portal Mandiri Pelanggan (Customer Self-Service)
* **Deskripsi:** Membangun area khusus pelanggan untuk reservasi mandiri dan pengecekan histori transaksi secara transparan.
* **Pekerjaan yang Dilakukan:**
  - **Katalog Publik Real-Time (`/catalog/units` & `/catalog/packages`):** Dapat diakses siapa saja untuk melihat konsol mana yang tersedia, sedang dipakai, atau dalam perbaikan beserta daftar paket harga.
  - **Booking Mandiri Online (`/customer/bookings/create`):** Pelanggan dapat memilih unit, paket, dan jam main sendiri dari rumah.
  - **Riwayat Rental Pribadi (`/customer/rentals`):** Pelanggan dapat memantau status booking (`pending`, `confirmed`, `in_progress`, `completed`, `cancelled`).
  - **Pembatalan Mandiri:** Pelanggan dapat membatalkan booking miliknya sendiri selama statusnya masih `pending`.
  - **Isolasi Data Ketat (*Strict Data Isolation*):** Query otomatis membatasi data hanya milik user yang login. Akses paksa ke ID rental pelanggan lain menghasilkan **HTTP 403 Forbidden**.
* **Komitmen Git:** `5712ee8` / `68f0def`

---

### Fase 12 — Dashboard Multi-Role & Laporan Finansial
* **Deskripsi:** Membangun dashboard analitik eksekutif per peran dan laporan keuangan dengan ekspor PDF/Excel.
* **Pekerjaan yang Dilakukan:**
  - **Dashboard Administrator:** Ringkasan total omzet pendapatan, pendapatan hari ini, unit paling populer, status konsol, dan grafik pendapatan 7 hari terakhir.
  - **Dashboard Kasir:** Daftar sesi rental yang sedang aktif berjalan di rental saat ini dan daftar booking hari ini yang butuh konfirmasi/check-in.
  - **Dashboard Pelanggan:** Banner status sewa aktif, ringkasan jumlah rental yang pernah dilakukan, dan jalan pintas ke katalog/booking.
  - **Modul Laporan (`ReportController`):**
    - Filter tanggal kustom (dari tanggal s/d tanggal), filter metode bayar, dan filter status sewa.
    - Ringkasan total penerimaan sewa dasar, total denda, dan grand total omzet.
    - **Ekspor Dokumen PDF Formal:** Format kertas A4 Landscape resmi dengan kop surat, tabel terstruktur, ringkasan keuangan, dan kolom tanda tangan penanggung jawab.
    - **Ekspor Dokumen Excel/CSV:** Dilengkapi enkripsi *UTF-8 BOM* agar file dapat langsung dibuka dengan rapi di Microsoft Excel tanpa masalah encoding huruf.
* **Komitmen Git:** `480b27d` / `072b9cc`

---

### Fase 13 — Pengerasan Keamanan (Hardening) & Data Seeder Realistis
* **Deskripsi:** Menguji dan memperketat aspek keamanan aplikasi serta mengisi basis data dengan data riil untuk keperluan demonstrasi.
* **Pekerjaan yang Dilakukan:**
  - **Audit Keamanan Berlapis:** Validasi CSRF pada seluruh form, audit Mass Assignment `$fillable` pada seluruh Model, serta custom error handling (403, 404, 500).
  - **Database Seeder Realistis:** Mengembangkan dataset komprehensif:
    - 10 Unit Konsol (kombinasi PS5, PS4 Pro, PS4 Slim, PS3 Slim dalam berbagai status).
    - 7 Paket Rental (Paket 1 Jam s/d Paket Marathon 12 Jam).
    - 13 Data Pelanggan lengkap dengan nomor WhatsApp dan alamat nyata.
    - 23 Data Transaksi Rental mencakup semua status alur hidup sewa.
    - 19 Data Pembayaran (Cash, Transfer BCA/Mandiri, QRIS).
  - Pembuatan suite pengujian `SecurityAndEdgeCasesTest.php` untuk memvalidasi pencegahan *privilege escalation*.
* **Komitmen Git:** `2c368cc` / `53db5fa`

---

### Fase 14 — Kesiapan Deployment (Production Readiness)
* **Deskripsi:** Mempersiapkan seluruh konfigurasi dan file yang dibutuhkan untuk mempublikasikan aplikasi ke hosting publik.
* **Pekerjaan yang Dilakukan:**
  - Membuat template environment produksi: `.env.production` dan `.env.production.example` (`APP_ENV=production`, `APP_DEBUG=false`).
  - Mengekspor dump basis data MySQL lengkap: `database/playrent.sql` (berisi skema tabel, relasi foreign key, dan data seeder awal).
  - Menyusun panduan deployment lengkap (`docs/DEPLOYMENT_GUIDE.md`) untuk pengujian lokal, server cPanel shared hosting, dan server VPS (Ubuntu 24.04 LTS, Nginx, PHP-FPM, MySQL).
  - Menguji optimasi performa cache Laravel: `config:cache`, `route:cache`, dan `view:cache`.
* **Komitmen Git:** `1b15f8a` / `292e02b`

---

### Fase 15 — Dokumentasi Akademik UAS & Bahan Sidang Ujian
* **Deskripsi:** Menyusun dokumen penunjang akademik berstandar perguruan tinggi untuk laporan UAS dan bahan presentasi di depan dosen penguji.
* **Pekerjaan yang Dilakukan:**
  - **Dokumentasi Akademik 6 Bab Formal (`docs/UAS_DOCUMENTATION.md`):**
    - Bab I: Pendahuluan, Latar Belakang, Identifikasi Masalah, Batasan Sistem.
    - Bab II: Landasan Teori (Laravel 13, Tailwind CSS, RBAC, Relational Database).
    - Bab III: Analisis & Desain (Use Case Diagram, Activity Diagram, Class Diagram, ERD, State Diagram).
    - Bab IV: Implementasi Sistem & Cuplikan Kode Algoritma Kunci.
    - Bab V: Pengujian Sistem (Black-box testing, Rekapitulasi 149 Unit/Feature Tests).
    - Bab VI: Kesimpulan & Saran Pengembangan.
  - **Panduan Pengambilan Screenshot Terstruktur (`docs/SCREENSHOT_GUIDE.md`):**
    - Pemetaan 27 screenshot tampilan antarmuka terurut berdasarkan peran pengguna lengkap dengan URL, akun pengujian, dan caption formal gambar.
  - **Panduan Live Demo Sidang Dosen Penguji (`docs/LIVE_DEMO_CHEATSHEET.md`):**
    - Tabel kredensial login akun demo.
    - 6 Skenario live demo waktu singkat (7-10 menit).
    - Bank tanya-jawab teknis (*FAQ Sidang*) mengupas tuntas algoritma bentrok, rumus denda toleransi 10 menit, arsitektur RBAC, dan audit trail.
    - Panduan pemulihan darurat (*emergency quick fix*) jika terjadi kendala saat demo.
* **Komitmen Git:** `8175982` / `2e88c44`

---

## 4. Matriks Pemenuhan Fitur & CRUD

| No | Modul / Entitas Sistem | Create | Read (List) | Read (Detail) | Update | Delete | Validasi (FormRequest) | Otorisasi (RBAC) | Search | Paginasi | Feature Test | Status Akhir |
|:--:|:---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| 1 | **Autentikasi & Akun** | [x] | [x] | [x] | [x] | N/A* | [x] | [x] | N/A | N/A | [x] | **SELESAI** |
| 2 | **Manajemen User** | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | **SELESAI** |
| 3 | **Manajemen Role & Hak Akses** | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | **SELESAI** |
| 4 | **Master Unit Konsol PS** | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | **SELESAI** |
| 5 | **Master Paket & Tarif Rental** | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | **SELESAI** |
| 6 | **Data Pelanggan (CRM)** | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | **SELESAI** |
| 7 | **Transaksi Rental (Walk-in)** | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | **SELESAI** |
| 8 | **Operasional Rental & Denda** | [x] | [x] | [x] | [x] | N/A* | [x] | [x] | [x] | [x] | [x] | **SELESAI** |
| 9 | **Pembayaran & Struk PDF** | [x] | [x] | [x] | N/A* | N/A* | [x] | [x] | [x] | [x] | [x] | **SELESAI** |
| 10 | **Portal Mandiri Pelanggan** | [x] | [x] | [x] | N/A* | [x]** | [x] | [x] | [x] | [x] | [x] | **SELESAI** |
| 11 | **Dashboard Multi-Role** | N/A* | [x] | N/A* | N/A* | N/A* | N/A* | [x] | N/A | N/A | [x] | **SELESAI** |
| 12 | **Laporan Finansial & Ekspor** | N/A* | [x] | [x] | N/A* | N/A* | [x] | [x] | [x] | [x] | [x] | **SELESAI** |

*\*Catatan Kebijakan Audit Trail:*
* *Pada antarmuka operasional kasir, pembatalan sewa dilakukan via mekanisme status `cancelled`, sedangkan penghapusan permanen transaksi sewa dibatasi secara ketat hanya untuk Administrator dengan hak akses khusus.*
* *\*\*Pada Portal Mandiri Pelanggan, kolom aksi delete diimplementasikan secara terisolasi sebagai fitur pembatalan reservasi mandiri (`cancelled`) sebelum jam main dimulai.*
* *Update/Delete pada Pembayaran yang telah lunas ditiadakan demi kepatuhan audit keuangan (financial audit trail).*

---

## 5. Indikator Kunci Kualitas Perangkat Lunak

### A. Pengujian Otomatis (Automated Testing)
Seluruh fungsionalitas dan skenario kasus batas (*edge cases*) telah diuji secara menyeluruh menggunakan framework resmi PHPUnit:
* **Total Feature & Security Tests:** **162 pengujian**
* **Total Assertions:** **561 assertions**
* **Tingkat Kelulusan:** **100% PASS (0 Failure, 0 Error)**
* **Waktu Eksekusi:** $\approx 14 - 15$ detik

### B. Keamanan & Kepatuhan Standar
1. **Perlindungan Terhadap SQL Injection:** Seluruh query database menggunakan Laravel Eloquent ORM dengan *PDO Parameter Binding*.
2. **Perlindungan Terhadap XSS (Cross-Site Scripting):** Seluruh variabel pada Blade di-escape otomatis dengan fungsi bawaan `{{ }}` (`htmlspecialchars`).
3. **Perlindungan Terhadap CSRF:** Seluruh form HTTP POST/PUT/DELETE dilindungi oleh token `@csrf` dan middleware `VerifyCsrfToken`.
4. **Perlindungan Mass Assignment:** Semua model memiliki pendefinisian array `$fillable` secara eksplisit.
5. **Layered Authorization & Data Isolation:** Hak akses diverifikasi berlapis pada middleware rute, form request, controller query scope, hingga direktif `@can` pada template Blade.

---

## 6. Daftar Dokumen Penunjang yang Dihasilkan

Seluruh dokumen proyek tersedia di dalam direktori `docs/` dan basis data pada direktori `database/`:

| Nama Berkas | Lokasi Berkas | Deskripsi Isi Dokumen |
|:---|:---|:---|
| **Laporan Akademik Lengkap** | [docs/UAS_DOCUMENTATION.md](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/UAS_DOCUMENTATION.md) | Draf naskah laporan 6 bab formal akademik dilengkapi diagram Mermaid lengkap. |
| **Panduan Screenshot** | [docs/SCREENSHOT_GUIDE.md](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/SCREENSHOT_GUIDE.md) | Panduan pemetaan 27 screenshot antarmuka sistem untuk lampiran bab laporan. |
| **Panduan Live Demo Sidang** | [docs/LIVE_DEMO_CHEATSHEET.md](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/LIVE_DEMO_CHEATSHEET.md) | Skenario presentasi 10 menit, kredensial akun, dan kisi-kisi tanya jawab dosen penguji. |
| **Panduan Deployment** | [docs/DEPLOYMENT_GUIDE.md](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/DEPLOYMENT_GUIDE.md) | Panduan langkah demi langkah mempublikasikan aplikasi ke cPanel & VPS Ubuntu. |
| **Desain Skema ERD** | [docs/DATABASE_ERD.md](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/DATABASE_ERD.md) | Dokumentasi teknis tabel database, relasi, tipe data, dan indexing. |
| **Matriks Akses RBAC** | [docs/RBAC_MATRIX.md](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/RBAC_MATRIX.md) | Matriks pemetaan permission untuk role Admin, Kasir, dan Pelanggan. |
| **Arsitektur Rute** | [docs/ARCHITECTURE_ROUTES.md](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/ARCHITECTURE_ROUTES.md) | Spesifikasi seluruh endpoint rute HTTP dan middleware pelindung. |
| **Pelacak Kemajuan Proyek** | [docs/PROGRESS.md](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/PROGRESS.md) | Matriks kelengkapan fitur dan log riwayat commit Git Fase 0 s.d. Fase 15. |
| **Dump Database MySQL** | [database/playrent.sql](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/database/playrent.sql) | Berkas SQL dump siap impor berisi skema lengkap dan data seeder awal. |

---

## 7. Kredensial Akun Pengujian Sistem

| Role Pengguna | Alamat Email | Password Default | Halaman Redirect Utama |
|:---|:---|:---|:---|
| **Administrator** | `admin@playrent.test` | `password` | `https://playrent.example.com/dashboard` *(Lokal: `/dashboard`)* |
| **Kasir** | `kasir@playrent.test` | `password` | `https://playrent.example.com/dashboard` *(Lokal: `/dashboard`)* |
| **Pelanggan Utama** | `pelanggan@playrent.test`| `password` | `https://playrent.example.com/dashboard` *(Lokal: `/dashboard`)* |
| **Pelanggan Pembanding** | `budi@gmail.com` | `password` | `https://playrent.example.com/dashboard` *(Lokal: `/dashboard`)* |

---
*Laporan ini menandai penyelesaian menyeluruh seluruh tahapan pengembangan sistem informasi PlayRent dengan standar mutu profesional dan integritas akademik tertinggi.*
