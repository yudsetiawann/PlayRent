# PANDUAN TANGKAPAN LAYAR (SCREENSHOT) RESMI
## LAPORAN TUGAS AKHIR / UAS SISTEM INFORMASI PLAYRENT

Dokumen ini memandu mahasiswa dalam mengambil tangkapan layar (*screenshot*) aplikasi **PlayRent** secara berurutan dan terstruktur. Tangkapan layar ini wajib dilampirkan pada **Bab IV (Implementasi Sistem)** pada Laporan Word dan materi slide presentasi sidang UAS.

---

### Tips Pengambilan Screenshot yang Baik:
1. Gunakan resolusi browser standar **1920x1080 (Full HD)** atau **1366x768** dengan tingkat zoom 100%.
2. Pastikan database telah diisi data realistis lengkap dengan menjalankan `php artisan db:seed`.
3. Gunakan fitur *Snipping Tool* (Windows: `Win + Shift + S`) atau ekstensi *Full Page Screen Capture* untuk halaman panjang.
4. Beri kotak merah atau penanda (*callout*) pada elemen-elemen penting seperti badge status, tombol aksi, atau angka omzet.

---

## BAGIAN 1: ANTARMUKA PUBLIK & AUTENTIKASI

### Gambar 4.1: Halaman Beranda (Landing Page)
* **URL:** `http://localhost:8000/`
* **Status Login:** Tamu Publik (*Guest*)
* **Elemen Kunci:** Logo PlayRent, navigasi menu atas ("Katalog Unit", "Katalog Paket & Tarif", tombol "Masuk" dan "Daftar Akun"), hero section sambutan.
* **Keterangan Laporan:** *Tampilan beranda utama aplikasi PlayRent yang dapat diakses oleh pengunjung umum tanpa perlu melakukan login.*

### Gambar 4.2: Katalog Ketersediaan Unit Konsol Real-time
* **URL:** `http://localhost:8000/katalog/unit`
* **Status Login:** Tamu Publik (*Guest*)
* **Elemen Kunci:** 4 kartu metrik ketersediaan (Total, Tersedia, Digunakan, Perawatan), filter tipe konsol (PS5, PS4, PS3), filter status ketersediaan, kartu unit fisik dengan badge status warna (`Available`, `In Use`, `Maintenance`), tombol "Booking Konsol".
* **Keterangan Laporan:** *Halaman katalog konsol publik yang menyajikan status keterisian unit PlayStation secara langsung (real-time).*

### Gambar 4.3: Katalog Skema Paket & Tarif Sewa
* **URL:** `http://localhost:8000/katalog/paket`
* **Status Login:** Tamu Publik (*Guest*)
* **Elemen Kunci:** Kartu paket sewa, durasi jam, tarif pokok, ketentuan denda keterlambatan per jam, serta informasi toleransi bebas denda 10 menit.
* **Keterangan Laporan:** *Daftar skema paket durasi dan tarif rental PlayStation yang transparan bagi calon pelanggan.*

### Gambar 4.4: Halaman Registrasi Akun Pelanggan Baru
* **URL:** `http://localhost:8000/register`
* **Status Login:** Tamu Publik (*Guest*)
* **Elemen Kunci:** Form input Nama Lengkap, Alamat Email, Nomor WhatsApp/Telepon, Kata Sandi, dan Konfirmasi Kata Sandi.
* **Keterangan Laporan:** *Formulir pendaftaran akun mandiri bagi pelanggan. Sistem secara otomatis membuat profil pelanggan dan menetapkan peran 'pelanggan' (RBAC).*

### Gambar 4.5: Halaman Masuk (Login Pengguna)
* **URL:** `http://localhost:8000/login`
* **Status Login:** Belum Login
* **Elemen Kunci:** Input Email, Password, checkbox "Ingat Saya", dan tombol "Masuk".
* **Keterangan Laporan:** *Gerbang autentikasi tunggal dengan pengalihan cerdas (*smart redirect*) ke dashboard masing-masing role setelah berhasil login.*

---

## BAGIAN 2: ROLE ADMINISTRATOR (MANAJERIAL & AUDIT)

*Login sebagai:* `admin@playrent.test` | Password: `password`

