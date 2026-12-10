# Laporan Penyusunan Dokumentasi & Deliverable UAS — PlayRent

- **Tanggal**: 10 Desember 2026
- **Mahasiswa**: Muhammad Yudi Setiawan (`231011400213` / `07TPLP005`)
- **Mata Kuliah**: Pemrograman Web II — Universitas Pamulang (Teknik Informatika)
- **Dosen Pengampu**: Oktaviana Anugrah Ade Purnama, M.Kom.

---

## 1. Daftar File yang Dihasilkan

| Berkas | Lokasi | Ukuran | Keterangan |
|---|---|---|---|
| Dokumen Utama UAS (`.docx`) | [UAS_07TPLP005_231011400213_MUHAMMAD-YUDI-SETIAWAN.docx](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/deliverables/UAS_07TPLP005_231011400213_MUHAMMAD-YUDI-SETIAWAN.docx) | `6.846.127` bytes (`6,53 MB`) | 13 Heading 1, 36 Heading 2, 11 Heading 3, 22 tabel, 48 gambar/diagram |
| Ekspor Database Bersih (`.sql`) | [UAS_07TPLP005_231011400213_MUHAMMAD-YUDI-SETIAWAN.sql](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/deliverables/UAS_07TPLP005_231011400213_MUHAMMAD-YUDI-SETIAWAN.sql) | `44.576` bytes (`0,04 MB`) | Skema + data demo (`--no-create-db`), lolos uji impor ke DB kosong |
| Arsip Kode Sumber (`.zip`) | [UAS_07TPLP005_231011400213_MUHAMMAD-YUDI-SETIAWAN.zip](file:///c:/Users/Administrator/Documents/Project/Laravel%20Project/PlayRent/docs/deliverables/UAS_07TPLP005_231011400213_MUHAMMAD-YUDI-SETIAWAN.zip) | `25.867.588` bytes (`24,67 MB`) | 543 berkas tanpa `vendor/`, `node_modules/`, `.env`, `.git`; menyertakan `public/build` & `README-INSTALASI.md`; lolos uji ekstrak + `composer install` |
| Skrip Generator Dokumentasi | `docs/deliverables/build-doc/` | — | `extract_data.py`, `generate_diagrams.py`, `capture_screenshots.py`, `build_doc.py`, `verify_doc.py`, `make_zip.py`, `README.md` |
| Folder Screenshot & Diagram | `docs/deliverables/screenshots/` | — | Subfolder `00-diagrams`, `01-publik-auth`, `02-admin`, `03-kasir`, `04-pelanggan`, `05-crud-bukti`, `06-rbac-403` |

---

## 2. Tabel Pemenuhan Persyaratan Dosen

| Persyaratan Dosen | Status | Bukti pada Dokumen |
|---|---|---|
| 1. Minimal 3 CRUD pada 3 fitur | **Terpenuhi** (5 modul CRUD penuh: Unit Konsol, Paket Tarif, Pelanggan, User, Role) | BAB III Bagian Khusus Bukti CRUD (Tabel ringkasan CRUD, 16 screenshot bukti Create/Read/Update/Delete untuk Unit, Paket, dan Pelanggan) |
| 2. Minimal 3 role | **Terpenuhi** (`admin`, `kasir`, `pelanggan`) | BAB II.4 & BAB IV (Tabel daftar role & 39 permission dari `RoleSeeder`) |
| 3. Pengelolaan RBAC | **Terpenuhi** (UI Manajemen User, UI Manajemen Role & checklist permission, uji HTTP 403) | BAB IV (Matriks akses route dari `Phase2AuthAndRbacTest`, screenshot `/admin/users`, `/admin/roles`, edit permission, serta 2 bukti 403 Forbidden) |
| 4. Dokumentasi detail (deskripsi, fitur, screenshot, struktur DB) | **Terpenuhi** | BAB I–VIII, 4 diagram arsitektur/alur/status/ERD, kamus data 11 tabel domain dari `information_schema`, 44 screenshot aplikasi nyata (`1440x900` & `390x844`) |
| 5. Informasi hosting (URL) | **Placeholder `[ISI]` disiapkan** (sorot kuning) | Halaman Sampul, Lembar Ringkasan, BAB VII (Tabel Informasi Hosting) |
| 6. Informasi akun demo | **Terpenuhi** (seluruh 3 akun demo lolos verifikasi login Playwright) | BAB VII (Tabel Akun Demo: `admin@playrent.test`, `kasir@playrent.test`, `pelanggan@playrent.test` + panduan demo per peran) |

---

## 3. Daftar Placeholder & Catatan Keamanan untuk Diisi Manusia

1. **URL Hosting Aplikasi (`[ISI - URL HOSTING APLIKASI]`)**: Terdapat **4 kemunculan** bertanda sorot kuning di dokumen `.docx` (Halaman Sampul, Lembar Ringkasan UAS, dan BAB VII Tabel Informasi Hosting). Ganti seluruh placeholder tersebut dengan URL hosting produksi setelah aplikasi di-*deploy* (dan perbarui screenshot jika diperlukan dari URL hosting).
2. **Kata Sandi Akun Demo (`RoleSeeder.php`)**: Kata sandi default pada `RoleSeeder` saat ini adalah `'password'` (karena `DEMO_USER_PASSWORD` belum diset di `.env`). Kata sandi `'password'` tergolong lemah untuk lingkungan produksi; sebelum *deploy* ke hosting publik, disarankan mengisi `DEMO_USER_PASSWORD` pada `.env` dengan kata sandi demo yang lebih kuat lalu memperbarui Tabel Akun Demo di BAB VII.

---

## 4. Temuan Saat Pengambilan Screenshot & Verifikasi

- Seluruh 44 screenshot aplikasi (termasuk alur CRUD Create/Read/Update/Delete pada Unit, Paket, dan Pelanggan, cetak struk PDF 80mm, tampilan mobile `390x844`, serta penolakan akses `403 Forbidden`) berhasil diambil dari server lokal (`http://127.0.0.1:8000`) setelah `php artisan migrate:fresh --seed` tanpa error halaman (HTTP 500).
- Suite pengujian otomatis mutakhir dijalankan sebelum pembuatan dokumen: `php artisan test` (SQLite) lulus **247/247 tes** (2.002 assertions), suite MySQL (`phpunit.mysql.all.xml`) lulus **247/247 tes** (2.002 assertions), dan uji konkurensi paralel MySQL (`race-operations-check.php`) lulus **6/6 operasi** (`exit code 0`).
- Sesuai aturan, tidak ada perubahan apa pun yang dilakukan pada kode sumber aplikasi.

---

## 5. Hal yang Belum Terverifikasi

1. **Konversi `.docx` ke PDF / Rasterisasi Halaman**: LibreOffice (`soffice`) tidak terpasang pada mesin ini, dan otomasi Microsoft Word COM *headless* mengalami *hang* (kemungkinan menunggu dialog UI Office). Sebagai mitigasi, berkas `.docx` telah disisipkan `<w:updateFields w:val="true"/>` pada `word/settings.xml` dan diverifikasi melalui `verify_doc.py` (ukuran A4, margin 3 cm, lebar maksimum gambar `14,80 cm` dalam area konten `15,00 cm`, 0 kata `TODO`/`Lorem ipsum`). Saat dibuka pertama kali di Microsoft Word, pilih **Yes** (atau tekan `Ctrl+A` lalu `F9`) untuk memperbarui nomor halaman pada Daftar Isi, Daftar Gambar, dan Daftar Tabel.
2. **URL Hosting Produksi & Pengiriman Email SMTP Nyata**: Aplikasi baru diuji pada server lokal (`http://127.0.0.1:8000`) dengan `MAIL_MAILER=log`.
3. **Eksekusi Cron Produksi**: Command `rentals:cancel-no-shows` dan `units:sync-status` telah terdaftar di `routes/console.php`, namun eksekusi oleh *daemon* cron sistem operasi produksi hanya dapat diverifikasi setelah *deploy* ke server hosting.
