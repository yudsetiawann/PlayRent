# MATRIKS KELENGKAPAN FITUR PLAYRENT (Sistem Informasi Rental PlayStation)

Dokumen ini memantau secara ketat pemenuhan seluruh persyaratan fitur tugas akhir/UAS. Tidak ada fitur yang dianggap selesai tanpa pengujian, validasi, otorisasi, dan bukti verifikasi perintah.

---

## 1. Matriks Kelengkapan Fitur & CRUD

| No | Modul / Fitur | Create | Read (Daftar) | Read (Detail) | Update | Delete | Validasi (FormRequest) | Otorisasi (RBAC) | Pencarian (Search) | Paginasi | Feature Test | Status |
|:--:|:---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| 1 | **Autentikasi & Akun** (Login, Register, Logout, Reset Pass, Profil) | [x] | [x] | [x] | [x] | N/A* | [x] | [x] | N/A* | N/A* | [x] | `Selesai` |
| 2 | **Manajemen User** | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | `Selesai` |
| 3 | **Manajemen Role & Permission** | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | `Selesai` |
| 4 | **Master Unit / Konsol PS** | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | `Selesai` |
| 5 | **Master Paket / Tarif Rental** | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | `Selesai` |
| 6 | **Master Game** *(Opsional - Siap Diaktifkan)* | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] | `Belum` |
| 7 | **Data Pelanggan (Customer)** | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | `Selesai` |
| 8 | **Transaksi Rental (Walk-in & Booking)** | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | [x] | `Selesai` |
| 9 | **Alur Operasional Rental** (Mulai, Selesai, Perpanjang, Denda, Batal) | [x] | [x] | [x] | [x] | N/A* | [x] | [x] | [x] | [x] | [x] | `Selesai` |
| 10 | **Pembayaran & Struk PDF** | [x] | [x] | [x] | N/A* | N/A* | [x] | [x] | [x] | [x] | [x] | `Selesai` |
| 11 | **Portal Mandiri Pelanggan** (Katalog Unit, Tarif, Booking, Riwayat) | [x] | [x] | [x] | N/A* | [x] (Batal) | [x] | [x] | [x] | [x] | [x] | `Selesai` |
| 12 | **Dashboard per Role** (Admin, Kasir, Pelanggan) | N/A* | [x] | N/A* | N/A* | N/A* | N/A* | [x] | N/A* | N/A* | [x] | `Selesai` |
| 13 | **Laporan & Ekspor** (Filter Tanggal, PDF, Excel) | N/A* | [x] | [x] | N/A* | N/A* | [x] | [x] | [x] | [x] | [x] | `Selesai` |

*\*Keterangan N/A (Not Applicable):*
- *Autentikasi Delete:* Akun user dihapus melalui modul Manajemen User (bukan hapus mandiri di modul autentikasi).
- *Alur Operasional Delete:* Rental yang sudah berjalan tidak dihapus dari database, melainkan dibatalkan (`cancelled`) untuk menjaga integritas riwayat keuangan (audit trail).
- *Pembayaran Update/Delete:* Pembayaran yang sudah dicatat tidak dapat diubah/dihapus sembarangan demi kepatuhan akuntansi (pembatalan melalui pembatalan transaksi rental).
- *Dashboard & Laporan Create/Update/Delete:* Merupakan fitur pelaporan/agregasi analitik data, bukan entitas CRUD data baru.

---

## 2. Pelacakan Fase Pengerjaan