### Gambar 4.6: Dashboard Manajerial Eksekutif Administrator
* **URL:** `http://localhost:8000/dashboard`
* **Elemen Kunci:**
  1. 4 Kartu KPI: Omzet Hari Ini, Omzet Bulan Ini, Total Transaksi Sewa, Total Pelanggan & Staf.
  2. Grafik Batang Tren Pendapatan Harian (7 Hari Terakhir) interaktif.
  3. Status Utilisasi Unit Konsol (Available, In Use, Booked, Maintenance).
  4. Widget 5 Konsol Terpopuler dan 5 Transaksi Rental Terkini.
* **Keterangan Laporan:** *Dashboard manajerial Administrator menyajikan visualisasi analitik omzet keuangan dan performa bisnis secara terpadu.*

### Gambar 4.7: Manajemen Pengguna & Staf
* **URL:** `http://localhost:8000/admin/users`
* **Elemen Kunci:** Tabel daftar pengguna, kolom nama, email, no HP, badge role pengguna (`Admin`, `Kasir`, `Pelanggan`), tombol edit role, tombol hapus, dan paginasi.
* **Keterangan Laporan:** *Modul pengelolaan data akun pengguna dan penugasan peran operasional rental.*

### Gambar 4.8: Manajemen Role & Hak Akses (RBAC Dynamic Checkboxes)
* **URL:** `http://localhost:8000/admin/roles` & `http://localhost:8000/admin/roles/2/edit`
* **Elemen Kunci:** Daftar role sistem, matriks checkbox hak akses permission yang dikelompokkan per modul (User, Unit, Paket, Rental, Pembayaran, Laporan).
* **Keterangan Laporan:** *Konfigurasi hak akses berbasis peran (RBAC) dinamis melalui antarmuka web tanpa perlu mengubah kode sumber.*

### Gambar 4.9: Master Unit Konsol PlayStation
* **URL:** `http://localhost:8000/units`
* **Elemen Kunci:** Tabel unit konsol (kode unit, tipe PS3/PS4/PS5, nomor seri, status operasional), foto unit, tombol aksi CRUD, dan tombol toggle cepat status perawatan (*quick maintenance toggle*).
* **Keterangan Laporan:** *Modul master unit konsol untuk mengontrol inventaris perangkat fisik PlayStation.*

### Gambar 4.10: Master Paket & Tarif Rental
* **URL:** `http://localhost:8000/packages`
* **Elemen Kunci:** Tabel paket durasi (1 jam, 3 jam, 5 jam), kesesuaian tipe konsol, tarif sewa, tarif denda per jam, dan sakelar status aktif/nonaktif.
* **Keterangan Laporan:** *Modul master skema paket durasi dan penetapan denda keterlambatan sewa.*

### Gambar 4.11: Laporan Transaksi & Pendapatan (Tampilan Web)
* **URL:** `http://localhost:8000/admin/reports`
* **Elemen Kunci:** Filter rentang tanggal mulai & selesai, filter tipe konsol, status sewa, status pembayaran, 5 kartu metrik agregasi finansial (total omzet lunas, total transaksi, total denda, total jam pemakaian, rata-rata transaksi), dan tabel transaksi berpaginasi.
* **Keterangan Laporan:** *Modul pelaporan keuangan komprehensif dengan parameter filter fleksibel dan perhitungan agregat otomatis.*

### Gambar 4.12: Ekspor Laporan Keuangan Format PDF Resmi
* **URL:** `http://localhost:8000/admin/reports/pdf?start_date=2026-11-01&end_date=2026-11-30`
* **Elemen Kunci:** Berkas PDF formal ukuran A4 Landscape, kop surat resmi PlayRent, kotak ringkasan metrik finansial, tabel data lengkap dengan garis border rapi, baris total keseluruhan, serta titimangsa tanda tangan manajer operasional.
* **Keterangan Laporan:** *Hasil cetak laporan rekapitulasi keuangan resmi berformat PDF siap cetak untuk arsip pembukuan.*

### Gambar 4.13: Ekspor Laporan Transaksi Spreadsheet (Excel / CSV)
* **URL:** `http://localhost:8000/admin/reports/excel?start_date=2026-11-01&end_date=2026-11-30`
* **Elemen Kunci:** Tampilan berkas CSV yang dibuka di Microsoft Excel dengan pemisah titik koma, teks encoding UTF-8 BOM tanpa karakter rusak, dan kolom finansial lengkap.
* **Keterangan Laporan:** *Hasil ekspor data transaksi ke spreadsheet Excel untuk kebutuhan analisis data tingkat lanjut.*

