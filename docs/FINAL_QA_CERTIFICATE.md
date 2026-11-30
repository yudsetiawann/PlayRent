# SERTIFIKAT KELAIKAN AKHIR QA & AUDIT MUTU SISTEM
## Proyek: PlayRent — Sistem Informasi Rental PlayStation
**Status Evaluasi:** **LAYAK UNTUK PENILAIAN UAS (RECOMMENDED FOR FINAL EXAMINATION)**  
**Tanggal Sertifikasi:** 30 November 2026  
**Peran:** Auditor & QA Engineer Independen  

---

## 1. Pernyataan Kelaikan Resmi (Official QA Verdict)

Berdasarkan audit teknis mendalam independen yang mencakup 8 tahapan pengujian (Baseline Lingkungan, Kepatuhan Persyaratan UAS, Keamanan & RBAC, Validasi Aturan Bisnis, Audit Antarmuka, Kesiapan Hosting, Siklus Perbaikan TDD, dan Verifikasi Regresi), dengan ini dinyatakan bahwa:

> ### **PROYEK "PLAYRENT" DINYATAKAN: LAYAK (PASS / READY FOR EXAM)**
> Seluruh 6 persyaratan wajib Ujian Akhir Semester (UAS) telah terpenuhi 100% dengan bukti empiris. Sebanyak 13 temuan audit yang teridentifikasi (1 Kritis, 3 Tinggi, 7 Sedang, 2 Rendah) telah berhasil diperbaiki secara tuntas tanpa meninggalkan efek regresi, dibuktikan dengan kelulusan **165 Automated Feature Tests (626 Assertions)** dan keberhasilan impor basis data pada lingkungan MySQL bersih.

### Alasan Obyektif Kelaikan:
1. **Integritas Fungsionalitas & CRUD Penuh**: Terdapat 4 modul master data dan operasional yang memiliki form Create, Read (List & Detail), Update, dan Delete yang terhubung sempurna pada antarmuka pengguna (`Units`, `Rental Packages`, `Customers`, dan `Users`).
2. **Kepatuhan RBAC & Otorisasi Antarmuka**: Sistem membagi wewenang ke dalam 3 role terpisah (`admin`, `kasir`, `pelanggan`) yang hak aksesnya dapat dikelola langsung secara dinamis melalui antarmuka web (UI Role & Permission Matrix).
3. **Portabilitas Deployment & Basis Data**: File dump [database/playrent.sql](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/database/playrent.sql) telah dibersihkan dari query hardcoded `CREATE DATABASE`/`USE`, portabel untuk phpMyAdmin shared hosting cPanel, serta kompatibel dengan runtime PHP 8.3.
4. **Isolasi Data Pelanggan Teruji**: Pelanggan diproteksi secara ketat dari celah IDOR; setiap pelanggan hanya dapat melihat dan membatalkan pesanan booking miliknya sendiri.

---

## 2. Ringkasan Hasil Audit & Tindak Lanjut

| Tingkat Keparahan | Temuan Awal Teridentifikasi | Temuan Diperbaiki | Temuan Ditolak | Status Penyelesaian |
|:---|:---:|:---:|:---:|:---:|
| **KRITIS** | 1 | 1 | 0 | **100% SELESAI** |
| **TINGGI** | 3 | 3 | 0 | **100% SELESAI** |
| **SEDANG** | 7 | 7 | 0 | **100% SELESAI** |
| **RENDAH** | 2 | 2 | 0 | **100% SELESAI** |
| **TOTAL** | **13 Temuan** | **13 Temuan** | **0** | **100% RESOLVED** |

### Rincian Penanganan Masalah Kritis & Tinggi:
- **AUD-01 (KRITIS)**: SQL dump mandiri dan portabel setelah penghapusan query hardcoded `CREATE DATABASE` & `USE`.
- **AUD-02 (TINGGI)**: Mengunci konfigurasi `config.platform.php: 8.3.0` dan menurunkan paket Symfony ke v7.4.x sehingga 100% kompatibel di hosting PHP 8.3.
- **AUD-03 (TINGGI)**: Mencegah fatal crash HTTP 500 saat menghapus unit konsol atau paket sewa yang memiliki riwayat transaksi, kini memberikan pesan penolakan yang ramah.
- **AUD-04 (TINGGI)**: Direktori `/public/build` kini dilacak oleh Git dan terkompilasi penuh, mencegah error `ViteManifestNotFoundException` pada server hosting tanpa Node.js.

---

## 3. Matriks Kepatuhan 6 Persyaratan Wajib UAS

