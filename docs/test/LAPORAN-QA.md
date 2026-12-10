# Laporan Audit QA & Verifikasi Logika Bisnis — Aplikasi PlayRent

- **Tanggal Audit**: 9 Desember 2026
- **Lingkungan Uji**: PHP `8.4.28`, Laravel `^13.17`, MySQL `playrent_test` (terisolasi dari `playrent`), Zona Waktu `Asia/Jakarta`
- **Mode**: Audit Read-Only (kode aplikasi tidak diubah; seluruh pengujian dijalankan melalui PHPUnit & skrip paralel pada `playrent_test`)

---

## 1. Ringkasan Eksekutif

- **Total Pengujian Dieksekusi**:
  - Suite bawaan (`php artisan test` pada SQLite `:memory:`): **171 tes lulus** (697 assertions).
  - Suite Audit Fase 2–9 (`./vendor/bin/phpunit -c docs/test/phpunit.mysql.xml tests/Feature/Audit` pada MySQL `playrent_test`): **40 tes lulus** (330 assertions).
  - Uji Race Condition paralel (`docs/test/race-condition-check.php` pada `playrent_test`): **1 skenario dieksekusi** (mencegah double-booking, namun worker kedua mengembalikan HTTP 500).
- **Belum Terverifikasi**:
  - Pengiriman email reset password/verifikasi via server SMTP nyata (di lingkungan uji memakai `MAIL_MAILER=array`).
  - Uji visual/responsif klik langsung di browser interaktif (layout responsif & PDF 80mm diverifikasi melalui kode Blade, DOMPDF output `%PDF-`, dan HTTP response).

### Verdict
**Logika bisnis dasar (autentikasi, RBAC, isolasi data pelanggan, CRUD master, dan kalkulasi dasar sewa/pembayaran) SUDAH berjalan baik, NAMUN secara keseluruhan BELUM SEPENUHNYA SESUAI untuk operasional produksi** karena masih terdapat **3 temuan Kritis** dan **2 temuan Tinggi** pada:
1. Validasi ulang bentrok jadwal saat `start()` dan sesi `in_progress` yang melewati `planned_end_time` (overdue).
2. Sinkronisasi `payment_status` ketika tagihan bertambah akibat `extend()` atau denda `finish()` setelah pembayaran lunas di awal.
3. Sinkronisasi status fisik `units` saat satu unit memiliki lebih dari satu transaksi aktif/booking di hari yang sama.

---

## 2. Matriks Cakupan (Inventaris → Pengujian → Hasil)