---

## BAGIAN 3: ROLE KASIR (MEJA OPERASIONAL OUTLET)

*Login sebagai:* `kasir@playrent.test` | Password: `password`

### Gambar 4.14: Dashboard Operasional Kasir
* **URL:** `http://localhost:8000/dashboard`
* **Elemen Kunci:** 4 Kartu metrik operasional (Sedang Bermain, Booking Hari Ini, Perlu Penagihan, Penerimaan Kasir Hari Ini), tabel konsol aktif (*In Progress*), tabel antrean booking hari ini, dan grid visual konsol siap pakai (*Available*).
* **Keterangan Laporan:** *Pusat kendali operasional kasir untuk memantau stasiun bermain aktif dan antrean pelanggan secara cepat.*

### Gambar 4.15: Formulir Pendaftaran Sewa Walk-in Kasir
* **URL:** `http://localhost:8000/rentals/create`
* **Elemen Kunci:** Pilihan pelanggan terdaftar (dengan tombol pintas tambah pelanggan baru), pilihan unit konsol yang tidak rusak, pilihan paket tarif, opsi mulai bermain (Mulai Sekarang vs Jadwalkan Jam Tertentu), input diskon, dan ringkasan total biaya interaktif Alpine.js.
* **Keterangan Laporan:** *Formulir pendaftaran sesi sewa langsung di outlet kasir dengan kalkulasi otomatis tarif dan jam selesai bermain.*

### Gambar 4.16: Detail Transaksi Sewa & Action Bar Operasional
* **URL:** `http://localhost:8000/rentals/2` (atau ID transaksi yang sedang in_progress)
* **Elemen Kunci:** Panel status transaksi, rincian konsol & waktu sewa, rincian tagihan, serta tombol operasional interaktif: "Perpanjang Jam Sewa", "Selesaikan Sesi Sewa", "Proses Pembayaran", dan "Batalkan".
* **Keterangan Laporan:** *Halaman kendali sesi sewa interaktif untuk staf kasir.*

### Gambar 4.17: Modal Perpanjangan Jam Sewa (Extend Session)
* **URL:** Buka detail sewa $\rightarrow$ klik tombol *"Perpanjang Sesi"*
* **Elemen Kunci:** Modal Alpine.js, pilihan durasi perpanjangan (+1 Jam, +2 Jam, +3 Jam), kalkulasi biaya tambahan, dan verifikasi otomatis tidak ada bentrok dengan jadwal booking berikutnya.
* **Keterangan Laporan:** *Fitur perpanjangan waktu bermain saat sesi sedang berjalan dengan validasi pencegahan tabrakan jadwal.*

### Gambar 4.18: Modal Penyelesaian Sewa & Otomasi Denda Keterlambatan
* **URL:** Buka detail sewa $\rightarrow$ klik tombol *"Selesaikan Sesi"*
* **Elemen Kunci:** Modal Alpine.js konfirmasi selesai main, kalkulasi menit keterlambatan, penerapan toleransi bebas denda 10 menit, dan rincian denda jika melebihi batas waktu.
* **Keterangan Laporan:** *Proses check-out sesi bermain dengan perhitungan denda keterlambatan transparan dan otomatis.*

### Gambar 4.19: Formulir Penerimaan Pembayaran Kasir
* **URL:** `http://localhost:8000/rentals/2/pay`
* **Elemen Kunci:** Ringkasan total tagihan, pilihan metode pembayaran (Tunai, Transfer Bank, QRIS), input uang diterima (*cash tendered*), kalkulasi uang kembalian (*cash change*) otomatis, input nomor referensi transfer/QRIS.
* **Keterangan Laporan:** *Formulir kasir untuk memproses pelunasan transaksi multi-metode.*

### Gambar 4.20: Struk Pembayaran POS Thermal 80mm Resmi (PDF)
* **URL:** Klik tombol *"Cetak Struk PDF"* setelah pembayaran
* **Elemen Kunci:** Format struk thermal kasir 80mm, logo PlayRent, kode transaksi & kode bayar, rincian waktu sewa, rincian finansial (harga paket, denda, total, uang tunai, kembalian), dan ucapan terima kasih.
* **Keterangan Laporan:** *Struk bukti pembayaran resmi PlayRent berformat PDF thermal 80mm yang siap dicetak ke printer POS kasir.*

