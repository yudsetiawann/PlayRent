# Daftar Teks Terlindungi (Protected Strings) — PlayRent UI Overhaul

Dokumen ini berisi seluruh string yang di-assert pada `tests/` (`assertSee`, `assertSeeText`, `assertDontSee`, `assertSeeInOrder`, serta atribut markup seperti `x-data`, `name=`, `modal-*`). String ini **TIDAK BOLEH DIUBAH** selama perombakan UI kecuali tes diperbarui sesuai Aturan 3 dan dicatat di `docs/test/AUDIT-PERUBAHAN-TES.md`.

## 1. Navigasi & Layout (`NavigationMenuTest.php`, `FoundationTest.php`)
- `PlayRent`
- `Asia/Jakarta`
- `Dashboard`
- `Transaksi Rental`
- `Data Master`
- `Unit Konsol`
- `Paket Tarif`
- `Pelanggan`
- `Laporan`
- `Pengaturan`
- `Manajemen User`
- `Role & Hak Akses`
- `Booking Rental`
- `Riwayat Sewa Saya`
- `Katalog Unit & Tarif`
- `Katalog Unit`
- `Katalog Paket & Tarif`
- `Masuk`
- `Daftar Akun`

## 2. Auth (`RegistrationTest.php`)
- `Daftar Akun Pelanggan`

## 3. Dashboard (`DashboardAndReportTest.php`, `TaskB2NonCashAndRefundTest.php`)
- Admin:
  - `Ringkasan Eksekutif`
  - `Analitik Bisnis`
  - `Omzet Hari Ini`
  - `Tren Pendapatan Harian`
  - `Utilisasi Unit Konsol`
  - `5 Konsol Terpopuler`
- Kasir:
  - `Pusat Kendali Operasional Rental`
  - `Sedang Bermain`
  - `Antrean Booking Hari Ini`
  - `Konsol Siap Pakai`
  - `+ Walk-in Sewa Baru`
  - `Perlu Refund`
- Pelanggan:
  - `Halo, <nama>!` (contoh: `Halo, Dimas Anggara!`)
  - `Total Pesanan`
  - `Estimasi Waktu Main`
  - `Rekomendasi Paket Hemat`
  - `Booking Rental Baru`

## 4. Halaman Pelanggan & Katalog (`CustomerPortalTest.php`, `CustomerBookingCancelModalTest.php`)
- Katalog Unit:
  - `Katalog Unit Konsol PlayStation`
  - Nama unit (contoh: `PlayStation 5 VIP Room 1`, `PlayStation 4 Reguler Room 1`)
- Katalog Paket:
  - `Skema Paket`
  - `Tarif Rental PlayStation`
  - Nama paket (contoh: `Paket PS5 2 Jam`, `Paket PS4 3 Jam`)
- Form Booking (`customer/bookings/create.blade.php`):
  - `Booking Rental PlayStation`
  - Nama unit dan nama paket
- Detail Booking (`customer/bookings/show.blade.php`):
  - Kode transaksi (`$rental->rental_code`)
  - Catatan pelanggan
  - `Batalkan Booking`
  - Route action: `route('customer.bookings.cancel', $rental)`
  - Field: `name="cancellation_reason"`
  - Markup modal wajib persis:
    - `x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-cancel-booking')"`
    - `x-on:open-modal.window="$event.detail == 'modal-cancel-booking' ? show = true : null"`

## 5. Transaksi Rental, Pembayaran, Denda, Refund, Log Status (`WalkInRentalTest.php`, `PaymentAndReceiptTest.php`, `Fix7PenaltyPrecisionAndUiTest.php`, `Fix8NoShowAndSeederTest.php`, `TaskB1CancelAndFinishUiTest.php`, `TaskB2NonCashAndRefundTest.php`, `TaskB4StatusLogTest.php`)
- `Transaksi Rental PlayStation`
- Kode transaksi (`$rental->rental_code`, `TRX-B2-REFUND`)
- `Penerimaan Pembayaran Kasir`
- Nama pelanggan & `$unpaidRental->formatted_remaining_balance`
- `toleransi 10 menit`
- `Melewati Waktu!`
- `Toleransi 10 mnt`
- `Est. Denda: Rp 20.000`
- `Tagihan tetap sesuai paket` (peringatan finish lebih awal)
- `Batalkan Sesi` (hanya muncul pada status yang diizinkan, tidak saat `in_progress` jika dilarang)
- `Riwayat Perubahan Status`

## 6. Master Data & Admin (`UnitManagementTest.php`, `RentalPackageManagementTest.php`, `CustomerManagementTest.php`, `UserManagementTest.php`, `RoleManagementTest.php`, `DashboardAndReportTest.php`, `Phase9UiReportSecurityTest.php`)
- Unit Konsol:
  - Kode/nama unit (`PS5-01`, `PS4-01`, `PS3-01`, `$unit->name`)
  - Foto unit: path `units/ps5-disc.webp`, `alt="PlayStation 5 Disc Edition #1 (PS5)"`
  - Placeholder unit tanpa foto: `PS4 Gaming Station`
- Paket Tarif:
  - Nama paket
- Pelanggan:
  - `Total Pelanggan Terdaftar`
  - `Tidak ada data pelanggan ditemukan`
  - Nama & kode pelanggan
- User & Role:
  - Nama & email user, role (`admin`, `kasir`, `pelanggan`, `Kasir`)
  - Nama permission (contoh: `rentals.create`)
- Laporan:
  - `Laporan Transaksi`
  - `Pendapatan`
  - `Total Omzet Lunas`
  - Kode & nominal transaksi (`TRX-REPORT-001`, `Rp 38.000`, `30.000`)
- Keamanan XSS:
  - Semua output Blade harus escaped (`{{ ... }}`), tidak boleh merender tag `<script>` mentah.

## 7. Halaman Error (`SecurityAndEdgeCasesTest.php`)
- `Akses Ditolak (Forbidden)` (403)
- `Halaman Tidak Ditemukan` dan `404` (404)