Daftar lengkap 84 route ada di [00-inventaris.md](file:///C:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/test/00-inventaris.md).

| Kelompok Fitur / Route | ID Tes Terhubung | Hasil | Catatan |
|---|---|---|---|
| Publik (`/`, `/up`, `/katalog/unit`, `/katalog/paket`) | `Phase2AuthAndRbacTest::test_rbac_access_matrix_across_all_roles`, cek HTTP Fase 1 | **LOLOS** | HTTP 200 untuk semua peran |
| Auth (`/register`, `/login`, `/logout`, `/forgot-password`, `/profile`) | `Phase2AuthAndRbacTest::test_auth_*`, `test_password_reset_link_request` | **LOLOS** | SMTP nyata belum terverifikasi (`MAIL_MAILER=array`) |
| Matriks RBAC (Admin, Kasir, Pelanggan, Guest) | `Phase2AuthAndRbacTest::test_rbac_access_matrix_across_all_roles`, `test_rbac_mutating_routes_for_kasir_and_pelanggan` | **LOLOS** | Seluruh route sensitif terproteksi middleware & permission |
| Isolasi Horizontal Pelanggan (`customer.bookings.*`, `payments.receipt`) | `Phase2AuthAndRbacTest::test_horizontal_access_isolation_for_pelanggan` | **LOLOS** | Akses lintas pelanggan ditolak `403` |
| Master Data CRUD (`units`, `packages`, `customers`, `admin.users`, `admin.roles`) | `Phase3MasterCrudTest` (6 tes, 76 assertions) | **LOLOS** | FK terpakai ditolak ramah (bukan 500) |
| Pembuatan Transaksi Walk-in & Booking Online | `Phase4TransactionCreationTest` (6 tes, 31 assertions) | **LOLOS (dengan temuan F4-01, F4-02)** | Paket nonaktif & jam 03:00 WIB masih lolos |
| Bentrok Jadwal & Race Condition (`RentalScheduleService`) | `Phase5ScheduleCollisionTest` (5 tes, 22 assertions), `race-condition-check.php` | **TEMUAN KRITIS (H1, H2, H3)** | Batas berimpit & beririsan 1 menit akurat, namun H1–H3 terbukti |
| Siklus Status & Sinkronisasi Unit (`start`, `extend`, `finish`, `cancel`) | `Phase6LifecycleAndSyncTest` (6 tes, 60 assertions) | **TEMUAN TINGGI (F6-01)** | Transisi tidak valid & klik ganda aman; status unit tertinggal `in_use` saat ada booking berikutnya |
| Otomatisasi Waktu & Overdue (`schedule:list`, `Carbon::setTestNow`) | `Phase7TimeAutomationTest` (1 tes, 7 assertions), `php artisan schedule:list` | **TEMUAN SEDANG (F7-01)** | Tidak ada scheduler; status tidak berubah otomatis |
| Denda, Pembayaran, & Struk PDF 80mm (`PaymentController`) | `Phase8PenaltyPaymentReceiptTest` (6 tes, 65 assertions) | **TEMUAN KRITIS (F8-01, F8-02)** | Bayar lunas di awal memblokir tagihan tambahan setelah `extend`/denda |
| Dashboard, Laporan PDF/CSV, Keamanan (SQLi/XSS), Snapshot | `Phase9UiReportSecurityTest` (3 tes) | **TEMUAN SEDANG (F9-01)** | Angka cocok DB, aman SQLi/XSS; tarif denda tidak di-snapshot |
| Dev/Internal (`/_boost/browser-logs`, `/storage/{path}`) | `Phase2AuthAndRbacTest::test_rbac_mutating_routes_for_kasir_and_pelanggan` (`PUT /storage/...` → 403) | **Sebagian** | `_boost/browser-logs` adalah route dev Laravel Boost (tidak diuji di produksi) |

---

## 3. Tabel Temuan

| ID | Fase | Skenario | Yang Diharapkan | Yang Terjadi | Bukti | Severity | Saran Perbaikan |
|---|---|---|---|---|---|---|---|
| **F5-H1** | F5 | `start()` pada booking 14:00–16:00 yang dimulai telat pukul 14:40 saat ada booking berikutnya 16:00–18:00 | Sistem menolak atau memangkas durasi agar tidak menabrak booking 16:00 | `start()` menimpa `start_time=now()` & `planned_end=16:40` tanpa cek `RentalScheduleService` | `RentalOperationController.php:35-48`, `Phase5ScheduleCollisionTest::test_hypothesis_h1_*` | **Kritis** | Jalankan `RentalScheduleService::hasCollision(..., $rental->id)` di dalam `DB::transaction` pada `start()` sebelum mengubah status |
| **F5-H2** | F5 | Sesi `in_progress` (14:00–16:00) sudah lewat waktu (pukul 16:30 belum `finish()`) lalu dibuat transaksi baru di unit sama | Unit masih `in_use`, sehingga walk-in / booking baru di jam 16:30 harus ditolak | `RentalScheduleService` hanya mengecek `planned_end_time > S2` (`16:00 > 16:30` = false), sehingga 2 sesi `in_progress` aktif bersamaan | `RentalScheduleService.php:57-64`, `Phase5ScheduleCollisionTest::test_hypothesis_h2_*` | **Kritis** | Untuk transaksi `in_progress`, anggap batas akhirnya `max(planned_end_time, now())` atau blokir walk-in jika ada sesi `in_progress` yang belum selesai |
| **F8-01** | F8 | Transaksi dibayar lunas di awal (`paid`), lalu diperpanjang (`extend`) atau kena denda (`finish`) | `payment_status` berubah menjadi `partially_paid` dan sisa tagihan bisa dibayar di kasir | `payment_status` tetap `paid`; `PaymentController@create` redirect dan `StorePaymentRequest` menolak pembayaran tambahan | `RentalOperationController.php:91-97,164-169`, `StorePaymentRequest.php:75`, `Phase8PenaltyPaymentReceiptTest::test_key_scenario_*` | **Kritis** | Buat helper `syncPaymentStatus()` yang dipanggil setiap `total_amount` berubah di `extend()` dan `finish()` |
| **F5-H3** | F5 | Memulai (`start()`) booking 15:00 lebih awal pukul 14:30 saat sesi 13:00–15:00 masih `in_progress` | `start()` ditolak karena unit masih dipakai sesi lain | `start()` berhasil; 2 transaksi berstatus `in_progress` bersamaan pada satu unit | `RentalOperationController.php:25-48`, `Phase5ScheduleCollisionTest::test_hypothesis_h3_*` | **Tinggi** | Tolak `start()` jika terdapat transaksi lain berstatus `in_progress` pada `unit_id` yang sama |
| **F6-01** | F6 | Unit punya sesi `in_progress` (14:00–17:00) dan booking nanti malam (20:00), lalu sesi 14:00 di-`finish()` | Status unit kembali ke `booked` (atau `available` hingga jam main) | Karena `$hasOtherActive` bernilai `true`, status unit tidak diubah dan tertinggal sebagai `in_use` | `RentalOperationController.php:100-110`, `Phase6LifecycleAndSyncTest::test_unit_sync_*` | **Tinggi** | Setelah `finish()` / `cancel()`, hitung status unit: jika masih ada `in_progress` -> `in_use`; jika hanya ada `booked` -> `booked` (atau `available`); jika tidak ada -> `available` |
| **F7-01** | F7 | Waktu melewati `planned_end_time` untuk sesi berjalan maupun booking no-show | Ada mekanisme reminder/auto-expire booking no-show & estimasi denda berjalan di dashboard | `php artisan schedule:list` kosong; tidak ada status yang berubah otomatis; dashboard kasir hanya tampilkan `"Melewati Waktu!"` tanpa nominal estimasi denda | `routes/console.php`, `dashboard/cashier.blade.php:146-148`, `Phase7TimeAutomationTest` | **Sedang** | Tambahkan scheduler/command untuk auto-cancel booking no-show (misal lewat 30–60 menit) dan tampilkan estimasi denda berjalan di dashboard kasir |
| **F8-02** | F8 | Selesai telat `10m00s` vs `10m01s` / `11m` | Keadilan perhitungan denda & konsistensi satuan menit/detik | `10m00s` = Rp 0, `10m01s` = `overdue_minutes: 10` (terpotong) namun kena denda penuh 1 jam (efek tebing); `overdue_minutes` dihitung dari `planned_end`, bukan setelah toleransi | `RentalOperationController.php:82-86`, `Phase8PenaltyPaymentReceiptTest::test_penalty_table_*` | **Sedang** | Dokumentasikan kebijakan secara eksplisit kepada pengguna atau terapkan denda proporsional per 15/30 menit |
| **F9-01** | F9 | Admin mengubah `price` atau `hourly_overdue_penalty` paket saat ada transaksi `in_progress` | Transaksi yang sedang berjalan tetap memakai tarif saat transaksi dibuat (snapshot) | `finish()` membaca `$rental->package->hourly_overdue_penalty` secara live; `extend()` membaca `$package->price` secara live | `RentalOperationController.php:85,157`, `Phase9UiReportSecurityTest::test_penalty_rate_*` | **Sedang** | Simpan kolom snapshot `hourly_overdue_penalty` dan `package_duration_hours` (atau `hourly_rate`) pada tabel `rentals` saat dibuat |
| **F4-01** | F4 | Membuat transaksi walk-in atau booking online memakai paket `is_active = false` | Paket nonaktif ditolak oleh validasi | Transaksi berhasil dibuat | `StoreWalkInRentalRequest.php:73`, `StoreCustomerBookingRequest.php:65`, `Phase4TransactionCreationTest::test_inactive_package_*` | **Sedang** | Tambahkan pengecekan `if (! $package->is_active)` di kedua FormRequest |
| **F5-04** | F5 | Dua request paralel ke unit+jam sama (`race-condition-check.php`) | Hanya 1 berhasil, 1 lagi mendapat respon validasi 422/redirect ramah | Hanya 1 rental tercipta (aman dari double-booking), namun proses ke-2 mendapat `HTTP 500`; `generateCode()` juga memakai `date()` PHP (bukan `now()`) | `RentalController.php:104-106`, `Rental.php:312`, output `race-condition-check.php` | **Sedang** | Ganti `abort(422)` dengan `ValidationException::withMessages(...)` agar UI web menampilkan pesan error rapi, dan gunakan `now()->format(...)` + lock/UUID suffix pada `generateCode()` |
| **F4-02** | F4 | Pelanggan melakukan booking online pukul 03:00 WIB (dini hari / lintas tengah malam) | Dibatasi ke jam operasional outlet (misal 08:00–23:00) | Booking pukul 03:00 WIB diterima | `StoreCustomerBookingRequest.php:85-91`, `Phase4TransactionCreationTest::test_customer_booking_*` | **Rendah** | Tambahkan konfigurasi jam operasional outlet dan validasi rentang jam pada `StoreCustomerBookingRequest` |
| **F8-03** | F8 | Pembatalan transaksi yang sudah `paid` & input pembayaran non-tunai tanpa nomor referensi | Pencatatan status refund/void & validasi nomor referensi non-tunai | Transaksi `paid` yang dibatalkan tetap berstatus `paid` tanpa catatan refund; `reference_number` nullable tanpa cek duplikat | `RentalOperationController.php:187`, `StorePaymentRequest.php:33`, `Phase8PenaltyPaymentReceiptTest` | **Rendah** | Tambah status `refunded` / mekanisme void payment saat pembatalan transaksi lunas, dan wajibkan `reference_number` untuk metode `transfer`/`qris` |
| **F1-01** | F1 | Konsistensi data seeder awal (`UnitSeeder` vs `RentalSeeder`) | Unit berstatus `in_use` memiliki transaksi `in_progress` | `UnitSeeder` menandai `PS5-03` sebagai `in_use`, namun `RentalSeeder` membuat sesi `in_progress` di `PS5-01` dan `PS4-01` | `UnitSeeder.php:43`, `RentalSeeder.php:108-109` | **Rendah** | Set semua unit awal di `UnitSeeder` sebagai `available` (kecuali `maintenance`), biarkan `RentalSeeder` yang mengubah status menjadi `in_use`/`booked` |
| **F9-02** | F9 | Pelacakan riwayat perubahan status transaksi & unit | Terdapat audit trail (siapa mengubah status apa & kapan) | Tidak ada tabel atau mekanisme audit log perubahan status | `database/migrations/*` | **Rendah** | Pertimbangkan penambahan tabel `rental_status_logs` jika dibutuhkan untuk akuntabilitas kasir |

---

## 4. Status Hipotesis

| Hipotesis | Status | Bukti Pengujian |
|---|---|---|
| **H1**: `start()` menimpa `start_time=now()` tanpa cek bentrok ulang sehingga menabrak booking berikutnya | **TERBUKTI** | `Phase5ScheduleCollisionTest::test_hypothesis_h1_start_overwrites_time_without_rechecking_collision` |
| **H2**: Sesi `in_progress` yang melewati `planned_end` dianggap tidak memakai unit sehingga booking baru lolos | **TERBUKTI** | `Phase5ScheduleCollisionTest::test_hypothesis_h2_overdue_in_progress_session_allows_new_booking_on_same_unit` |
| **H3**: `start()` lebih awal dari jadwal berhasil saat unit masih dipakai sesi sebelumnya | **TERBUKTI** | `Phase5ScheduleCollisionTest::test_hypothesis_h3_early_start_while_previous_session_still_in_progress` |
| **Fase 7**: Tidak ada otomatisasi waktu (`schedule:list` kosong; overdue & no-show tidak berubah otomatis) | **TERBUKTI** | `php artisan schedule:list` ("No scheduled tasks"), `Phase7TimeAutomationTest` |
| **Fase 8**: Bayar lunas di awal lalu `extend`/denda memblokir pembayaran tambahan | **TERBUKTI** | `Phase8PenaltyPaymentReceiptTest::test_key_scenario_paid_upfront_then_extended_or_fined_blocks_extra_payment` |

---

## 5. Hal yang Sudah Benar & Terverifikasi

1. **Autentikasi & RBAC**: Registrasi otomatis membuat user + role `pelanggan` + profil `Customer`; akun nonaktif (`is_active=false`) ditolak login; matriks akses 4 peran (`admin`, `kasir`, `pelanggan`, `guest`) terproteksi ketat; isolasi horizontal pelanggan (`show`, `cancel`, `receipt`) menolak akses lintas user dengan `403`.
2. **Keamanan Dasar**: Proteksi CSRF aktif; Blade melakukan escaping XSS (`{{ }}`); query pencarian Eloquent aman dari SQL Injection; penghapusan master data yang masih direferensikan `rentals` (`restrictOnDelete`) ditolak dengan flash error ramah (bukan HTTP 500).
3. **Inti Penjadwalan & Transaksi**: `RentalScheduleService` akurat pada batas berimpit tepat (10:00–12:00 & 12:00–14:00 diperbolehkan) dan irisan 1 menit; `Unit::lockForUpdate()` mencegah double-booking paralel; snapshot `package_price` menjaga transaksi lama saat harga paket berubah; diskon > total di-clamp ke `0`; klik ganda `start`/`finish`/`cancel` idempoten; angka dashboard & laporan PDF/CSV cocok dengan database.
4. **Kesesuaian Persyaratan UAS**: Tersedia >3 fitur CRUD penuh (Unit, Paket, Pelanggan, User, Role, Rental), 3 role aktif dengan RBAC berfungsi, serta akun demo lengkap per role di `RoleSeeder`.

---

## 6. Rekomendasi Prioritas Perbaikan & Trade-off Kebijakan

1. **Prioritas 1 (Kritis — Wajib Sebelum Produksi)**:
   - Perbaiki `RentalOperationController@start` agar mengecek `in_progress` aktif pada unit (H3) dan memvalidasi ulang `RentalScheduleService` dengan `$excludeRentalId` (H1).
   - Perbaiki `RentalScheduleService` agar sesi `in_progress` yang overdue memblokir slot hingga selesai (H2).
   - Tambahkan sinkronisasi `payment_status` setelah `extend()` dan `finish()` agar sisa tagihan tambahan dapat dibayar (F8-01).
2. **Prioritas 2 (Tinggi — Operasional Harian)**:
   - Perbaiki sinkronisasi status unit pada `finish()` dan `cancel()` agar unit dengan booking mendatang kembali ke `booked` (atau `available` hingga mendekati jam booking), bukan tertinggal `in_use` (F6-01).
   - Ganti `abort(422)` pada `RentalController@store` / `CustomerBookingController@store` menjadi `ValidationException` (F5-04).
3. **Prioritas 3 (Sedang — Kualitas Data & Kebijakan Bisnis)**:
   - Simpan snapshot `hourly_overdue_penalty` pada `rentals` (F9-01) dan validasi `is_active` pada paket (F4-01).
   - **Trade-off Kebijakan**:
     - *Denda (F8-02)*: Sistem saat ini memakai **tebing penuh per jam** setelah toleransi 10 menit (efektif mencegah pelanggan sengaja molor, tetapi rawan komplain pada menit ke-11). Alternatif: pembulatan per 15 atau 30 menit.
     - *Auto-finish vs Manual (F7-01)*: Auto-finish berisiko menutup sesi padahal konsol masih dimainkan fisik di outlet; **rekomendasi terbaik** adalah *manual finish* oleh kasir ditambah **notifikasi/estimasi denda real-time di dashboard** dan **auto-cancel khusus booking no-show** setelah melewati batas waktu tunggu (misal 30 menit).
     - *Buffer antar sesi*: Menambahkan buffer 5–10 menit antar sesi mengurangi risiko H1/keterlambatan berantai, namun sedikit mengurangi utilisasi jam sewa.
