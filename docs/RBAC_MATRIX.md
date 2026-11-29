# MATRIKS OTORISASI & RBAC (Role-Based Access Control) — PLAYRENT

Dokumen ini mendefinisikan seluruh peran pengguna (*Role*), hak akses granuler (*Permissions*), pemetaan hak akses per peran, aturan pembatasan akses data (*data isolation*), serta mekanisme otorisasi berlapis (Route, Middleware, Policy, Controller, dan UI Blade).

---

## 1. Definisi Peran (Roles)

1. **Admin (Administrator)**
   * **Deskripsi:** Pengelola utama sistem dengan akses menyeluruh (*full access*).
   * **Tanggung Jawab:** Manajemen akun user, pengelolaan role & hak akses permission via antarmuka UI, master unit konsol, master paket/tarif, master game, pemantauan seluruh transaksi rental, pencatatan pembayaran, dan analisis laporan pendapatan keuangan serta ekspor file.
2. **Kasir (Cashier / Staff Front Office)**
   * **Deskripsi:** Petugas operasional rental di meja kasir.
   * **Tanggung Jawab:** Melayani pendaftaran pelanggan walk-in, membuat transaksi sewa walk-in, memproses jadwal rental (memulai sewa, menyelesaikan sewa, perpanjangan sewa, pembatalan), menghitung dan memungut pembayaran (termasuk denda keterlambatan), mencetak struk sewa, serta memperbarui status fisik unit (tersedia/perawatan).
   * **Batasan:** Dilarang keras mengakses manajemen pengguna, konfigurasi role/permission, modifikasi paket tarif, dan laporan keuangan manajerial.
3. **Pelanggan (Customer / User)**
   * **Deskripsi:** Pengguna umum/konsumen rental PlayStation.
   * **Tanggung Jawab:** Melihat katalog ketersediaan unit konsol dan daftar harga paket secara transparan, melakukan booking sewa unit secara online, melihat riwayat transaksi sewa miliknya sendiri, membatalkan booking miliknya yang belum berjalan, serta mengubah profil dan kata sandi akunnya sendiri.
   * **Batasan:** Hanya berhak mengakses data miliknya sendiri (*isolated data scope*). Mencoba melihat ID transaksi milik pelanggan lain akan diblokir dengan HTTP status `403 Forbidden`.

---

## 2. Matriks Hak Akses Granuler (Permissions Matrix)

