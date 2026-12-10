# Fase 0 — Inventarisasi Lengkap Aplikasi PlayRent

Dokumen ini menjadi dasar cakupan audit QA: setiap route, tabel/kolom/enum, role, halaman, form, dan tombol di bawah ini wajib terhubung ke minimal satu pengujian pada Fase 1–9.

---

## 1. Ringkasan Arsitektur & File Proyek

- **Framework**: Laravel `^13.17`, PHP `8.4.28` (`require: ^8.3`), `spatie/laravel-permission: ^8.5`, `barryvdh/laravel-dompdf: ^3.1`, `laravel/breeze: ^2.4`, `laravel/boost: ^2.10`.
- **Konfigurasi Zona Waktu (`config/app.php:68`)**: `env('APP_TIMEZONE', 'Asia/Jakarta')`, Locale `id`, Faker `id_ID`.
- **Middleware Alias (`bootstrap/app.php:18-22`)**: `role`, `permission`, `role_or_permission` (Spatie).
- **Service**: `app/Services/RentalScheduleService.php` (deteksi bentrok jadwal `hasCollision`, `findConflictingRental`).
- **Policy**: `app/Policies/RentalPolicy.php` (`view`, `cancel`).
- **Scheduled Jobs / Console (`routes/console.php`)**: Hanya command bawaan `inspire` (`routes/console.php:6-8`). Tidak ada scheduler/cron otomatis untuk transaksi rental.

---

## 2. Daftar Lengkap Route (84 Route dari `php artisan route:list --json`)

### A. Publik & Kesehatan Sistem
| # | Method | URI | Name | Action | Middleware | Target Pengujian |
|---|---|---|---|---|---|---|
| 1 | `GET\|HEAD` | `/` | `-` | `Closure` (`welcome`) | `web` | F2, F9 |
| 2 | `GET\|HEAD` | `/katalog/unit` | `catalog.units` | `CustomerPortalController@units` | `web` | F2, F9 |
| 3 | `GET\|HEAD` | `/katalog/paket` | `catalog.packages` | `CustomerPortalController@packages` | `web` | F2, F9 |
| 4 | `GET\|HEAD` | `/up` | `-` | `HealthCheck` | `-` | F1 |
| 5 | `POST` | `/_boost/browser-logs` | `boost.browser-logs` | `Closure` (Laravel Boost) | `-` | Catatan dev tool |
| 6 | `GET\|HEAD` | `/storage/{path}` | `storage.local` | `Closure` | `-` | F9 |
| 7 | `PUT` | `/storage/{path}` | `storage.local.upload` | `Closure` | `-` | F2 (cek keamanan/signed) |

### B. Autentikasi & Profil (`routes/auth.php` & `routes/web.php`)
| # | Method | URI | Name | Action | Middleware | Target Pengujian |
|---|---|---|---|---|---|---|
| 8 | `GET\|HEAD` | `/register` | `register` | `RegisteredUserController@create` | `web, guest` | F2 |
| 9 | `POST` | `/register` | `-` | `RegisteredUserController@store` | `web, guest` | F2 |
| 10 | `GET\|HEAD` | `/login` | `login` | `AuthenticatedSessionController@create` | `web, guest` | F2 |
| 11 | `POST` | `/login` | `-` | `AuthenticatedSessionController@store` | `web, guest` | F2 |
| 12 | `GET\|HEAD` | `/forgot-password` | `password.request` | `PasswordResetLinkController@create` | `web, guest` | F2 |
| 13 | `POST` | `/forgot-password` | `password.email` | `PasswordResetLinkController@store` | `web, guest` | F2 |
| 14 | `GET\|HEAD` | `/reset-password/{token}` | `password.reset` | `NewPasswordController@create` | `web, guest` | F2 |
| 15 | `POST` | `/reset-password` | `password.store` | `NewPasswordController@store` | `web, guest` | F2 |
| 16 | `GET\|HEAD` | `/verify-email` | `verification.notice` | `EmailVerificationPromptController` | `web, auth` | F2 |
| 17 | `GET\|HEAD` | `/verify-email/{id}/{hash}` | `verification.verify` | `VerifyEmailController` | `web, auth, signed, throttle:6,1` | F2 |
| 18 | `POST` | `/email/verification-notification` | `verification.send` | `EmailVerificationNotificationController@store` | `web, auth, throttle:6,1` | F2 |
| 19 | `GET\|HEAD` | `/confirm-password` | `password.confirm` | `ConfirmablePasswordController@show` | `web, auth` | F2 |
| 20 | `POST` | `/confirm-password` | `-` | `ConfirmablePasswordController@store` | `web, auth` | F2 |
| 21 | `PUT` | `/password` | `password.update` | `PasswordController@update` | `web, auth` | F2 |
| 22 | `POST` | `/logout` | `logout` | `AuthenticatedSessionController@destroy` | `web, auth` | F2 |
| 23 | `GET\|HEAD` | `/dashboard` | `dashboard` | `DashboardController@index` | `web, auth, verified` | F2, F7, F9 |
| 24 | `GET\|HEAD` | `/profile` | `profile.edit` | `ProfileController@edit` | `web, auth` | F2, F9 |
| 25 | `PATCH` | `/profile` | `profile.update` | `ProfileController@update` | `web, auth` | F2, F9 |
| 26 | `DELETE` | `/profile` | `profile.destroy` | `ProfileController@destroy` | `web, auth` | F2 |

