# Laporan Perbaikan QA — Aplikasi PlayRent

- **Tanggal Selesai**: 9 Desember 2026
- **Lingkungan Uji**: PHP `8.4.28`, Laravel `^13.17`, SQLite `:memory:` & MySQL `playrent_test`, Zona Waktu `Asia/Jakarta`
- **Referensi**: [LAPORAN-QA.md](file:///C:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/test/LAPORAN-QA.md) & [00-inventaris.md](file:///C:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/test/00-inventaris.md)

---

## 1. Tabel Ringkasan Per Temuan

| ID | Status | File Diubah / Ditambah | Tes Regresi | Bukti Sebelum & Sesudah |
|---|---|---|---|---|
| **Temuan 1 (F8-01)** | **DIPERBAIKI** | `app/Models/Rental.php`, `app/Http/Requests/Rental/StorePaymentRequest.php`, `app/Http/Controllers/Rental/PaymentController.php`, `app/Http/Controllers/Rental/RentalOperationController.php`, `app/Http/Controllers/Rental/RentalController.php` | `Fix1PaymentStatusSyncTest` (2 tes, 21 assertions), `docs/test/race-payment-check.php` | **Sebelum**: `Fix1PaymentStatusSyncTest` gagal 2/2 (`Expected 'partially_paid', Actual 'paid'`). **Sesudah**: 2/2 lulus; uji paralel MySQL mencatat tepat `1` pembayaran (`15000.00`, kedua worker `HTTP=302`). |
| **Temuan 2 (F5-H1, H2, H3)** | **DIPERBAIKI** | `database/migrations/2026_12_09_193200_add_started_at_to_rentals_table.php`, `app/Models/Rental.php`, `app/Services/RentalScheduleService.php`, `app/Http/Controllers/Rental/RentalController.php`, `app/Http/Controllers/Rental/RentalOperationController.php` | `Fix2ScheduleCollisionTest` (4 tes, 13 assertions), `docs/test/race-start-check.php` | **Sebelum**: `Fix2ScheduleCollisionTest` gagal 3/4 (`start_time` tertimpa `14:40`, walk-in `16:30` lolos, early `start()` lolos). **Sesudah**: 4/4 lulus; 2 `start()` paralel di MySQL menghasilkan tepat `1` `in_progress`. |
| **Temuan 3 (F6-01)** | **DIPERBAIKI** | `app/Services/UnitStatusService.php`, `RentalController.php`, `RentalOperationController.php`, `CustomerBookingController.php`, `UnitStatusController.php` | `Fix3UnitStatusSyncTest` (2 tes, 8 assertions) | **Sebelum**: `Fix3UnitStatusSyncTest` gagal (`Expected 'available', Actual 'in_use'`). **Sesudah**: 2/2 lulus (booking > 30m -> `available`, <= 30m -> `booked`, `maintenance` tidak pernah ditimpa). |
| **Temuan 4 (F4-01)** | **DIPERBAIKI** | `app/Http/Requests/Rental/StoreWalkInRentalRequest.php`, `app/Http/Requests/Customer/StoreCustomerBookingRequest.php` | `Fix4InactivePackageTest` (1 tes, 4 assertions) | **Sebelum**: gagal (`Session is missing expected key [errors]`). **Sesudah**: 1/1 lulus (paket `is_active=false` ditolak dengan error validasi `package_id`). |
| **Temuan 5 (F5-04)** | **DIPERBAIKI** | `RentalController.php`, `CustomerBookingController.php`, `Rental.php`, `Payment.php`, `Customer.php` (`now()` + loop unik) | `docs/test/race-condition-check.php` | **Sebelum**: `Worker 1: HTTP=500 \| Worker 2: HTTP=302 \| Created: 1`. **Sesudah**: `Worker 1: HTTP=302 \| Worker 2: HTTP=302 \| Created: 1` (pesan validasi ramah, tanpa 500). |
| **Temuan 6 (F9-01)** | **DIPERBAIKI** | `database/migrations/2026_12_09_193500_add_tariff_snapshots_to_rentals_table.php`, `Rental.php`, `RentalController.php`, `CustomerBookingController.php`, `RentalOperationController.php` | `Fix6TariffSnapshotTest` (1 tes, 5 assertions) | **Sebelum**: gagal (`Failed asserting that 60000.0 matches expected 15000.0`). **Sesudah**: 1/1 lulus (`extend()` & `finish()` memakai tarif snapshot). |
| **Temuan 7 (F8-02)** | **DIPERBAIKI** | `RentalOperationController.php` (`diffInSeconds` + `ceil(/60)`), `customer/bookings/create.blade.php`, `dashboard/cashier.blade.php`, `receipts/pdf_receipt.blade.php` | `Fix7PenaltyPrecisionAndUiTest` (2 tes, 22 assertions) | **Sebelum**: gagal 2/2 (`Case 10m1s overdue_minutes: 10 != 11`, teks aturan denda belum ada di UI). **Sesudah**: 2/2 lulus (seluruh batas 9:59–120m & info UI/struk cocok). |
| **Temuan 8 (F7-01, F1-01)** | **SEBAGIAN** | `routes/console.php` (`rentals:cancel-no-shows` `everyMinute()`), `Rental.php` (`estimated_penalty`), `dashboard/cashier.blade.php`, `database/seeders/UnitSeeder.php` | `Fix8NoShowAndSeederTest` (2 tes, 8 assertions), `php artisan schedule:list` | **Sesudah**: `rentals:cancel-no-shows` terdaftar `* * * * *`, 2/2 tes lulus, `UnitSeeder` konsisten (`PS5-03` = `available`). `F8-03`, `F4-02`, `F9-02` dicatat di bagian Keputusan Terbuka. |

*Catatan perilaku kelebihan bayar (Temuan 1)*: Pembayaran tunai menerima `cash_tendered >= amount` dan menghitung `cash_change = cash_tendered - amount` (kembalian); pembayaran non-tunai (`transfer`/`qris`) dan nominal `amount` ditolak bila `amount > remaining_balance` (baik di `StorePaymentRequest` maupun di dalam `DB::transaction` + `lockForUpdate`).

---

## 2. Daftar Tes Lama yang Diubah Beserta Alasannya (Aturan 4)

1. **`Tests\Feature\Rental\WalkInRentalTest::test_cashier_can_create_scheduled_walkin_rental`** (`tests/Feature/Rental/WalkInRentalTest.php:134`)
   - **Alasan**: Tes lama mengasersi `$unit->status === 'booked'` untuk jadwal booking lusa. Sesuai aturan baru **Temuan 3** (`UnitStatusService::sync()`), booking > 30 menit ke depan mempertahankan status unit `available`.
   - **Perubahan**: Assertion diubah dari `Unit::STATUS_BOOKED` menjadi `Unit::STATUS_AVAILABLE`.
2. **`Tests\Feature\Customer\CustomerPortalTest::test_customer_can_store_self_booking_successfully`** (`tests/Feature/Customer/CustomerPortalTest.php:212`)
   - **Alasan**: Sama seperti di atas, booking mandiri untuk > 30 menit ke depan kini mempertahankan status unit `available` hingga mendekati jam main.
   - **Perubahan**: Assertion diubah dari `Unit::STATUS_BOOKED` menjadi `Unit::STATUS_AVAILABLE`.
3. **`Tests\Feature\Master\UnitManagementTest::test_cashier_cannot_change_status_of_in_use_unit`** & **`test_admin_cannot_delete_in_use_unit`** (`tests/Feature/Master/UnitManagementTest.php:81,179`)
   - **Alasan**: Setelah perbaikan **F1-01** (`UnitSeeder` tidak lagi menandai `PS5-03` sebagai `in_use` tanpa transaksi), kedua tes gagal menemukan unit `in_use` saat hanya menjalankan `UnitSeeder`.
   - **Perubahan**: Kedua tes kini menandai unit `PS5-03` sebagai `in_use` secara eksplisit di dalam method tes.
4. **Penyesuaian Tes Audit Fase 4–9 (`Phase4`, `Phase5`, `Phase6`, `Phase7`, `Phase8`, `Phase9`)**:
   - Tes audit yang sebelumnya mengasersi perilaku bug (sebelum perbaikan) diperbarui agar mengasersi perilaku benar pasca-perbaikan: `Phase4TransactionCreationTest` (2 lokasi `STATUS_AVAILABLE` + paket nonaktif ditolak), `Phase5ScheduleCollisionTest` (H1–H3 diperbaiki), `Phase6LifecycleAndSyncTest` (`start_time` K1 + sync unit), `Phase7TimeAutomationTest` (K2 overdue memblokir), `Phase8PenaltyPaymentReceiptTest` (F8-01 `partially_paid` + F8-02 `10m01s -> 11 menit`), `Phase9UiReportSecurityTest` (F9-01 snapshot tarif denda `20000.0`).

---

## 3. Hasil Suite Penuh & Uji Konkurensi Paralel

| Lingkungan / Eksekusi | Perintah | Hasil |
|---|---|---|
| **SQLite (`:memory:`)** | `php artisan test` | **225/225 LULUS** (`1112` assertions, `24.43s`) |
| **MySQL (`playrent_test`)** | `./vendor/bin/phpunit -c docs/test/phpunit.mysql.all.xml` | **225/225 LULUS** (`1112` assertions, `33.64s`) |
| **Migrasi Bersih MySQL (`playrent_test`)** | `php artisan migrate:fresh --seed --force` | **LULUS** (11 migration + 6 seeder) |
| **Konkurensi `store` (`race-condition-check.php`)** | `php docs/test/race-condition-check.php` | `HTTP=302 \| HTTP=302 \| Created: 1` |
| **Konkurensi `pay` (`race-payment-check.php`)** | `php docs/test/race-payment-check.php` | `HTTP=302 \| HTTP=302 \| Payments: 1 (15000.00)` |
| **Konkurensi `start` dua booking (`race-start-check.php`)** | `php docs/test/race-start-check.php` | `HTTP=302 \| HTTP=302 \| In-progress: 1` |
| **Konkurensi `start/extend/finish/cancel` (`race-operations-check.php`)** | `php docs/test/race-operations-check.php` | `start=in_progress`, `extend=+1h`, `finish=completed (penalty=40000.00)`, `cancel=cancelled` |

---

## 4. Matriks Cakupan Per Route (84 Route dari `00-inventaris.md`)

| # | Route | Tes Terhubung | Hasil |
|---|---|---|---|
| 1 | `GET /` | `FoundationTest`, `Phase2AuthAndRbacTest` | **LOLOS** |
| 2 | `GET /katalog/unit` | `CustomerPortalTest`, `Phase2AuthAndRbacTest` | **LOLOS** |
| 3 | `GET /katalog/paket` | `CustomerPortalTest`, `Phase2AuthAndRbacTest` | **LOLOS** |
| 4 | `GET /up` | Cek HTTP Fase 1 | **LOLOS** |
| 5 | `POST /_boost/browser-logs` | — (route dev tool Laravel Boost) | **N/A (Dev Tool)** |
| 6 | `GET /storage/{path}` | `UnitManagementTest` | **LOLOS** |
| 7 | `PUT /storage/{path}` | `Phase2AuthAndRbacTest::test_rbac_mutating_routes_*` (403) | **LOLOS** |
| 8–22 | Auth (`/register`, `/login`, `/logout`, `/forgot-password`, `/reset-password`, `/verify-email`, `/confirm-password`, `/password`) | `Tests\Feature\Auth\*`, `Phase2AuthAndRbacTest` | **LOLOS** (SMTP array) |
| 23 | `GET /dashboard` | `DashboardAndReportTest`, `Phase2`, `Fix7`, `Fix8` | **LOLOS** |
| 24–26 | Profile (`/profile` GET, PATCH, DELETE) | `ProfileTest`, `ProfileValidationTest`, `Phase2` | **LOLOS** |
| 27–34 | Units (`/units*`, `/units/{unit}/status`) | `UnitManagementTest`, `Phase2`, `Phase3`, `Fix3` | **LOLOS** |
| 35–41 | Packages (`/packages*`) | `RentalPackageManagementTest`, `Phase2`, `Phase3` | **LOLOS** |
| 42–48 | Customers (`/customers*`) | `CustomerManagementTest`, `Phase2`, `Phase3`, `Phase9` | **LOLOS** |
| 49–55 | Rentals CRUD (`/rentals*`) | `WalkInRentalTest`, `Phase2`, `Phase4`, `Fix2`, `Fix4`, `Fix5` | **LOLOS** |
| 56–59 | Rental Ops (`/rentals/{rental}/{start,finish,extend,cancel}`) | `RentalOperationTest`, `Phase5`, `Phase6`, `Fix1`, `Fix2`, `Fix6`, `Fix7`, `race-operations-check` | **LOLOS** |
| 60–62 | Payments & Receipt (`/rentals/{rental}/pay`, `/payments/{payment}/receipt`) | `PaymentAndReceiptTest`, `Phase2`, `Phase8`, `Fix1`, `Fix7`, `race-payment-check` | **LOLOS** |
| 63–67 | Customer Portal (`/pelanggan/*`) | `CustomerPortalTest`, `Phase2`, `Phase4`, `Fix3`, `Fix4` | **LOLOS** |
| 68–74 | Admin Users (`/admin/users*`) | `UserManagementTest`, `Phase2`, `Phase3` | **LOLOS** |
| 75–81 | Admin Roles (`/admin/roles*`) | `RoleManagementTest`, `Phase2`, `Phase3` | **LOLOS** |
| 82–84 | Admin Reports (`/admin/reports*`) | `DashboardAndReportTest`, `Phase2`, `Phase9` | **LOLOS** |

---

## 5. Keputusan Kebijakan (K1–K4) & Keputusan Terbuka

### Kebijakan Diterapkan
- **K1**: `start()` tidak menggeser `start_time` maupun `planned_end_time` jadwal; waktu mulai aktual dicatat di `rentals.started_at`.
- **K2**: Akhir efektif sesi `in_progress` pada `RentalScheduleService` = `max(planned_end_time, now())`, sehingga sesi overdue tetap memblokir unit hingga di-`finish()`.
- **K3**: Toleransi 10 menit dan pembulatan denda ke atas per jam dipertahankan; perhitungan menit memakai `ceil(diffInSeconds / 60)` agar `10m01s` tidak terpotong menjadi `10` menit.
- **K4**: Tidak ada *auto-finish*; penyelesaian sesi tetap manual oleh kasir, dilengkapi command `rentals:cancel-no-shows` (tiap menit) untuk membatalkan booking no-show > 30 menit dan estimasi denda berjalan di dashboard kasir.

### Keputusan Terbuka (Menunggu Persetujuan Anda)
1. **Pembatalan (`cancel`) sesi `in_progress` oleh kasir**: Saat ini `RentalOperationController@cancel` masih mengizinkan kasir membatalkan transaksi `in_progress` dengan alasan pembatalan. Rekomendasi QA: sesi yang sudah berjalan dihentikan melalui `finish()` (dengan tagihan/denda sesuai kebijakan), sedangkan `cancel()` dibatasi hanya untuk status `booked`.
2. **Temuan 8 lanjutan (`F8-03`, `F4-02`, `F9-02`)**:
   - `F8-03`: Kewajiban `reference_number` untuk metode `transfer`/`qris` serta pencatatan refund/void (mis. baris pembayaran negatif atau status `refunded`) saat transaksi yang sudah `paid` dibatalkan.
   - `F4-02`: Konfigurasi jam operasional outlet (mis. 08:00–23:00 WIB) pada `StoreCustomerBookingRequest`.
   - `F9-02`: Penambahan tabel `rental_status_logs` untuk audit trail perubahan status.

---

## 6. Temuan Baru Selama Perbaikan

- **Ketergantungan tes lama pada `UnitSeeder`**: `UnitManagementTest` sebelumnya mengasumsikan `PS5-03` di `UnitSeeder` berstatus `in_use` tanpa transaksi aktif (terungkap saat memperbaiki **F1-01** dan menjalankan suite penuh). Sudah diperbaiki dengan mengeset status `in_use` secara eksplisit di tes terkait.

---

## 7. Yang Masih Belum Terverifikasi (Beserta Alasan)

1. **Render visual struk PDF 80mm ke gambar (Penutup Celah d)**: Output biner PDF (`%PDF-`) dan HTML template dengan item, jam tambahan, denda, diskon, kembalian, dan status sebagian/lunas telah terverifikasi, namun konversi PDF-to-image untuk inspeksi visual terpotong/tidaknya layout **BELUM TERVERIFIKASI** karena utilitas konversi (`pdftoppm`, `magick`, `gswin64c`) tidak terpasang pada host Windows ini.
2. **Pengiriman email SMTP nyata**: Fitur lupa sandi dan verifikasi email diuji dengan `MAIL_MAILER=array`.
3. **Uji klik E2E di browser interaktif**: Seluruh alur diuji melalui HTTP Feature tests & DOM assertions, bukan browser headless nyata.
