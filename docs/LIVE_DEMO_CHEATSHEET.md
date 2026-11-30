# PANDUAN LIVE DEMO & PRESENTASI SIDANG UAS (PLAYRENT)
**Sistem Informasi Rental PlayStation Berbasis Web (Laravel 13 & Tailwind CSS)**

---

## 1. Lembar Informasi Akun Pengujian (Demo Credentials)

Gunakan akun pra-konfigurasi berikut untuk mendemonstrasikan variasi hak akses (*Role-Based Access Control*):

| Role | Email | Password | Hak Akses Utama | URL Redirect Awal |
|:---|:---|:---|:---|:---|
| **Administrator** | `admin@playrent.test` | `password` | Kendali Penuh, Manajemen User & RBAC, Master Data, Analitik Pendapatan, Ekspor Laporan Finansial (PDF & Excel). | `/dashboard` |
| **Kasir** | `kasir@playrent.test` | `password` | Operasional Meja Kasir, Rental Walk-in, Mulai/Selesai/Perpanjang Rental, Perhitungan Denda, Pembayaran & Cetak Struk PDF Thermal 80mm. | `/dashboard` |
| **Pelanggan** | `pelanggan@playrent.test` | `password` | Akses Portal Mandiri, Booking Unit Online, Riwayat Rental Pribadi (Isolasi Data), Batalkan Booking. | `/dashboard` |
| **Pelanggan 2** | `budi@gmail.com` | `password` | Akun pembanding untuk menguji isolasi data antar pelanggan. | `/dashboard` |

> [!TIP]
> **Rekomendasi Browser Saat Sidang:**
> Buka 2 jendela browser yang berbeda (contoh: Google Chrome Normal untuk Kasir/Admin, dan Google Chrome Mode Incognito / Firefox untuk Pelanggan) agar Anda tidak perlu berulang kali logout dan login.

---

## 2. Rangkaian Skenario Demonstrasi (Alokasi Waktu: 7 - 10 Menit)

Alur demo di bawah ini dirancang terstruktur sesuai siklus hidup rental PlayStation (*Rental Lifecycle*), mulai dari katalog publik hingga laporan audit manajemen.

```
[1. Katalog Publik] -> [2. Booking Pelanggan] -> [3. Check-in Kasir] -> [4. Operasional & Denda] -> [5. Pembayaran & Struk] -> [6. Laporan Admin & Audit]
```

---

### Skenario 1: Landing Page Publik & Katalog Unit Real-Time (Durasi: ~1 Menit)
* **Tujuan:** Menunjukkan bahwa sistem memiliki landing page informatif dan katalog konsol yang dapat diakses publik tanpa login.
* **Aktor:** Tamu / Pengunjung Publik (Guest).
* **Langkah Demonstrasi:**
  1. Buka browser pada URL aplikasi (contoh lokal: `http://localhost:8000/` atau hosting: `https://playrent.example.com/`).
  2. Arahkan kursor ke menu **Katalog Unit** (`/catalog/units`).
  3. Tunjukkan filter unit berdasarkan tipe konsol (`PS5`, `PS4`, `PS3`) dan status ketersediaan (*Tersedia*, *Sedang Digunakan*, *Dalam Perawatan*).
  4. Tunjukkan menu **Daftar Paket** (`/catalog/packages`) yang memuat tarif per jam dan ketentuan denda keterlambatan.
* **Poin Penjelasan ke Dosen:**
  > *"Sistem menyediakan katalog publik transparan sehingga calon penyewa dapat mengecek secara langsung konsol PlayStation yang sedang tersedia sebelum datang ke lokasi rental."*

---

### Skenario 2: Portal Mandiri Pelanggan — Booking Online & Anti-Bentrok Jadwal (Durasi: ~2 Menit)
* **Tujuan:** Menunjukkan kemudahan reservasi online mandiri dan keandalan validasi bentrok jadwal (*interval overlap collision prevention*).
* **Aktor:** Pelanggan (`pelanggan@playrent.test`).
* **Langkah Demonstrasi:**
  1. Login pada `/login` menggunakan akun `pelanggan@playrent.test`.
  2. Masuk ke menu **Buat Booking Baru** (`/customer/bookings/create`).
  3. Pilih unit konsol (contoh: `PS5-01`), pilih paket durasi sewa, dan tentukan waktu mulai rental.
  4. **Uji Kasus Khusus (Bentrok Jadwal):**
     - Sengaja pilih waktu sewa yang tumpang tindih dengan jadwal aktif konsol tersebut.
     - Klik **"Konfirmasi Booking"**.
     - Tunjukkan bahwa sistem menolak dengan pesan error ramah: *"Unit konsol telah dipesan/digunakan pada rentang waktu tersebut. Silakan pilih waktu atau unit lain."*
  5. Pilih rentang jam yang kosong, lalu klik **"Konfirmasi Booking"**.
  6. Sistem berhasil membuat rental dengan status `pending` dan mengarahkan ke halaman **Riwayat Rental Saya** (`/customer/rentals`).
