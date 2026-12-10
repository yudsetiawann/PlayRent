# Laporan Perbaikan Tahap 2 — Aplikasi PlayRent

- **Tanggal**: 10 Desember 2026
- **Lingkungan Uji**: PHP `8.4.28`, Laravel `^13.17`, SQLite `:memory:` & MySQL `8.0.30` (`playrent_test`), Zona Waktu `Asia/Jakarta`
- **Referensi**: [LAPORAN-QA.md](file:///C:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/test/LAPORAN-QA.md), [LAPORAN-PERBAIKAN.md](file:///C:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/test/LAPORAN-PERBAIKAN.md), [00-inventaris.md](file:///C:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/test/00-inventaris.md)

---

## 1. Tabel Ringkasan Per Tugas (A1–A4, B1–B4, C1–C3, D)

| Tugas | Status | File Diubah / Ditambah | Tes Ditambah | Bukti Sebelum & Sesudah |
|---|---|---|---|---|
| **A1** (Start lebih awal) | **DIPERBAIKI / TERVERIFIKASI** | `app/Http/Controllers/Rental/RentalOperationController.php` (`effectiveStart = min(now(), start_time)`) | `tests/Feature/Audit/TaskA1EarlyStartTest.php` | `TaskA1EarlyStartTest` pada MySQL `playrent_test`: **1/1 lulus (6 assertions)** — menolak start 14:30 saat ada booking 13:00–15:00, meloloskan start 15:00 tepat & start awal saat unit kosong. |
| **A2** (Sync unit berbasis waktu) | **DIPERBAIKI** | `routes/console.php` (`units:sync-status` `* * * * *` `withoutOverlapping`) | `tests/Feature/Audit/TaskA2UnitSyncSchedulerTest.php` | **Sebelum**: `The command "units:sync-status" does not exist.` **Sesudah**: **1/1 lulus (11 assertions)** — 19:29 `available`, 19:30 `booked`, selesai `available`, `maintenance` terjaga; `schedule:list` menampilkan 2 command. |
| **A3** (Konkurensi paralel & PHPUnit F5) | **DIPERBAIKI** | `docs/test/race-operations-check.php`, `docs/test/README-concurrency.md` | `tests/Feature/Audit/TaskA3ValidationAndCodeGenTest.php` | `TaskA3ValidationAndCodeGenTest`: **2/2 lulus (606 assertions)**; `race-operations-check.php` pada MySQL: **6/6 operasi paralel `[PASS]` (exit code 0)**. |
| **A4** (Audit perubahan tes) | **SELESAI** | `docs/test/AUDIT-PERUBAHAN-TES.md` | — | `git diff tests/` diaudit per assertion: **19 entri pada 9 file**, **0 bertanda MERAH**. |
| **B1** (`K5` cancel & `K6` finish UI) | **DIPERBAIKI** | `CancelRentalRequest.php`, `RentalOperationController.php`, `resources/views/rentals/show.blade.php` | `tests/Feature/Audit/TaskB1CancelAndFinishUiTest.php` | **Sebelum**: gagal (`Batalkan Sesi` masih tampil & `Tagihan tetap sesuai paket` belum ada). **Sesudah**: **1/1 lulus (17 assertions)** — kasir ditolak `403` pada `in_progress`, admin wajib alasan >= 10 karakter. |
| **B2** (`F8-03` non-tunai & `K7` refund) | **DIPERBAIKI** | Migration `2026_12_10_081800_*`, `StorePaymentRequest.php`, `StoreRefundRequest.php`, `Payment.php`, `Rental.php`, `PaymentController.php`, `DashboardController.php`, `ReportController.php`, `routes/web.php`, `dashboard/cashier.blade.php`, `rentals/show.blade.php`, `receipts/pdf_receipt.blade.php` | `tests/Feature/Audit/TaskB2NonCashAndRefundTest.php` | **Sebelum**: gagal 2/2 (transfer tanpa ref lolos, route refund belum ada). **Sesudah**: **2/2 lulus (23 assertions)** + `refund x2` paralel di MySQL lulus (`1 refund`, status `refunded`). |
| **B3** (`F4-02` jam operasional) | **DIPERBAIKI** | `config/playrent.php`, `StoreCustomerBookingRequest.php`, `RentalController.php` | `tests/Feature/Audit/TaskB3OperatingHoursTest.php` | **Sebelum**: gagal 2/2 (booking 07:59 lolos, walk-in tanpa warning). **Sesudah**: **2/2 lulus (12 assertions)** pada batas `07:59`, `08:00`, `21:00+2h`, `22:00+2h`, `23:00`, `03:00`, & warning walk-in. |
| **B4** (`F9-02` audit log status) | **DIPERBAIKI** | Migration `2026_12_10_082000_*`, `app/Models/RentalStatusLog.php`, `Rental.php`, `RentalController.php`, `RentalOperationController.php`, `CustomerBookingController.php`, `PaymentController.php`, `routes/console.php`, `rentals/show.blade.php` | `tests/Feature/Audit/TaskB4StatusLogTest.php` | **Sebelum**: gagal 2/2 (`Table rental_status_logs doesn't exist`). **Sesudah**: **2/2 lulus (18 assertions)** — transisi gagal tidak menulis log, command no-show menulis `user_id = null`. |
| **C1** (Cakupan per route) | **SELESAI** | `docs/test/route-coverage.md`, `docs/test/generate-route-coverage.php` | — | **85/85 route** tercatat per baris: **84 tercakup**, **1 dikecualikan** (`POST /_boost/browser-logs`, nonaktif di `production`), **0 TIDAK TERCAKUP**. |
| **C2** (Render struk 80mm) | **SELESAI** | `docs/test/render-receipts.php`, `docs/test/receipts/*.pdf`, `docs/test/receipts/*.png` | — | **6 struk PDF -> PNG** via PyMuPDF (`01-biasa`, `02-denda`, `03-diskon`, `04-kembalian`, `05-belum-lunas`, `06-refund`). Inspeksi visual: lebar 80mm tidak terpotong, teks panjang & badge `SEBAGIAN` membungkus rapi, nominal sejajar. |
| **C3** (Uji E2E browser) | **SEBAGIAN (5/6 penuh, 1 temuan UI)** | `docs/test/e2e/step6-403-forbidden.png` | Uji browser `http://127.0.0.1:8088` (`playrent_test`) | Langkah 1, 3, 4, 5, 6 **BERHASIL**; Langkah 2 gagal hanya pada tombol `Batalkan Booking` di `/pelanggan/riwayat-sewa/{id}` karena modal pembatalan tidak ada di DOM (`Temuan Baru`). |
| **D** (Deliverables UAS) | **SELESAI** | `docs/deliverables/playrent.sql`, `docs/deliverables/struktur-database.md`, `docs/deliverables/hosting-checklist.md` | — | Ekspor `mysqldump` bersih `playrent_test` pasca `migrate:fresh --seed` (`45.904` bytes). |

---

## 2. Ringkasan `AUDIT-PERUBAHAN-TES.md`

- **Jumlah entri assertion berubah**: **19 entri** pada **9 file tes** (4 penyesuaian tes bawaan + 15 penyesuaian tes audit Fase 4–9 yang sebelumnya mengasersi perilaku bug sebelum perbaikan).
- **Jumlah bertanda MERAH**: **0** (seluruh perubahan memiliki assertion pengganti yang memverifikasi perilaku benar).
- Rincian lengkap satu baris per assertion: [AUDIT-PERUBAHAN-TES.md](file:///C:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/test/AUDIT-PERUBAHAN-TES.md).

---

## 3. Hasil Suite Penuh & Uji Konkurensi Paralel

### Suite Penuh PHPUnit
- **SQLite (`php artisan test`)**: **236/236 LULUS** (`1812` assertions, `26.35s`).
- **MySQL `playrent_test` (`./vendor/bin/phpunit -c docs/test/phpunit.mysql.all.xml`)**: **236/236 LULUS** (`1812` assertions, `39.78s`).

### Uji Konkurensi Paralel MySQL (`php docs/test/race-operations-check.php`)
- `start x2`: `W1=[HTTP=302] | W2=[HTTP=302]` -> `[PASS] status=in_progress & 1 started_at`
- `extend x2`: `W1=[HTTP=302] | W2=[HTTP=302]` -> `[PASS] hanya 1 extend (+1 jam) berhasil`
- `finish x2`: `W1=[HTTP=302] | W2=[HTTP=302]` -> `[PASS] completed & denda tercatat sekali`
- `pay x2`: `W1=[HTTP=302] | W2=[HTTP=302]` -> `[PASS] tepat 1 pembayaran tercatat & status paid`
- `cancel x2`: `W1=[HTTP=302] | W2=[HTTP=302]` -> `[PASS] satu pembatalan & satu alasan`
- `refund x2`: `W1=[HTTP=302] | W2=[HTTP=302]` -> `[PASS] tepat 1 refund tercatat & status refunded`
- Exit code: `0` (`ALL PARALLEL CONCURRENCY CHECKS PASSED.`).

---

## 4. Cakupan Per Route
- Matriks lengkap 85 route: [route-coverage.md](file:///C:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/test/route-coverage.md).
- Jumlah route **TIDAK TERCAKUP**: **0** (84 tercakup + 1 route dev tool `_boost/browser-logs` yang nonaktif di produksi).

---

## 5. Kebijakan K5–K7 & Keputusan Terbuka Baru
- **K5**: Kasir hanya dapat membatalkan `booked`; pembatalan `in_progress` dibatasi khusus `admin` (alasan >= 10 karakter) dan tombolnya disembunyikan dari kasir.
- **K6**: `finish()` lebih awal tidak mengurangi tagihan; modal konfirmasi menampilkan peringatan `"Perhatian: Sesi diselesaikan lebih awal dari jadwal. Tagihan tetap sesuai paket (tidak ada pengurangan harga)."`.
- **K7**: Refund dilakukan manual lewat `POST /rentals/{rental}/refund` (tabel `payments.type = 'refund'`), tidak otomatis saat pembatalan maupun command *no-show*; transaksi batal dengan pembayaran bersih > 0 ditandai `"Perlu Refund"`.
- **Keputusan Terbuka Baru**:
  1. Perbaikan bug UI pada `resources/views/customer/bookings/show.blade.php` (modal pembatalan pelanggan) yang ditemukan saat uji E2E browser.
  2. Apakah database produksi/lokal `playrent` (yang belum termigrasi kolom `started_at`, `package_duration_hours`, `hourly_overdue_penalty`, `payments.type`, `rental_status_logs`) perlu dijalankan `php artisan migrate --force` sekarang setelah Anda menyetujui hasil perbaikan ini.

---

## 6. Temuan Baru Selama Perbaikan
- **Bug UI Modal Batal Pelanggan (`resources/views/customer/bookings/show.blade.php`)**: Ditemukan saat uji E2E browser Langkah 2 — tombol `Batalkan Booking` memanggil `@click="$dispatch('open-cancel-modal')"` namun markup modal + form `POST /pelanggan/riwayat-sewa/{rental}/batal` tidak ada di DOM, sehingga pelanggan tidak dapat membatalkan booking melalui UI browser (meskipun endpoint backend `CustomerBookingController@cancel` berfungsi normal di tes HTTP).

---

## 7. Yang Masih Belum Terverifikasi (Beserta Alasan)
1. **Pengiriman email SMTP nyata**: Fitur lupa sandi dan verifikasi email diuji menggunakan `MAIL_MAILER=array`, bukan server SMTP produksi.
2. **Eksekusi cron sistem operasi nyata**: `rentals:cancel-no-shows` dan `units:sync-status` telah diuji melalui `php artisan` dengan `Carbon::setTestNow()` dan terdaftar di `php artisan schedule:list`, namun eksekusi oleh *daemon* cron server produksi hanya dapat diverifikasi setelah *deploy*.
3. **Pembatalan booking oleh pelanggan lewat klik UI browser**: Terblokir oleh temuan baru #1 (`customer/bookings/show.blade.php` tidak memiliki markup modal pembatalan di DOM).