| Modul | Permission Key | Admin | Kasir | Pelanggan | Keterangan Bisnis |
|:---|:---|:---:|:---:|:---:|:---|
| **User Management** | `users.view` | Ya | Tidak | Tidak | Melihat daftar & detail staf/user |
| | `users.create` | Ya | Tidak | Tidak | Menambah staf/user baru |
| | `users.edit` | Ya | Tidak | Tidak | Mengubah profil staf/user lain |
| | `users.delete` | Ya | Tidak | Tidak | Menghapus user non-aktif |
| **Role & Permission**| `roles.view` | Ya | Tidak | Tidak | Melihat daftar peran & hak akses |
| | `roles.create` | Ya | Tidak | Tidak | Menambah role kustom baru |
| | `roles.edit` | Ya | Tidak | Tidak | Mengubah nama role & deskripsi |
| | `roles.delete` | Ya | Tidak | Tidak | Menghapus role (selain default) |
| | `permissions.manage` | Ya | Tidak | Tidak | Mengatur checklist permission per role via UI |
| **Master Unit** | `units.view` | Ya | Ya | Ya* (Publik) | Melihat katalog unit konsol PS |
| | `units.create` | Ya | Tidak | Tidak | Menambah unit konsol baru |
| | `units.edit` | Ya | Tidak | Tidak | Mengubah data konsol (nama/foto/deskripsi) |
| | `units.delete` | Ya | Tidak | Tidak | Menghapus unit yang belum bertransaksi |
| | `units.status.update` | Ya | Ya | Tidak | Mengubah status manual (misal: Maintenance) |
| **Master Paket** | `packages.view` | Ya | Ya | Ya* (Publik) | Melihat daftar paket & tarif sewa |
| | `packages.create` | Ya | Tidak | Tidak | Menambah paket tarif sewa baru |
| | `packages.edit` | Ya | Tidak | Tidak | Mengubah harga/durasi/denda paket |
| | `packages.delete` | Ya | Tidak | Tidak | Menghapus/menonaktifkan paket |
| **Master Game** *(Opsional)* | `games.view` | Ya | Ya | Ya* (Publik) | Melihat daftar game terpasang |
| | `games.manage` | Ya | Tidak | Tidak | Menambah/mengedit/menghubungkan game ke unit |
| **Data Pelanggan** | `customers.view` | Ya | Ya | Khusus* (Milik Sendiri) | Melihat data pelanggan |
| | `customers.create` | Ya | Ya | Tidak (Registrasi Akun) | Mendaftarkan data pelanggan walk-in |
| | `customers.edit` | Ya | Ya | Khusus* (Profil Sendiri) | Mengubah data kontak pelanggan |
| | `customers.delete` | Ya | Tidak | Tidak | Menghapus profil pelanggan tanpa riwayat aktif |
| **Transaksi Rental** | `rentals.view` | Ya (Semua) | Ya (Semua) | Khusus* (Milik Sendiri) | Melihat daftar transaksi rental |
| | `rentals.create` | Ya | Ya | Khusus* (Booking Online) | Membuat transaksi rental / booking |
| | `rentals.start` | Ya | Ya | Tidak | Mengubah status dari booked ke in_progress |
| | `rentals.finish` | Ya | Ya | Tidak | Selesai sewa & hitung denda telat otomatis |
| | `rentals.extend` | Ya | Ya | Tidak | Menambah jam sewa yang sedang berjalan |
| | `rentals.cancel` | Ya | Ya | Khusus* (Booking Belum Mulai) | Membatalkan transaksi |
| | `rentals.delete` | Ya (Pending) | Tidak | Tidak | Menghapus draft transaksi keliru |
| **Pembayaran** | `payments.view` | Ya | Ya | Khusus* (Struk Sewa Sendiri) | Melihat daftar pembayaran |
| | `payments.create` | Ya | Ya | Tidak | Menerima & menginput pembayaran kasir |
| | `payments.receipt` | Ya | Ya | Ya (Struk Transaksi Sendiri) | Mengunduh/mencetak struk PDF resmi |
| **Dashboard** | `dashboard.admin` | Ya | Tidak | Tidak | Ringkasan statistik manajerial, omzet, chart |
| | `dashboard.cashier` | Tidak | Ya | Tidak | Ringkasan operasional unit & kas harian |
| | `dashboard.customer`| Tidak | Tidak | Ya | Ringkasan status sewa aktif & booking |
| **Laporan** | `reports.view` | Ya | Tidak | Tidak | Rekap pendapatan harian/bulanan |
| | `reports.export` | Ya | Tidak | Tidak | Ekspor laporan transaksi ke PDF / Excel |

---

## 3. Strategi Otorisasi Berlapis (Layered Authorization)

Sesuai aturan kerja, keamanan tidak boleh hanya menyembunyikan tombol di Blade view, tetapi wajib menerapkan otorisasi berlapis:

```
[Permintaan Masuk / HTTP Request]
               │
               ▼
   1. Route & Middleware Level (Spatie / Auth Middleware)
      -> Memeriksa status login dan permission dasar modul. Jika gagal -> 403 Forbidden.
               │
               ▼
   2. Controller / FormRequest Level (FormRequest::authorize())
      -> Memeriksa hak aksi spesifik sebelum validasi payload data.
               │
               ▼
   3. Policy / Model Ownership Level (Laravel Policy)
      -> Memeriksa hak kepemilikan data (Data Isolation).
      -> Misal: Pelanggan A TIDAK BISA mengakses /rentals/{id} milik Pelanggan B -> 403 Forbidden.
               │
               ▼
   4. View / Presentation Level (@can & @role Blade Directives)
      -> Menampilkan menu, badge, dan tombol aksi hanya jika user berhak.
```

---

## 4. Antarmuka Manajemen RBAC di Aplikasi (Fitur Khusus Admin)

Persyaratan tugas menetapkan bahwa pengelolaan RBAC **wajib dapat dikelola melalui antarmuka web** (bukan hanya hardcoded di database seeder):
* **Menu Role:** Halaman daftar peran (`/roles`), form tambah peran baru, dan tombol edit.
* **Pengaturan Permission per Role (`/roles/{role}/permissions`):** Form interaktif berisi tabel kelompok permission (User, Unit, Paket, Rental, Laporan) dengan *checkbox* yang dapat dicentang/dihapus oleh Admin dan disimpan secara dinamis ke tabel `role_has_permissions`.
* **Proteksi Akun Super Admin:** Role `admin` memiliki proteksi khusus di mana izin dasarnya tidak dapat dinonaktifkan secara tidak sengaja agar sistem tidak terkunci (*lockout protection*).