### C. Master Data & Operasional Kasir/Admin (`middleware: web, auth, role:admin|kasir`)
| # | Method | URI | Name | Action | Middleware | Target Pengujian |
|---|---|---|---|---|---|---|
| 27 | `GET\|HEAD` | `/units` | `units.index` | `UnitController@index` | `web, auth, role:admin\|kasir` | F2, F3 |
| 28 | `GET\|HEAD` | `/units/create` | `units.create` | `UnitController@create` | `web, auth, role:admin\|kasir` | F2, F3 |
| 29 | `POST` | `/units` | `units.store` | `UnitController@store` | `web, auth, role:admin\|kasir` | F2, F3 |
| 30 | `GET\|HEAD` | `/units/{unit}` | `units.show` | `UnitController@show` | `web, auth, role:admin\|kasir` | F2, F3 |
| 31 | `GET\|HEAD` | `/units/{unit}/edit` | `units.edit` | `UnitController@edit` | `web, auth, role:admin\|kasir` | F2, F3 |
| 32 | `PUT\|PATCH` | `/units/{unit}` | `units.update` | `UnitController@update` | `web, auth, role:admin\|kasir` | F2, F3 |
| 33 | `DELETE` | `/units/{unit}` | `units.destroy` | `UnitController@destroy` | `web, auth, role:admin\|kasir` | F2, F3 |
| 34 | `PATCH` | `/units/{unit}/status` | `units.status.update` | `UnitStatusController@update` | `web, auth, role:admin\|kasir` | F2, F3 |
| 35 | `GET\|HEAD` | `/packages` | `packages.index` | `RentalPackageController@index` | `web, auth, role:admin\|kasir` | F2, F3 |
| 36 | `GET\|HEAD` | `/packages/create` | `packages.create` | `RentalPackageController@create` | `web, auth, role:admin\|kasir` | F2, F3 |
| 37 | `POST` | `/packages` | `packages.store` | `RentalPackageController@store` | `web, auth, role:admin\|kasir` | F2, F3 |
| 38 | `GET\|HEAD` | `/packages/{package}` | `packages.show` | `RentalPackageController@show` | `web, auth, role:admin\|kasir` | F2, F3 |
| 39 | `GET\|HEAD` | `/packages/{package}/edit` | `packages.edit` | `RentalPackageController@edit` | `web, auth, role:admin\|kasir` | F2, F3 |
| 40 | `PUT\|PATCH` | `/packages/{package}` | `packages.update` | `RentalPackageController@update` | `web, auth, role:admin\|kasir` | F2, F3 |
| 41 | `DELETE` | `/packages/{package}` | `packages.destroy` | `RentalPackageController@destroy` | `web, auth, role:admin\|kasir` | F2, F3 |
| 42 | `GET\|HEAD` | `/customers` | `customers.index` | `CustomerController@index` | `web, auth, role:admin\|kasir` | F2, F3 |
| 43 | `GET\|HEAD` | `/customers/create` | `customers.create` | `CustomerController@create` | `web, auth, role:admin\|kasir` | F2, F3 |
| 44 | `POST` | `/customers` | `customers.store` | `CustomerController@store` | `web, auth, role:admin\|kasir` | F2, F3 |
| 45 | `GET\|HEAD` | `/customers/{customer}` | `customers.show` | `CustomerController@show` | `web, auth, role:admin\|kasir` | F2, F3 |
| 46 | `GET\|HEAD` | `/customers/{customer}/edit` | `customers.edit` | `CustomerController@edit` | `web, auth, role:admin\|kasir` | F2, F3 |
| 47 | `PUT\|PATCH` | `/customers/{customer}` | `customers.update` | `CustomerController@update` | `web, auth, role:admin\|kasir` | F2, F3 |
| 48 | `DELETE` | `/customers/{customer}` | `customers.destroy` | `CustomerController@destroy` | `web, auth, role:admin\|kasir` | F2, F3 |
| 49 | `GET\|HEAD` | `/rentals` | `rentals.index` | `RentalController@index` | `web, auth, role:admin\|kasir` | F2, F4 |
| 50 | `GET\|HEAD` | `/rentals/create` | `rentals.create` | `RentalController@create` | `web, auth, role:admin\|kasir` | F2, F4 |
| 51 | `POST` | `/rentals` | `rentals.store` | `RentalController@store` | `web, auth, role:admin\|kasir` | F2, F4, F5 |
| 52 | `GET\|HEAD` | `/rentals/{rental}` | `rentals.show` | `RentalController@show` | `web, auth, role:admin\|kasir` | F2, F6 |
| 53 | `GET\|HEAD` | `/rentals/{rental}/edit` | `rentals.edit` | `RentalController@edit` | `web, auth, role:admin\|kasir` | F2, F4 |
| 54 | `PUT\|PATCH` | `/rentals/{rental}` | `rentals.update` | `RentalController@update` | `web, auth, role:admin\|kasir` | F2, F4 |
| 55 | `DELETE` | `/rentals/{rental}` | `rentals.destroy` | `RentalController@destroy` | `web, auth, role:admin\|kasir` | F2, F3 |
| 56 | `POST` | `/rentals/{rental}/start` | `rentals.start` | `RentalOperationController@start` | `web, auth, role:admin\|kasir` | F2, F5, F6 |
| 57 | `POST` | `/rentals/{rental}/finish` | `rentals.finish` | `RentalOperationController@finish` | `web, auth, role:admin\|kasir` | F2, F6, F8 |
| 58 | `POST` | `/rentals/{rental}/extend` | `rentals.extend` | `RentalOperationController@extend` | `web, auth, role:admin\|kasir` | F2, F5, F6, F8 |
| 59 | `POST` | `/rentals/{rental}/cancel` | `rentals.cancel` | `RentalOperationController@cancel` | `web, auth, role:admin\|kasir` | F2, F6 |
| 60 | `GET\|HEAD` | `/rentals/{rental}/pay` | `payments.create` | `PaymentController@create` | `web, auth, role:admin\|kasir` | F2, F8 |
| 61 | `POST` | `/rentals/{rental}/pay` | `payments.store` | `PaymentController@store` | `web, auth, role:admin\|kasir` | F2, F8 |