* **Poin Penjelasan ke Dosen:**
  > *"Validasi bentrok jadwal dilakukan pada layer aplikasi dan query database secara atomik. Formula `(start < existing_end) AND (end > existing_start)` memastikan tidak ada dua penyewa yang dapat membooking unit konsol yang sama pada rentang jam yang beririsan."*

---

### Skenario 3: Meja Kasir — Check-In, Operasional Rental & Kalkulasi Denda (Durasi: ~2 Menit)
* **Tujuan:** Menunjukkan alur operasional walk-in kasir, aktivasi sesi sewa, perpanjangan durasi, serta penghitungan denda otomatis.
* **Aktor:** Kasir (`kasir@playrent.test`).
* **Langkah Demonstrasi:**
  1. Buka jendela browser kasir dan akses `/dashboard`.
  2. Buka menu **Daftar Transaksi Rental** (`/rentals`).
  3. Temukan transaksi sewa yang baru saja dibooking pelanggan (atau buat sewa walk-in via tombol *"Rental Baru (Walk-in)"*).
  4. Buka halaman **Detail Transaksi** (`/rentals/{id}`).
  5. Klik tombol **"Mulai Rental" (Check-In)**:
     - Tunjukkan bahwa status rental berubah dari `pending` / `confirmed` menjadi `in_progress`.
     - Tunjukkan bahwa status fisik unit konsol di master data otomatis berubah menjadi `in_use` (sedang digunakan).
  6. Tunjukkan fitur **"Perpanjang Rental"**:
     - Masukkan tambahan 1 jam. Sistem otomatis mengecek ketersediaan jam berikutnya dan menambahkan biaya sewa.
  7. Klik tombol **"Selesai Rental" (Check-Out)**:
     - Jelaskan bahwa jika pengembalian melebihi batas waktu toleransi (*grace period 10 menit*), sistem otomatis mengkalkulasi denda keterlambatan per jam secara proporsional.
     - Status rental beralih menjadi `completed`.
* **Poin Penjelasan ke Dosen:**
  > *"Sistem mengeliminasi human error pencatatan kasir. Sinkronisasi status konsol dan kalkulasi biaya denda dihitung otomatis oleh business logic sistem dengan aturan toleransi 10 menit."*

---

### Skenario 4: Kasir — Pembayaran Multi-Metode & Cetak Struk PDF 80mm (Durasi: ~1.5 Menit)
* **Tujuan:** Menunjukkan fleksibilitas pencatatan kasir dan hasil cetak struk kasir profesional berbasis DomPDF.
* **Aktor:** Kasir (`kasir@playrent.test`).
* **Langkah Demonstrasi:**
  1. Pada halaman detail transaksi yang telah `completed`, klik tombol **"Proses Pembayaran"** (`/rentals/{id}/payment`).
  2. Pilih Metode Pembayaran:
     - **Tunai (Cash):** Masukkan nominal uang yang diserahkan pelanggan (misal: Total tagihan Rp 50.000, bayar Rp 100.000). Sistem otomatis menampilkan kalkulator kembalian: Rp 50.000.
     - Opsi alternatif: **Transfer Bank** atau **QRIS** (dilengkapi input nomor referensi / bukti bayar).
  3. Klik tombol **"Simpan & Selesaikan Pembayaran"**.
  4. Status pembayaran berubah menjadi `paid` (Lunas).
  5. Klik tombol **"Cetak Struk PDF"** (`/payments/{id}/receipt`).
  6. Tunjukkan tampilan struk kasir termal 80mm yang rapi, berlogo PlayRent, memiliki nomor transaksi, rincian jam main, rincian denda, dan footer ucapan terima kasih.
* **Poin Penjelasan ke Dosen:**
  > *"Struk pembayaran dihasilkan secara native dalam format PDF menggunakan library DomPDF yang dioptimalkan untuk ukuran kertas kasir thermal POS 80mm."*

---