---

## BAGIAN 4: ROLE PELANGGAN (PORTAL MANDIRI)

*Login sebagai:* `pelanggan@playrent.test` | Password: `password`

### Gambar 4.21: Dashboard Pelanggan Mandiri
* **URL:** `http://localhost:8000/dashboard`
* **Elemen Kunci:** Sambutan personal pelanggan beserta nomor ID pelanggan, banner sesi aktif bermain / booking menunggu waktu main, 4 kartu statistik bermain (total pesanan, selesai dimainkan, jam pemakaian, total pengeluaran), riwayat sewa terakhir, dan rekomendasi paket hemat.
* **Keterangan Laporan:** *Dashboard personal pelanggan untuk memantau sesi aktif dan riwayat bermain PlayStation.*

### Gambar 4.22: Formulir Booking Rental Mandiri
* **URL:** `http://localhost:8000/pelanggan/booking/baru`
* **Elemen Kunci:** Pilihan unit konsol, pilihan paket sewa yang otomatis menyaring paket sesuai tipe konsol, pemilih tanggal & jam mulai bermain (*datetime-local picker*), kalkulasi estimasi waktu selesai, dan ringkasan biaya.
* **Keterangan Laporan:** *Formulir pemesanan sewa mandiri pelanggan dengan verifikasi otomatis ketersediaan jadwal.*

### Gambar 4.23: Halaman Rincian Booking Pelanggan & Petunjuk Kedatangan
* **URL:** `http://localhost:8000/pelanggan/booking/saya/4`
* **Elemen Kunci:** Kotak instruksi kedatangan (minimal 10 menit sebelum jam main), kode booking, rincian konsol & jadwal, tabel riwayat pembayaran kasir, dan tombol "Batalkan Booking".
* **Keterangan Laporan:** *Rincian reservasi pelanggan dilengkapi informasi waktu mulai dan tombol pembatalan mandiri.*

### Gambar 4.24: Modal Pembatalan Booking Mandiri
* **URL:** Buka detail booking $\rightarrow$ klik tombol *"Batalkan Booking"*
* **Elemen Kunci:** Modal Alpine.js dengan peringatan pembatalan, textarea wajib mengisi alasan pembatalan (minimal 5 karakter), dan tombol konfirmasi "Ya, Batalkan Booking".
* **Keterangan Laporan:** *Fitur pembatalan reservasi mandiri pelanggan yang secara otomatis mengembalikan unit konsol menjadi 'available'.*

### Gambar 4.25: Riwayat Sewa Saya (Data Isolation)
* **URL:** `http://localhost:8000/pelanggan/booking/saya`
* **Elemen Kunci:** 4 kartu metrik riwayat pribadi, kolom pencarian kode rental/nama konsol, filter status sewa, tabel riwayat yang HANYA menampilkan transaksi milik user bersangkutan (tidak ada data orang lain), dan tautan unduh struk PDF pribadi.
* **Keterangan Laporan:** *Halaman riwayat penyewaan pelanggan dengan penerapan isolasi data (*data isolation*) yang ketat.*

---

## BAGIAN 5: RESPON KEAMANAN & PENANGANAN KESALAHAN

### Gambar 4.26: Halaman Error 403 Akses Ditolak (Forbidden)
* **Cara Mengambil:** Login sebagai pelanggan, lalu buka URL admin: `http://localhost:8000/admin/users` atau `http://localhost:8000/admin/reports`.
* **Elemen Kunci:** Ikon gembok merah, judul "403 - Akses Ditolak (Forbidden)", pesan penjelasan bahwa pengguna tidak memiliki hak akses/izin, serta tombol kembali ke Dashboard.
* **Keterangan Laporan:** *Respons keamanan HTTP 403 Forbidden saat pengguna mencoba mengakses menu atau data di luar hak akses perannya.*

### Gambar 4.27: Halaman Error 404 Tidak Ditemukan (Not Found)
* **Cara Mengambil:** Buka URL sembarang: `http://localhost:8000/halaman-tidak-ada`.
* **Elemen Kunci:** Ikon peringatan kuning, kode "404", judul "Halaman Tidak Ditemukan", serta tombol navigasi kembali ke Beranda.
* **Keterangan Laporan:** *Halaman kustom 404 Not Found yang informatif dan ramah pengguna ketika rute atau ID data tidak ditemukan di sistem.*
