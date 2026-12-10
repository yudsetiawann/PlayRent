# Struktur Database PlayRent

Dokumen ini menjelaskan seluruh tabel, kolom, tipe data, *enum*, indeks, dan relasi pada skema database terbaru aplikasi **PlayRent** (termasuk kolom hasil perbaikan: `started_at`, *snapshot* tarif, dukungan *refund*, dan `rental_status_logs`).

---

## 1. `users`
- `id` (`bigint unsigned`, PK)
- `name` (`varchar(255)`)
- `email` (`varchar(255)`, unique)
- `phone` (`varchar(30)`, nullable)
- `email_verified_at` (`timestamp`, nullable)
- `password` (`varchar(255)`)
- `avatar` (`varchar(255)`, nullable)
- `is_active` (`tinyint(1)`, default `1`)
- `remember_token` (`varchar(100)`, nullable)
- `created_at`, `updated_at` (`timestamp`, nullable)
- **Relasi**: `hasOne(Customer::class)`, Spatie `HasRoles` (`model_has_roles`, `model_has_permissions`).

## 2. Tabel RBAC Spatie (`roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`)
- Menyimpan 3 role utama (`admin`, `kasir`, `pelanggan`) dan 36 permission granular.

## 3. `customers`
- `id` (`bigint unsigned`, PK)
- `user_id` (`bigint unsigned`, nullable, unique, FK -> `users.id` `ON DELETE SET NULL`)
- `code` (`varchar(50)`, unique, format `CUST-YYYYMM-XXXX`)
- `name` (`varchar(255)`)
- `phone` (`varchar(30)`)
- `identity_number` (`varchar(50)`, nullable)
- `identity_type` (`enum('ktp','sim','kartu_pelajar','lainnya')`, default `'ktp'`)
- `address`, `notes` (`text`, nullable)
- `created_at`, `updated_at` (`timestamp`, nullable)
- **Relasi**: `belongsTo(User::class)`, `hasMany(Rental::class)`.

## 4. `units`
- `id` (`bigint unsigned`, PK)
- `code` (`varchar(50)`, unique)
- `name` (`varchar(255)`)
- `type` (`enum('PS3','PS4','PS5')`)
- `serial_number` (`varchar(100)`, nullable)
- `status` (`enum('available','in_use','booked','maintenance')`, default `'available'`)
- `photo` (`varchar(255)`, nullable)
- `description` (`text`, nullable)
- `created_at`, `updated_at` (`timestamp`, nullable)
- **Indeks**: `idx_units_type_status(type, status)`.
- **Relasi**: `hasMany(Rental::class)`.

## 5. `rental_packages`
- `id` (`bigint unsigned`, PK)
- `name` (`varchar(255)`)
- `console_type` (`enum('PS3','PS4','PS5','all')`, default `'all'`)
- `duration_hours` (`smallint unsigned`, default `1`)
- `price` (`decimal(12,2)`, default `0.00`)
- `hourly_overdue_penalty` (`decimal(12,2)`, default `0.00`)
- `description` (`text`, nullable)
- `is_active` (`tinyint(1)`, default `1`)
- `created_at`, `updated_at` (`timestamp`, nullable)
- **Indeks**: `idx_packages_active_type(is_active, console_type)`.
- **Relasi**: `hasMany(Rental::class, 'package_id')`.

## 6. `rentals`
- `id` (`bigint unsigned`, PK)
- `rental_code` (`varchar(50)`, unique, format `TRX-YYYYMMDD-XXXX`)
- `customer_id` (`bigint unsigned`, FK -> `customers.id` `ON DELETE RESTRICT`)
- `unit_id` (`bigint unsigned`, FK -> `units.id` `ON DELETE RESTRICT`)
- `package_id` (`bigint unsigned`, FK -> `rental_packages.id` `ON DELETE RESTRICT`)
- `cashier_id` (`bigint unsigned`, nullable, FK -> `users.id` `ON DELETE SET NULL`)
- `rental_type` (`enum('walk_in','booking')`, default `'walk_in'`)
- `start_time` (`datetime`) — waktu mulai jadwal
- `started_at` (`datetime`, nullable) — waktu mulai bermain aktual (K1)
- `planned_end_time` (`datetime`)
- `actual_end_time` (`datetime`, nullable)
- `package_price` (`decimal(12,2)`, default `0.00`) — *snapshot* harga paket
- `package_duration_hours` (`smallint unsigned`, nullable) — *snapshot* durasi paket (F9-01)
- `hourly_overdue_penalty` (`decimal(12,2)`, nullable) — *snapshot* tarif denda/jam (F9-01)
- `additional_hours` (`smallint unsigned`, default `0`)
- `additional_fee` (`decimal(12,2)`, default `0.00`)
- `overdue_minutes` (`int unsigned`, default `0`)
- `penalty_fee` (`decimal(12,2)`, default `0.00`)
- `discount` (`decimal(12,2)`, default `0.00`)
- `total_amount` (`decimal(12,2)`, default `0.00`)
- `status` (`enum('booked','in_progress','completed','cancelled')`, default `'booked'`)
- `payment_status` (`enum('unpaid','partially_paid','paid','refunded')`, default `'unpaid'`)
- `cancellation_reason`, `notes` (`text`, nullable)
- `created_at`, `updated_at` (`timestamp`, nullable)
- **Indeks**: `idx_rentals_schedule_conflict`, `idx_rentals_customer`, `idx_rentals_status_payment`, `idx_rentals_start_time`.
- **Relasi**: `belongsTo(Customer)`, `belongsTo(Unit)`, `belongsTo(RentalPackage)`, `belongsTo(User, 'cashier_id')`, `hasMany(Payment)`, `hasMany(RentalStatusLog)`.

## 7. `payments`
- `id` (`bigint unsigned`, PK)
- `payment_code` (`varchar(50)`, unique, format `PAY-YYYYMMDD-XXXX`)
- `type` (`enum('payment','refund')`, default `'payment'`)
- `rental_id` (`bigint unsigned`, FK -> `rentals.id` `ON DELETE CASCADE`)
- `cashier_id` (`bigint unsigned`, nullable, FK -> `users.id` `ON DELETE SET NULL`)
- `amount` (`decimal(12,2)`, default `0.00`)
- `cash_tendered`, `cash_change` (`decimal(12,2)`, nullable)
- `payment_method` (`enum('cash','transfer','qris')`, default `'cash'`)
- `payment_date` (`datetime`)
- `reference_number` (`varchar(100)`, nullable)
- `notes`, `refund_reason` (`text`, nullable)
- `created_at`, `updated_at` (`timestamp`, nullable)
- **Indeks**: `idx_payments_rental`, `idx_payments_date`.

## 8. `rental_status_logs`
- `id` (`bigint unsigned`, PK)
- `rental_id` (`bigint unsigned`, FK -> `rentals.id` `ON DELETE CASCADE`)
- `from_status` (`varchar(30)`, nullable)
- `to_status` (`varchar(30)`)
- `user_id` (`bigint unsigned`, nullable, FK -> `users.id` `ON DELETE SET NULL`) — `null` untuk aksi otomatis sistem/scheduler
- `reason` (`text`, nullable)
- `created_at` (`timestamp`)
- **Indeks**: `idx_rental_status_logs_rental(rental_id, created_at)`.