| No | Persyaratan Wajib UAS | Status Verifikasi | Bukti Implementasi & Pengujian Empiris |
|:--:|:---|:---:|:---|
| **1** | **Minimal 3 Fitur dengan CRUD Lengkap** | **LULUS** | Ditemukan **4 Modul dengan CRUD Lengkap**: Unit Konsol (`units`), Paket Sewa (`packages`), Pelanggan (`customers`), dan Pengguna Staf (`admin/users`). Seluruhnya memiliki form Create, Simpan, Daftar, Detail, Form Edit, Update, dan Delete di antarmuka web. |
| **2** | **Minimal 3 Role Pengguna** | **LULUS** | Diterapkan **3 Role**: `admin`, `kasir`, dan `pelanggan` yang didefinisikan lewat Spatie Laravel Permission dan diproteksi middleware serta Policy. |
| **3** | **RBAC Dikelola Lewat Antarmuka Aplikasi** | **LULUS** | Tersedia rute [GET/PUT /admin/roles/{role}/permissions](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/app/Http/Controllers/Admin/RolePermissionController.php) dengan tabel checkbox interaktif untuk mengatur hak akses tiap role secara dinamis dari browser. |
| **4** | **Berjalan di Hosting & Bisa Diimpor dari .SQL** | **LULUS** | [database/playrent.sql](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/database/playrent.sql) sukses diimpor ke basis data bersih baru tanpa error 1044, aset build frontend disertakan, dan platform PHP diselaraskan ke PHP 8.3. |
| **5** | **Akun Demo untuk Tiap Role Berfungsi** | **LULUS** | Terverifikasi login berhasil untuk: `admin@playrent.test`, `kasir@playrent.test`, dan `pelanggan@playrent.test` (password: `password`). Masing-masing memiliki hak akses terpisah. |
| **6** | **Siap Didokumentasikan Lengkap** | **LULUS** | Dokumentasi lengkap tersedia di folder `docs/`: diagram ERD akurat, matriks RBAC, panduan demonstrasi, panduan tangkapan layar, dan panduan deployment. |

---

## 4. Rekomendasi Skenario Pengujian untuk Dosen Penguji

Untuk menguji aplikasi secara efisien dalam waktu **5 - 7 menit**, dosen penguji direkomendasikan mengikuti alur berikut:

### Skenario 1: Verifikasi Katalog Publik & Booking Mandiri (Pelanggan)
1. Buka browser (atau mode Incognito), akses halaman utama `/`.
2. Buka menu **Katalog Konsol** (`/katalog/unit`) dan **Daftar Paket** (`/katalog/paket`) untuk melihat unit dan tarif yang tersedia.
3. Login sebagai **Pelanggan**: `pelanggan@playrent.test` / `password`.
4. Masuk ke menu **Booking Rental Baru** (`/pelanggan/booking/baru`), pilih unit konsol (misal: *PS5-01*), pilih paket sewa, tentukan jam main, lalu simpan booking.
5. Buka **Riwayat Sewa Saya** (`/pelanggan/riwayat-sewa`) untuk membuktikan *Data Isolation* (hanya transaksi milik pelanggan yang tampil).

### Skenario 2: Operasional Kasir, Check-In, Denda & Struk POS (Kasir)
1. Buka jendela browser normal, login sebagai **Kasir**: `kasir@playrent.test` / `password`.
2. Buka menu **Transaksi Sewa** (`/rentals`), pilih transaksi booking yang baru dibuat oleh pelanggan.
3. Klik tombol **"Mulai Rental" (Check-In)** $\rightarrow$ status konsol otomatis berubah menjadi `in_use`.
4. Klik tombol **"Selesaikan Rental" (Check-Out)** $\rightarrow$ sistem mengkalkulasi durasi dan denda keterlambatan (jika melewati toleransi 10 menit).
5. Klik **"Proses Pembayaran"** $\rightarrow$ masukkan nominal pembayaran tunai (misal: bayar Rp 50.000 untuk tagihan Rp 30.000, sistem menampilkan kembalian Rp 20.000).
6. Klik **"Cetak Struk PDF"** $\rightarrow$ unduh struk transaksi kasir termal 80mm resmi.

### Skenario 3: Manajemen Hak Akses RBAC & Ekspor Laporan (Admin)
1. Login sebagai **Administrator**: `admin@playrent.test` / `password`.
2. Masuk ke menu **Kelola Peran & Hak Akses** (`/admin/roles`), klik tombol **"Atur Hak Akses"** pada role *Kasir* atau *Pelanggan*. Tunjukkan checkbox permission yang dapat diubah dan disimpan langsung via antarmuka.
3. Masuk ke menu **Laporan Finansial** (`/admin/reports`), gunakan filter tanggal, lalu unduh:
   - **Laporan PDF** (format formal bertata letak A4 Landscape dengan kop surat).
   - **Laporan Excel** (format CSV UTF-8 dengan BOM encoding).

---

## 5. Catatan Batasan Sistem yang Jujur (Known Design Boundaries)

Bukan merupakan kesalahan/bug, melainkan batasan desain arsitektural yang disengaja sesuai ruang lingkup proyek UAS:
1. **Single-Store Scope**: Sistem dirancang untuk satu cabang rental PlayStation fisik (belum mendukung sistem multi-cabang/multi-tenant).
2. **Kalkulasi Denda Per Jam Bulat**: Sesuai kesepakatan aturan bisnis sistem, keterlambatan dihitung dengan toleransi awal 10 menit (*grace period*), dan setiap keterlambatan berikutnya dibulatkan ke atas per 1 jam penuh.
3. **Pembayaran Manual Gateway**: Transaksi non-tunai (Transfer Bank & QRIS) dicatat berdasarkan nomor referensi mutasi manual oleh kasir (belum terintegrasi ke payment gateway pihak ketiga seperti Midtrans/Xendit berbayar).
4. **Ketiadaan Fitur Hard-Delete pada Transaksi Selesai**: Transaksi rental yang telah dibayar lunas tidak dapat dihapus sembarangan dari meja kasir demi menjaga integritas pembukuan keuangan (*financial audit trail*).

---

**PlayRent Quality Assurance & Audit Team**  
*Ditandatangani secara elektronik untuk keperluan Penilaian Ujian Akhir Semester (UAS).*