### Skenario 5: Administrator — Analitik Dashboard & Ekspor Laporan Finansial (Durasi: ~1.5 Menit)
* **Tujuan:** Menunjukkan dashboard eksekutif bisnis, metrik finansial, dan kapabilitas ekspor laporan untuk keperluan pembukuan pemilik rental.
* **Aktor:** Administrator (`admin@playrent.test`).
* **Langkah Demonstrasi:**
  1. Login dan masuk ke `/dashboard`.
  2. Jelaskan widget ringkasan bisnis:
     - Total Omzet Keseluruhan & Omzet Hari Ini.
     - Unit Konsol Paling Populer disewa.
     - Grafik Batang Pendapatan 7 Hari Terakhir (dinamis terisi data transaksi nyata).
  3. Buka menu **Laporan Transaksi** (`/admin/reports`).
  4. Demonstrasikan filter rentang tanggal (tanggal awal s/d tanggal akhir), filter metode pembayaran, dan status rental.
  5. Klik tombol **"Ekspor Laporan PDF"**:
     - Sistem mengunduh dokumen PDF bertata letak formal A4 Landscape, berkop surat PlayRent, tabel bergaris rapi, total ringkasan pendapatan, dan kolom tanda tangan penanggung jawab.
  6. Klik tombol **"Ekspor Excel (CSV)"**:
     - Tunjukkan file spreadsheet yang terunduh kompatibel dibuka di Microsoft Excel tanpa rusak huruf (*UTF-8 BOM encoding*).
* **Poin Penjelasan ke Dosen:**
  > *"Modul laporan memberikan visibilitas penuh bagi owner untuk memantau performa unit dan kesehatan finansial usaha rental secara periodik."*

---

### Skenario 6: Pengujian Keamanan, Otorisasi RBAC & Data Isolation (Durasi: ~1 Menit)
* **Tujuan:** Membuktikan bahwa aplikasi dibangun dengan standar keamanan tinggi sesuai kaidah keamanan web modern.
* **Aktor:** Kasir & Pelanggan.
* **Langkah Demonstrasi:**
  1. Dalam sesi login **Pelanggan**, coba akses langsung URL admin via address bar:
     - Akses: `/admin/users` atau `/admin/reports` (misal: `https://playrent.example.com/admin/users`).
     - Tunjukkan halaman **HTTP 403 Forbidden** kustom bernuansa PlayRent dengan tombol kembali.
  2. Dalam sesi login **Pelanggan**, coba manipulasi ID riwayat rental milik pengguna lain:
     - Akses: `/pelanggan/riwayat-sewa/1` (dimana ID 1 milik pelanggan lain).
     - Tunjukkan bahwa sistem memblokir dengan **HTTP 403 Forbidden** (*Data Isolation Policy*).
  3. Dalam sesi login **Kasir**, coba akses menu ekspor laporan finansial:
     - Sistem langsung menolak karena permission `reports.view` hanya diberikan untuk Administrator.
* **Poin Penjelasan ke Dosen:**
  > *"Otorisasi tidak hanya dibatasi pada antarmuka tombol (UI), melainkan diproteksi secara berlapis pada middleware rute, FormRequest authorize(), dan query scope controller (Layered Defense)."*

---

## 3. Bank Tanya-Jawab Sidang (FAQ & Kisi-Kisi Pertanyaan Dosen Penguji)

Berikut adalah ringkasan pertanyaan teknis yang paling sering diajukan dosen penguji beserta panduan jawaban terbaik:

### Q1: *"Bagaimana logika algoritma sistem dalam mencegah dua booking pada waktu yang sama?"*
* **Jawaban:**
  Sistem menggunakan pemeriksaan irisan interval waktu (*Interval Overlap Logic*). Dua rentang waktu $[A_{mulai}, A_{selesai}]$ dan $[B_{mulai}, B_{selesai}]$ bertabrakan jika dan hanya jika:
  $$\text{Waktu Mulai Baru} < \text{Waktu Selesai Eksisting} \quad \text{DAN} \quad \text{Waktu Selesai Baru} > \text{Waktu Mulai Eksisting}$$
  Pada Laravel Eloquent, dieksekusi dengan query:
  ```php
  $overlap = Rental::where('playstation_unit_id', $unitId)
      ->whereNotIn('status', ['cancelled', 'completed'])
      ->where(function ($query) use ($startTime, $endTime) {
          $query->where('start_time', '<', $endTime)
                ->where('planned_end_time', '>', $startTime);
      })->exists();
  ```
  Jika query menghasilkan `true`, transaksi langsung dibatalkan sebelum tersimpan ke database.

