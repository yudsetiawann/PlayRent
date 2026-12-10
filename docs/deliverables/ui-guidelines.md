# Panduan Desain & UI Guidelines — PlayRent

Dokumen ini merangkum sistem desain hibrida PlayRent (tema gelap bernuansa arcade untuk pelanggan/publik, dan tema terang yang bersih untuk staf kasir/admin).

## 1. Arah Desain & Sistem Tema Hibrida
- **Tema Gelap (`.theme-dark`)**: Digunakan pada halaman publik (`welcome`, katalog unit & paket), autentikasi (`login`, `register`, dll.), dan seluruh portal pelanggan (`dashboard`, `booking`, `riwayat`, `profil`). Mengusung nuansa arcade dengan latar `#0B0D17` dan gradien radial halus oranye/ungu.
- **Tema Terang (`:root`)**: Digunakan pada seluruh panel staf (`kasir` & `admin`: dashboard, transaksi rental, pembayaran, master unit/paket/pelanggan, user/role, laporan) dengan sidebar kiri di desktop dan drawer di mobile.
- **Aturan Hierarki**: Satu elemen utama per layar, kartu satu level (hindari kartu bersarang), target sentuh minimal 44px di mobile, dan fokus keyboard terlihat (`focus-visible` ring).

## 2. Palet Warna Semantik (Teruji WCAG 2.1 >= 4.5:1)
| Token | Tema Terang (`:root`) | Tema Gelap (`.theme-dark`) | Penggunaan |
|---|---|---|---|
| `--bg` (`bg-canvas`) | `#F6F4EF` | `#0B0D17` | Latar utama halaman |
| `--surface` (`bg-surface`) | `#FFFFFF` | `#141829` | Kartu utama, modal, sidebar |
| `--surface-2` (`bg-surface-2`) | `#FBF9F4` | `#1B2038` | Input, header tabel, chip |
| `--border` (`border-line`) | `#E7E2D7` | `#262B45` | Garis pemisah & border kartu |
| `--text` (`text-ink`) | `#14161F` | `#EDEEF5` | Teks utama |
| `--muted` (`text-muted`) | `#5E6273` | `#9AA0B8` | Label sekunder & keterangan |
| `--primary` (`bg-primary`) | `#D43816` (teks `#FFFFFF`) | `#FF5A36` (teks `#14161F`) | Aksi utama (CTA) |
| `--accent` (`bg-accent`) | `#5E3CE8` (teks `#FFFFFF`) | `#6542F5` (teks `#FFFFFF`) | Aksi sekunder & fokus aktif |

## 3. Tipografi (Bundel Lokal `@fontsource`, Tanpa CDN)
- **Display / Judul / Angka KPI**: `Space Grotesk` (`500`, `600`, `700`) — kelas `.font-display`, `.type-display`, `.type-h1`, `.type-h2`, `.type-h3`.
- **Teks Isi**: `Plus Jakarta Sans` (`400`, `500`, `600`, `700`).

## 4. Komponen Bersama (`resources/views/components/`)
- **Aksi & Kartu**: `x-button` (`primary`, `accent`, `secondary`, `ghost`, `danger`, `success`; ukuran `sm`/`md`/`lg`), `x-card` (`plain`/`raised`/`glow`).
- **Status Tunggal**: `x-badge` memetakan status unit (`available`, `in_use`, `booked`, `maintenance`), status transaksi (`booked`, `in_progress`, `completed`, `cancelled`, `overdue`, `refund`), dan status pembayaran (`unpaid`, `partially_paid`, `paid`, `refunded`) — selalu disertai ikon SVG dan label teks.
- **Formulir**: `x-input`, `x-select`, `x-textarea`, `x-label`, `x-input-error`, `x-choice-card`, `x-chip`, `x-segmented`, `x-datetime-field`.
- **Data & Umpan Balik**: `x-table` (otomatis berubah menjadi kartu bertumpuk di mobile), `x-stat-card`, `x-empty-state`, `x-page-header`, `x-pagination`, `x-timeline`, `x-stepper`, `x-modal`, `x-alert`, `x-toast`, `x-icon`.

## 5. Referensi Tangkapan Layar (Sebelum & Sesudah)
- Landing Publik: `docs/ui/after/01-welcome-1280.png` & `01-welcome-390.png`
- Login Split Panel: `docs/ui/after/02-login-1280.png` & `02-login-390.png`
- Katalog Unit & Paket: `docs/ui/after/03-catalog-units-1280.png`, `04-catalog-packages-1280.png`
- Booking Pelanggan 4-Langkah: `docs/ui/after/06-customer-booking-1280.png` & `06-customer-booking-390.png`
- Dashboard Kasir & Admin: `docs/ui/after/08-cashier-dashboard-1280.png`, `11-admin-dashboard-1280.png`
- Transaksi & Laporan: `docs/ui/after/09-rentals-index-1280.png`, `10-rentals-create-1280.png`, `12-admin-reports-1280.png`