| Fase | Deskripsi Fase | Target Capaian | Status |
|:---:|:---|:---|:---:|
| **Fase 0** | Audit Kondisi Project (Read-only) | Pemetaan PHP, Node, Laravel 13, koneksi database MySQL, cek file `.env`, dependensi, dan git baseline. | **SELESAI** |
| **Fase 1** | Perencanaan Arsitektur & Desain | Dokumen ERD (tabel, relasi, index), matriks RBAC, daftar route, struktur folder, dan matriks kelengkapan. | **SELESAI** |
| **Fase 2** | Fondasi Aplikasi & Setup Paket | Setup paket (Breeze/UI, Spatie Permission, PDF), layout utama, Tailwind, RoleSeeder, akun demo 3 role, timezone & locale. | **SELESAI** |
| **Fase 3** | Autentikasi & Akun | Login, logout, registrasi pelanggan, reset password, edit profil & password, redirect sesuai role. | **SELESAI** |
| **Fase 4** | Otorisasi RBAC (User & Role) | CRUD user, CRUD role, assign permission per role via UI, middleware role/permission, custom 403 page. | **SELESAI** |
| **Fase 5** | Master Unit / Konsol PS | CRUD unit (kode, nama, tipe PS3/PS4/PS5, status, foto), validasi unik, filter, pencarian, paginasi. | **SELESAI** |
| **Fase 6** | Master Paket / Tarif Rental | CRUD paket (nama, durasi jam, tarif, denda keterlambatan per jam, tipe unit, status aktif). | **SELESAI** |
| **Fase 7** | Data Pelanggan (Customer) | CRUD pelanggan (walk-in kasir + relasi otomatis ke akun user online, auto-code, integrasi WhatsApp, proteksi RBAC). | **SELESAI** |
| **Fase 8** | Transaksi Rental (Bagian 1) | Walk-in kasir, booking awal, validasi pencegahan bentrok jadwal, perhitungan tarif dasar, update status unit. | **SELESAI** |
| **Fase 9** | Transaksi Rental (Bagian 2) | Operasional rental: mulai sewa, selesai sewa, perpanjang waktu, kalkulasi denda otomatis, pembatalan. | **SELESAI** |
| **Fase 10** | Pembayaran & Struk PDF | Pencatatan pembayaran multi-metode (tunai/transfer/QRIS), update status lunas, cetak/download struk PDF resmi. | **SELESAI** |
| **Fase 11** | Portal Mandiri Pelanggan | Katalog ketersediaan unit real-time, buat booking online, daftar sewa milik sendiri, batalkan booking pending. | **SELESAI** |
| **Fase 12** | Dashboard Multi-Role & Laporan | Widget ringkasan per role, laporan pendapatan harian/bulanan, filter rentang tanggal, ekspor PDF/Excel. | **SELESAI** |
| **Fase 13** | Pengerasan & Pengujian Komprehensif | Audit keamanan (CSRF, mass assignment, otorisasi 403), data seeder realistis, Feature Test alur bisnis. | **SELESAI** |
| **Fase 14** | Persiapan Deployment | Konfigurasi production `.env.example`, optimasi cache config/route/view, ekspor database `playrent.sql`, panduan hosting. | **SELESAI** |
| **Fase 15** | Dokumentasi & Panduan UAS | Kerangka dokumen Word, daftar screenshot terstruktur per role, panduan pengujian dosen penguji. | **SELESAI** |

---

## 3. Log Riwayat Commit Git

| Fase | Commit Hash | Pesan Commit | Tanggal |
|:---|:---|:---|:---|
| Baseline | `7d7c9e8` | `chore: initial fresh laravel 13 project skeleton` | 2026-11-30 |
| Fase 1 | `bd43737` | `docs: add erd, rbac matrix, routes spec, and progress tracker for phase 1` | 2026-11-30 |
| Fase 2 | `99dc189` | `feat(foundation): setup breeze blade, spatie permission, dompdf, role seeder with 3 demo accounts, and app layout` | 2026-11-30 |
| Fase 3 | `8858078` | `feat(auth): complete authentication flow, indonesian views, customer registration with auto-profile, and security tests` | 2026-11-30 |
| Fase 4 | `7497593` | `feat(rbac): implement full user management, dynamic role and permission management via web ui, route protection, and security tests` | 2026-11-30 |
| Fase 5 | `0883dd7` | `feat(units): implement master playstation units with full crud, photo uploads, quick status updates, layered authorization, and tests` | 2026-11-30 |
| Fase 6 | `362113f` | `feat(packages): implement master rental packages with full crud, hourly rates, overdue penalty, rbac authorization, and tests` | 2026-11-30 |
| Fase 7 | `5ea6692` | `feat(customers): implement customer management with walk-in registration, auto-code, rbac protection, and tests` | 2026-11-30 |
| Fase 8 | `c47b376` | `feat(rentals): implement walk-in rental, schedule collision prevention, tarif calculation, unit status sync, and tests` | 2026-11-30 |
| Fase 9 | `ac3ddae` | `feat(rental-operations): implement session start, finish with overdue penalty, extend with conflict check, and cancel` | 2026-11-30 |
| Fase 10 | `e93cebd` | `feat(payments): implement cashier payment processing, multi-method tender, and pdf receipt generation` | 2026-11-30 |
| Fase 11 | `5712ee8` | `feat(customer-portal): implement public catalog, self-booking, personal rental history, cancellation, and data isolation` | 2026-11-30 |
| Fase 12 | `480b27d` | `feat(dashboard-reports): implement multi-role dashboard for admin, cashier, customer, and full reports module with pdf and excel export` | 2026-11-30 |
| Fase 13 | `2c368cc` | `feat(security-hardening): implement realistic seeders, custom error views, mass assignment audit, and edge case feature tests` | 2026-11-30 |
| Fase 14 | `1b15f8a` | `feat(deployment): add production env templates, database sql dump, deployment guide, and cache optimization` | 2026-11-30 |
| Fase 15 | `71a768b` | `docs: finalize academic report framework, screenshot guide, live demo cheatsheet, and complete project milestones` | 2026-11-30 |