---

### Q2: *"Bagaimana rumus denda keterlambatan dihitung jika rental melebihi durasi sewa?"*
* **Jawaban:**
  Sistem menerapkan toleransi keterlambatan (*grace period*) selama **10 menit**:
  1. Selisih menit keterlambatan dihitung: `selisih_menit = actual_end_time - planned_end_time`.
  2. Jika `selisih_menit <= 10 menit`, maka denda = `Rp 0`.
  3. Jika `selisih_menit > 10 menit`, kelebihan waktu dibulatkan ke atas (*ceiling*) ke satuan jam:
     $$\text{Jam Terlambat} = \lceil \frac{\text{selisih\_menit}}{60} \rceil$$
  4. Total denda dihitung: $\text{Jam Terlambat} \times \text{Tarif Denda Per Jam Paket}$.

---

### Q3: *"Bagaimana Anda mengamankan sistem dari serangan SQL Injection, XSS, dan CSRF?"*
* **Jawaban:**
  - **SQL Injection:** Seluruh query database memanfaatkan Laravel Eloquent ORM dan PDO Prepared Statements dengan parameter binding otomatis.
  - **XSS (Cross-Site Scripting):** Seluruh output Blade menggunakan sintaks `{{ $data }}` yang otomatis menjalankan fungsi `htmlspecialchars()` bawaan PHP untuk menetralkan script berbahaya.
  - **CSRF (Cross-Site Request Forgery):** Setiap form input POST/PUT/DELETE dilindungi oleh token `@csrf` yang divalidasi oleh `VerifyCsrfToken` middleware.
  - **Mass Assignment:** Semua model mendefinisikan whitelist `$fillable` secara eksplisit.

---

### Q4: *"Bagaimana sistem memisahkan privasi data pelanggan agar tidak saling intip data booking?"*
* **Jawaban:**
  Pada level controller (`CustomerPortalController`), setiap query data sewa selalu di-filter berdasarkan relasi akun pelanggan yang sedang login:
  ```php
  $customer = Auth::user()->customer;
  $rentals = Rental::where('customer_id', $customer->id)->paginate(10);
  ```
  Sedangkan pada route detail `/customer/rentals/{rental}`, diterapkan otorisasi:
  ```php
  if ($rental->customer_id !== Auth::user()->customer->id) {
      abort(403, 'Anda tidak berhak mengakses transaksi ini.');
  }
  ```

---

### Q5: *"Apakah sistem ini sudah diuji secara otomatis (Automated Testing)?"*
* **Jawaban:**
  Ya, sistem telah dilengkapi dengan **162 Automated Feature Tests** (561 assertions) menggunakan framework resmi PHPUnit. Seluruh skenario telah teruji hijau (100% PASS), mencakup:
  - Alur autentikasi dan pendaftaran mandiri.
  - CRUD seluruh master data (Unit, Paket, Pelanggan, User).
  - Validasi pencegahan tabrakan booking rental.
  - Perhitungan denda dan pencatatan pembayaran tunai/non-tunai.
  - Pengujian hak akses RBAC (Admin, Kasir, Pelanggan) dan custom error 403.
  - Ekspor dokumen PDF Struk Kasir dan Laporan Finansial.

---

## 4. Panduan Darurat Saat Presentasi (Emergency Cheatsheet)

Jika terjadi kendala teknis saat demonstrasi di depan penguji, lakukan tindakan cepat berikut:

| Gejala Masalah | Penyebab Umum | Perintah Pemulihan Cepat di Terminal |
|:---|:---|:---|
| **Data demo acak-acakan / ingin di-reset ke kondisi awal** | Data terlanjur diubah-ubah saat latihan demo | Jalankan seeder ulang: `php artisan migrate:fresh --seed` |
| **Halaman blank / perubahan CSS Blade tidak muncul** | Cache browser atau cache view Laravel tersimpan | Jalankan: `php artisan optimize:clear` |
| **Server mati / tidak merespons** | Proses terminal `php artisan serve` tertutup | Buka PowerShell baru, jalankan: `php artisan serve` |
| **Aset Vite / CSS berantakan** | Aset frontend belum di-bundle untuk production | Jalankan: `npm run build` |
| **Muncul pesan 419 Page Expired** | Session login kedaluwarsa karena ditinggal lama | Tekan `F5` / Refresh browser, lalu login kembali |

---

*PlayRent — Siap Menghadapi Sidang UAS dengan Nilai Maksimal (A)!*