### D. Struk Pembayaran (`middleware: web, auth`)
| # | Method | URI | Name | Action | Middleware | Target Pengujian |
|---|---|---|---|---|---|---|
| 62 | `GET\|HEAD` | `/payments/{payment}/receipt` | `payments.receipt` | `PaymentController@receipt` | `web, auth` (otorisasi di controller/policy) | F2, F8 |

### E. Portal Mandiri Pelanggan (`middleware: web, auth, role:pelanggan`)
| # | Method | URI | Name | Action | Middleware | Target Pengujian |
|---|---|---|---|---|---|---|
| 63 | `GET\|HEAD` | `/pelanggan/booking/baru` | `customer.bookings.create` | `CustomerBookingController@create` | `web, auth, role:pelanggan` | F2, F4 |
| 64 | `POST` | `/pelanggan/booking` | `customer.bookings.store` | `CustomerBookingController@store` | `web, auth, role:pelanggan` | F2, F4, F5 |
| 65 | `GET\|HEAD` | `/pelanggan/riwayat-sewa` | `customer.bookings.index` | `CustomerBookingController@index` | `web, auth, role:pelanggan` | F2, F4 |
| 66 | `GET\|HEAD` | `/pelanggan/riwayat-sewa/{rental}` | `customer.bookings.show` | `CustomerBookingController@show` | `web, auth, role:pelanggan` | F2 |
| 67 | `POST` | `/pelanggan/riwayat-sewa/{rental}/batal` | `customer.bookings.cancel` | `CustomerBookingController@cancel` | `web, auth, role:pelanggan` | F2, F6 |

