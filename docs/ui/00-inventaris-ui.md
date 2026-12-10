# Inventaris UI & Baseline — PlayRent (FASE 0)

- **Tanggal Baseline**: 2026-12-10
- **Baseline Tes (SQLite)**: `php artisan test` → **237 passed, 0 failed (1817 assertions)**
- **Konfigurasi Asset & CSS**:
  - Tailwind CSS v3 (`tailwind.config.js`) dengan plugin `@tailwindcss/forms`
  - Vite (`vite.config.js`, `laravel-vite-plugin`) dengan entry point `resources/css/app.css` dan `resources/js/app.js`
  - JS Framework: Alpine.js (`^3.4.2`)

## Inventaris View (`resources/views`)

| File View | Layout | Peran | Komponen Utama yang Dipakai |
|---|---|---|---|
| `welcome.blade.php` | standalone | Publik (Tamu) | `x-application-logo`, inline SVG |
| `catalog/units.blade.php` | `layouts/app` | Publik & Pelanggan | `x-app-layout`, kartu unit |
| `catalog/packages.blade.php` | `layouts/app` | Publik & Pelanggan | `x-app-layout`, kartu paket |
| `auth/login.blade.php` | `layouts/guest` | Tamu | `x-guest-layout`, `x-auth-session-status`, `x-input-label`, `x-text-input`, `x-input-error`, `x-primary-button` |
| `auth/register.blade.php` | `layouts/guest` | Tamu | `x-guest-layout`, `x-input-label`, `x-text-input`, `x-input-error`, `x-primary-button` |
| `auth/forgot-password.blade.php` | `layouts/guest` | Tamu | `x-guest-layout`, `x-auth-session-status`, `x-input-label`, `x-text-input`, `x-input-error`, `x-primary-button` |
| `auth/reset-password.blade.php` | `layouts/guest` | Tamu | `x-guest-layout`, `x-input-label`, `x-text-input`, `x-input-error`, `x-primary-button` |
| `auth/confirm-password.blade.php` | `layouts/guest` | Auth | `x-guest-layout`, `x-input-label`, `x-text-input`, `x-input-error`, `x-primary-button` |
| `auth/verify-email.blade.php` | `layouts/guest` | Auth | `x-guest-layout`, `x-primary-button` |
| `dashboard.blade.php` | `layouts/app` | Fallback | `x-app-layout` |
| `dashboard/customer.blade.php` | `layouts/app` | Pelanggan | `x-app-layout`, `x-alert` |
| `dashboard/cashier.blade.php` | `layouts/app` | Kasir | `x-app-layout`, `x-alert` |
| `dashboard/admin.blade.php` | `layouts/app` | Admin | `x-app-layout`, `x-alert` |
| `customer/bookings/create.blade.php` | `layouts/app` | Pelanggan | `x-app-layout`, `x-input-error`, `x-primary-button` |
| `customer/bookings/index.blade.php` | `layouts/app` | Pelanggan | `x-app-layout`, `x-alert` |
| `customer/bookings/show.blade.php` | `layouts/app` | Pelanggan | `x-app-layout`, `x-alert`, `x-modal` (`modal-cancel-booking`) |
| `rentals/index.blade.php` | `layouts/app` | Admin, Kasir | `x-app-layout`, `x-alert` |
| `rentals/create.blade.php` | `layouts/app` | Admin, Kasir | `x-app-layout`, `x-input-error`, `x-primary-button` |
| `rentals/edit.blade.php` | `layouts/app` | Admin, Kasir | `x-app-layout` |
| `rentals/show.blade.php` | `layouts/app` | Admin, Kasir | `x-app-layout`, `x-alert`, `x-modal` (start/finish/extend/cancel/refund) |
| `payments/create.blade.php` | `layouts/app` | Admin, Kasir | `x-app-layout`, `x-input-error`, `x-primary-button` |
| `units/index.blade.php`, `create`, `edit`, `show` | `layouts/app` | Admin, Kasir | `x-app-layout`, `x-alert`, `x-modal` |
| `packages/index.blade.php`, `create`, `edit`, `show` | `layouts/app` | Admin, Kasir | `x-app-layout`, `x-alert`, `x-modal` |
| `customers/index.blade.php`, `create`, `edit`, `show` | `layouts/app` | Admin, Kasir | `x-app-layout`, `x-alert`, `x-modal` |
| `admin/users/index.blade.php`, `create`, `edit`, `show` | `layouts/app` | Admin | `x-app-layout`, `x-alert`, `x-modal` |
| `admin/roles/index.blade.php`, `create`, `edit`, `show` | `layouts/app` | Admin | `x-app-layout`, `x-alert`, `x-modal` |
| `admin/reports/index.blade.php` | `layouts/app` | Admin | `x-app-layout` |
| `admin/reports/pdf.blade.php` | standalone | Admin (DomPDF) | HTML/CSS cetak |
| `receipts/pdf_receipt.blade.php` | standalone | Semua (DomPDF) | HTML/CSS cetak 80mm (TIDAK dirombak) |
| `profile/edit.blade.php` + `partials/*` | `layouts/app` | Semua Auth | `x-app-layout`, `x-modal`, form input |
| `errors/403.blade.php`, `404.blade.php`, `500.blade.php` | standalone | Semua | HTML/CSS error |

## Komponen Lama (`resources/views/components/`)
`alert`, `application-logo`, `auth-session-status`, `danger-button`, `dropdown-link`, `dropdown`, `game-backdrop`, `input-error`, `input-label`, `mascot`, `modal`, `nav-dropdown-link`, `nav-dropdown`, `nav-link`, `primary-button`, `responsive-nav-link`, `secondary-button`, `text-input`.

## Layout Lama (`resources/views/layouts/`)
- `app.blade.php` + `navigation.blade.php` (dipakai bersama oleh pelanggan, kasir, admin, dan katalog publik)
- `guest.blade.php` (dipakai halaman auth)