### F. Khusus Administrator (`middleware: web, auth, role:admin`)
| # | Method | URI | Name | Action | Middleware | Target Pengujian |
|---|---|---|---|---|---|---|
| 68 | `GET\|HEAD` | `/admin/users` | `admin.users.index` | `UserController@index` | `web, auth, role:admin` | F2, F3 |
| 69 | `GET\|HEAD` | `/admin/users/create` | `admin.users.create` | `UserController@create` | `web, auth, role:admin` | F2, F3 |
| 70 | `POST` | `/admin/users` | `admin.users.store` | `UserController@store` | `web, auth, role:admin` | F2, F3 |
| 71 | `GET\|HEAD` | `/admin/users/{user}` | `admin.users.show` | `UserController@show` | `web, auth, role:admin` | F2, F3 |
| 72 | `GET\|HEAD` | `/admin/users/{user}/edit` | `admin.users.edit` | `UserController@edit` | `web, auth, role:admin` | F2, F3 |
| 73 | `PUT\|PATCH` | `/admin/users/{user}` | `admin.users.update` | `UserController@update` | `web, auth, role:admin` | F2, F3 |
| 74 | `DELETE` | `/admin/users/{user}` | `admin.users.destroy` | `UserController@destroy` | `web, auth, role:admin` | F2, F3 |
| 75 | `GET\|HEAD` | `/admin/roles` | `admin.roles.index` | `RoleController@index` | `web, auth, role:admin` | F2, F3 |
| 76 | `GET\|HEAD` | `/admin/roles/create` | `admin.roles.create` | `RoleController@create` | `web, auth, role:admin` | F2, F3 |
| 77 | `POST` | `/admin/roles` | `admin.roles.store` | `RoleController@store` | `web, auth, role:admin` | F2, F3 |
| 78 | `GET\|HEAD` | `/admin/roles/{role}` | `admin.roles.show` | `RoleController@show` | `web, auth, role:admin` | F2, F3 |
| 79 | `GET\|HEAD` | `/admin/roles/{role}/edit` | `admin.roles.edit` | `RoleController@edit` | `web, auth, role:admin` | F2, F3 |
| 80 | `PUT\|PATCH` | `/admin/roles/{role}` | `admin.roles.update` | `RoleController@update` | `web, auth, role:admin` | F2, F3 |
| 81 | `DELETE` | `/admin/roles/{role}` | `admin.roles.destroy` | `RoleController@destroy` | `web, auth, role:admin` | F2, F3 |
| 82 | `GET\|HEAD` | `/admin/reports` | `admin.reports.index` | `ReportController@index` | `web, auth, role:admin` | F2, F9 |
| 83 | `GET\|HEAD` | `/admin/reports/pdf` | `admin.reports.pdf` | `ReportController@exportPdf` | `web, auth, role:admin` | F2, F9 |
| 84 | `GET\|HEAD` | `/admin/reports/excel` | `admin.reports.excel` | `ReportController@exportExcel` | `web, auth, role:admin` | F2, F9 |

---

## 3. Skema Database, Kolom, Relasi, & Enum Status

### A. `users` (`0001_01_01_000000_create_users_table.php`)
- Kolom: `id` (PK), `name` (string), `email` (string unique), `phone` (string 30 nullable), `email_verified_at` (timestamp nullable), `password` (string), `avatar` (string nullable), `is_active` (boolean default true), `remember_token`, `timestamps`.
- Relasi: `hasOne(Customer::class)`, Spatie `HasRoles`.
- Tabel pendamping: `password_reset_tokens`, `sessions`.

### B. Tabel RBAC Spatie (`2026_11_29_231302_create_permission_tables.php`)
- `permissions`, `roles`, `model_has_permissions`, `model_has_roles`, `role_has_permissions`.

### C. `customers` (`2026_11_30_061938_create_customers_table.php`)
- Kolom: `id` (PK), `user_id` (FK -> `users.id` nullable unique `nullOnDelete`), `code` (string 50 unique), `name` (string), `phone` (string 30), `identity_number` (string 50 nullable), `identity_type` (**enum**: `ktp`, `sim`, `kartu_pelajar`, `lainnya`, default `ktp`), `address` (text nullable), `notes` (text nullable), `timestamps`.
- Relasi: `belongsTo(User::class)`, `hasMany(Rental::class)`.

### D. `units` (`2026_11_30_063513_create_units_table.php`)
- Kolom: `id` (PK), `code` (string 50 unique), `name` (string), `type` (**enum**: `PS3`, `PS4`, `PS5`), `serial_number` (string 100 nullable), `status` (**enum**: `available`, `in_use`, `booked`, `maintenance`, default `available`), `photo` (string 255 nullable), `description` (text nullable), `timestamps`.
- Index: `idx_units_type_status(type, status)`.
- Relasi: `hasMany(Rental::class)`.

### E. `rental_packages` (`2026_11_30_064125_create_rental_packages_table.php`)
- Kolom: `id` (PK), `name` (string), `console_type` (**enum**: `PS3`, `PS4`, `PS5`, `all`, default `all`), `duration_hours` (unsignedSmallInteger default 1), `price` (decimal 12,2 default 0.00), `hourly_overdue_penalty` (decimal 12,2 default 0.00), `description` (text nullable), `is_active` (boolean default true), `timestamps`.
- Index: `idx_packages_active_type(is_active, console_type)`.
- Relasi: `hasMany(Rental::class, 'package_id')`.

### F. `rentals` (`2026_11_30_065500_create_rentals_table.php`)
- Kolom: `id` (PK), `rental_code` (string 50 unique), `customer_id` (FK -> `customers.id` `restrictOnDelete`), `unit_id` (FK -> `units.id` `restrictOnDelete`), `package_id` (FK -> `rental_packages.id` `restrictOnDelete`), `cashier_id` (FK -> `users.id` nullable `nullOnDelete`), `rental_type` (**enum**: `walk_in`, `booking`, default `walk_in`), `start_time` (dateTime), `planned_end_time` (dateTime), `actual_end_time` (dateTime nullable), `package_price` (decimal 12,2), `additional_hours` (unsignedSmallInteger default 0), `additional_fee` (decimal 12,2), `overdue_minutes` (unsignedInteger default 0), `penalty_fee` (decimal 12,2), `discount` (decimal 12,2), `total_amount` (decimal 12,2), `status` (**enum**: `booked`, `in_progress`, `completed`, `cancelled`, default `booked`), `payment_status` (**enum**: `unpaid`, `partially_paid`, `paid`, default `unpaid`), `cancellation_reason` (text nullable), `notes` (text nullable), `timestamps`.
- Index: `idx_rentals_schedule_conflict`, `idx_rentals_customer`, `idx_rentals_status_payment`, `idx_rentals_start_time`.
- Relasi: `belongsTo(Customer)`, `belongsTo(Unit)`, `belongsTo(RentalPackage)`, `belongsTo(User, 'cashier_id')`, `hasMany(Payment)`.

### G. `payments` (`2026_11_30_072000_create_payments_table.php`)
- Kolom: `id` (PK), `payment_code` (string 50 unique), `rental_id` (FK -> `rentals.id` `cascadeOnDelete`), `cashier_id` (FK -> `users.id` nullable `nullOnDelete`), `amount` (decimal 12,2), `cash_tendered` (decimal 12,2 nullable), `cash_change` (decimal 12,2 nullable), `payment_method` (**enum**: `cash`, `transfer`, `qris`, default `cash`), `payment_date` (dateTime), `reference_number` (string 100 nullable), `notes` (text nullable), `timestamps`.
- Index: `idx_payments_rental`, `idx_payments_date`.
- Relasi: `belongsTo(Rental)`, `belongsTo(User, 'cashier_id')`.

---

## 4. Role, Permissions, & Akun Demo (`RoleSeeder.php`)

1. **`admin`** (Akun: `admin@playrent.test` / `password`): Memiliki seluruh 36 permission (`users.*`, `roles.*`, `permissions.manage`, `units.*`, `packages.*`, `games.*`, `customers.*`, `rentals.*`, `payments.*`, `dashboard.admin`, `dashboard.cashier`, `dashboard.customer`, `reports.*`).
2. **`kasir`** (Akun: `kasir@playrent.test` / `password`): Memiliki 17 permission (`units.view`, `units.status.update`, `packages.view`, `games.view`, `customers.view/create/edit`, `rentals.view/create/start/finish/extend/cancel`, `payments.view/create/receipt`, `dashboard.cashier`).
3. **`pelanggan`** (Akun: `pelanggan@playrent.test` / `password`, terhubung ke record `Customer`): Memiliki 5 permission (`rentals.view`, `rentals.create`, `rentals.cancel`, `payments.receipt`, `dashboard.customer`).

---

## 5. Inventaris Halaman, Form, & Tombol Aksi UI (`resources/views`)

- **Publik & Auth**: `welcome.blade.php` (link Katalog Unit, Paket, Login, Register, Dashboard), `catalog/units.blade.php`, `catalog/packages.blade.php`, `auth/{login,register,forgot-password,reset-password,verify-email,confirm-password}.blade.php`.
- **Dashboard & Profil**: `dashboard/{admin,cashier,customer}.blade.php`, `dashboard.blade.php`, `profile/edit.blade.php` (+ partials update info, update password, delete account).
- **Navigasi (`layouts/navigation.blade.php`)**: Menu adaptif per role (`Dashboard`, `Transaksi Rental`, dropdown `Data Master` [Unit Konsol, Paket Tarif, Pelanggan], `Laporan`, dropdown `Pengaturan` [Manajemen User, Role & Hak Akses], menu pelanggan [Katalog, Booking Rental, Riwayat Sewa Saya], tombol Logout).
- **Unit Konsol (`units/*`)**: `index` (filter/search, tombol Tambah Unit, tombol Ubah Status cepat `units.status.update`, Lihat, Edit, Hapus), `create` (`units.store`), `edit` (`units.update`), `show` (status quick update, tombol Edit).
- **Paket Tarif (`packages/*`)**: `index` (filter/search, Tambah, Lihat, Edit, Hapus), `create` (`packages.store`), `edit` (`packages.update`), `show`.
- **Pelanggan (`customers/*`)**: `index` (filter/search, Tambah, Lihat, Edit, Hapus), `create` (`customers.store`), `edit` (`customers.update`), `show`.
- **Transaksi Rental (`rentals/*`)**: `index` (filter/search, Tambah Transaksi, Lihat Detail, Edit, Bayar Kasir `payments.create`, Cetak Struk `payments.receipt`, Hapus `rentals.destroy`), `create` (`rentals.store` walk-in/booking kasir), `edit` (`rentals.update`), `show` (tombol/modal `rentals.start`, `rentals.finish`, `rentals.extend`, `rentals.cancel`, `payments.create`, `payments.receipt`, `rentals.edit`, `rentals.destroy`).
- **Pembayaran & Struk (`payments/create.blade.php`, `receipts/pdf_receipt.blade.php`)**: Form `payments.store` (nominal, metode cash/transfer/qris, cash_tendered, reference_number), output PDF 80mm.
- **Portal Pelanggan (`customer/bookings/*`)**: `create` (`customer.bookings.store`), `index` (daftar riwayat sewa milik sendiri), `show` (detail + tombol Batal `customer.bookings.cancel` + Cetak Struk `payments.receipt`).
- **Admin (`admin/users/*`, `admin/roles/*`, `admin/reports/*`)**: CRUD User (`admin.users.*`), CRUD Role (`admin.roles.*`), Laporan Keuangan (`admin.reports.index` filter GET, `admin.reports.pdf`, `admin.reports.excel`).
