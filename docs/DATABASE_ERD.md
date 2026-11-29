# DESAIN BASIS DATA & ERD — PLAYRENT (Sistem Informasi Rental PlayStation)

Dokumen ini memuat spesifikasi lengkap arsitektur basis data, ERD (Entity Relationship Diagram), relasi antar-tabel, indeks performa, aturan integritas referensial (foreign keys), serta aturan logika bisnis krusial.

---

## 1. Diagram Relasi Entitas (Mermaid ERD)

```mermaid
erDiagram
    USERS ||--o| CUSTOMERS : "terhubung ke akun (opsional)"
    USERS ||--o{ RENTALS : "diproses oleh (kasir/admin)"
    USERS ||--o{ PAYMENTS : "diterima oleh (kasir)"
    
    CUSTOMERS ||--o{ RENTALS : "memiliki riwayat"
    UNITS ||--o{ RENTALS : "disewa pada"
    RENTAL_PACKAGES ||--o{ RENTALS : "menggunakan tarif"
    
    RENTALS ||--o{ PAYMENTS : "dibayar melalui"
    
    UNITS ||--o{ GAME_UNIT : "memiliki game"
    GAMES ||--o{ GAME_UNIT : "terpasang di"

    USERS {
        bigint id PK
        string name
        string email UK
        string phone "nullable"
        string password
        string avatar "nullable"
        boolean is_active
        string remember_token "nullable"
        datetime created_at
        datetime updated_at
    }

    CUSTOMERS {
        bigint id PK
        bigint user_id FK "nullable, unique"
        string code UK "CUST-YYYYMM-XXXX"
        string name
        string phone
        string identity_number "nullable"
        string identity_type "ktp, sim, kartu_pelajar, lainnya"
        text address "nullable"
        text notes "nullable"
        datetime created_at
        datetime updated_at
    }

    UNITS {
        bigint id PK
        string code UK "PS5-01, PS4-02"
        string name
        string type "PS3, PS4, PS5"
        string serial_number "nullable"
        string status "available, in_use, booked, maintenance"
        string photo "nullable"
        text description "nullable"
        datetime created_at
        datetime updated_at
    }

    RENTAL_PACKAGES {
        bigint id PK
        string name "Paket Reguler 1 Jam PS5"
        string console_type "PS3, PS4, PS5, all"
        unsigned_int duration_hours "1, 3, 5, dll."
        decimal price "Tarif paket"
        decimal hourly_overdue_penalty "Denda per jam"
        text description "nullable"
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    GAMES {
        bigint id PK
        string title
        string genre
        string console_type "PS3, PS4, PS5, all"
        string publisher "nullable"
        int release_year "nullable"
        string cover_image "nullable"
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    GAME_UNIT {
        bigint id PK
        bigint game_id FK
        bigint unit_id FK
        datetime created_at
        datetime updated_at
    }

    RENTALS {
        bigint id PK
        string rental_code UK "TRX-YYYYMMDD-XXXX"
        bigint customer_id FK
        bigint unit_id FK
        bigint package_id FK
        bigint cashier_id FK "nullable"
        string rental_type "walk_in, booking"
        datetime start_time
        datetime planned_end_time
        datetime actual_end_time "nullable"
        decimal package_price
        unsigned_int additional_hours
        decimal additional_fee
        unsigned_int overdue_minutes
        decimal penalty_fee
        decimal discount
        decimal total_amount
        string status "booked, in_progress, completed, cancelled"
        string payment_status "unpaid, partially_paid, paid"
        text cancellation_reason "nullable"
        text notes "nullable"
        datetime created_at
        datetime updated_at
    }

    PAYMENTS {
        bigint id PK
        string payment_code UK "PAY-YYYYMMDD-XXXX"
        bigint rental_id FK
        bigint cashier_id FK "nullable"
        decimal amount
        string payment_method "cash, transfer, qris"
        datetime payment_date
        string reference_number "nullable"
        text notes "nullable"
        datetime created_at
        datetime updated_at
    }
```

---

## 2. Rincian Kamus Data (Data Dictionary)

### 2.1. Tabel `users`
Menyimpan akun pengguna sistem (Admin, Kasir, dan Pelanggan yang mendaftar online).
* `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
* `name`: VARCHAR(255) NOT NULL
* `email`: VARCHAR(255) NOT NULL UNIQUE
* `phone`: VARCHAR(30) NULLABLE
* `password`: VARCHAR(255) NOT NULL
* `avatar`: VARCHAR(255) NULLABLE (path gambar profil)
* `is_active`: BOOLEAN NOT NULL DEFAULT 1
* `remember_token`: VARCHAR(100) NULLABLE
* `created_at`, `updated_at`: TIMESTAMP NULLABLE

### 2.2. Tabel Spatie Laravel Permission (Otorisasi RBAC)
* `roles`: `id`, `name`, `guard_name`, `created_at`, `updated_at`
* `permissions`: `id`, `name`, `guard_name`, `created_at`, `updated_at`
* `model_has_roles`: `role_id`, `model_type`, `model_id` (Primary: `role_id, model_type, model_id`)
* `model_has_permissions`: `permission_id`, `model_type`, `model_id`
* `role_has_permissions`: `permission_id`, `role_id`

### 2.3. Tabel `customers`
Menyimpan identitas pelanggan, baik pelanggan walk-in (didaftarkan kasir tanpa login web) maupun akun pelanggan online.
* `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
* `user_id`: BIGINT UNSIGNED NULLABLE UNIQUE. Relasi FK ke `users(id)` ON DELETE SET NULL.
* `code`: VARCHAR(50) NOT NULL UNIQUE (Format otomatis: `CUST-YYYYMM-0001`)
* `name`: VARCHAR(255) NOT NULL
* `phone`: VARCHAR(30) NOT NULL
* `identity_number`: VARCHAR(50) NULLABLE (Nomor KTP/SIM/Kartu Identitas untuk jaminan sewa)
* `identity_type`: ENUM('ktp', 'sim', 'kartu_pelajar', 'lainnya') NOT NULL DEFAULT 'ktp'
* `address`: TEXT NULLABLE
* `notes`: TEXT NULLABLE
* `created_at`, `updated_at`: TIMESTAMP NULLABLE

### 2.4. Tabel `units`
Menyimpan unit konsol PlayStation yang disewakan.
* `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
* `code`: VARCHAR(50) NOT NULL UNIQUE (Misal: `PS5-01`, `PS4-02`)
* `name`: VARCHAR(255) NOT NULL (Misal: `PlayStation 5 Disc Station 1`)
* `type`: ENUM('PS3', 'PS4', 'PS5') NOT NULL
* `serial_number`: VARCHAR(100) NULLABLE
* `status`: ENUM('available', 'in_use', 'booked', 'maintenance') NOT NULL DEFAULT 'available'
* `photo`: VARCHAR(255) NULLABLE
* `description`: TEXT NULLABLE
* `created_at`, `updated_at`: TIMESTAMP NULLABLE

### 2.5. Tabel `rental_packages`
Menyimpan paket durasi dan tarif sewa.
* `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
* `name`: VARCHAR(255) NOT NULL (Misal: `Paket Reguler 1 Jam PS5`, `Paket Begadang 5 Jam PS4`)
* `console_type`: ENUM('PS3', 'PS4', 'PS5', 'all') NOT NULL DEFAULT 'all'
* `duration_hours`: SMALLINT UNSIGNED NOT NULL DEFAULT 1
* `price`: DECIMAL(12, 2) NOT NULL DEFAULT 0.00
* `hourly_overdue_penalty`: DECIMAL(12, 2) NOT NULL DEFAULT 0.00 (Besaran denda keterlambatan per jam)
* `description`: TEXT NULLABLE
* `is_active`: BOOLEAN NOT NULL DEFAULT 1
* `created_at`, `updated_at`: TIMESTAMP NULLABLE

### 2.6. Tabel `games` & `game_unit` (Opsional Master Game)
Disediakan agar jika modul game diaktifkan, relasi many-to-many ke unit siap digunakan.
* `games`: `id`, `title`, `genre`, `console_type`, `publisher`, `release_year`, `cover_image`, `is_active`, timestamps.
* `game_unit`: `id`, `game_id` (FK `games` ON DELETE CASCADE), `unit_id` (FK `units` ON DELETE CASCADE), timestamps.

### 2.7. Tabel `rentals`
Menyimpan transaksi operasional rental dan booking.
* `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
* `rental_code`: VARCHAR(50) NOT NULL UNIQUE (Format: `TRX-YYYYMMDD-0001`)
* `customer_id`: BIGINT UNSIGNED NOT NULL. FK ke `customers(id)` ON DELETE RESTRICT
* `unit_id`: BIGINT UNSIGNED NOT NULL. FK ke `units(id)` ON DELETE RESTRICT
* `package_id`: BIGINT UNSIGNED NOT NULL. FK ke `rental_packages(id)` ON DELETE RESTRICT
* `cashier_id`: BIGINT UNSIGNED NULLABLE. FK ke `users(id)` ON DELETE SET NULL (user pemroses)
* `rental_type`: ENUM('walk_in', 'booking') NOT NULL DEFAULT 'walk_in'
* `start_time`: DATETIME NOT NULL (Waktu mulai sewa yang dijadwalkan)
* `planned_end_time`: DATETIME NOT NULL (Waktu selesai rencana = `start_time + duration_hours + additional_hours`)
* `actual_end_time`: DATETIME NULLABLE (Waktu aktual pengembalian/selesai di kasir)
* `package_price`: DECIMAL(12, 2) NOT NULL DEFAULT 0.00 (Snapshot harga paket saat transaksi)
* `additional_hours`: SMALLINT UNSIGNED NOT NULL DEFAULT 0 (Penambahan durasi sewa)
* `additional_fee`: DECIMAL(12, 2) NOT NULL DEFAULT 0.00
* `overdue_minutes`: INT UNSIGNED NOT NULL DEFAULT 0 (Selisih menit jika melebihi batas toleransi)
* `penalty_fee`: DECIMAL(12, 2) NOT NULL DEFAULT 0.00 (Kalkulasi denda keterlambatan)
* `discount`: DECIMAL(12, 2) NOT NULL DEFAULT 0.00
* `total_amount`: DECIMAL(12, 2) NOT NULL DEFAULT 0.00 (`package_price + additional_fee + penalty_fee - discount`)
* `status`: ENUM('booked', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'booked'
* `payment_status`: ENUM('unpaid', 'partially_paid', 'paid') NOT NULL DEFAULT 'unpaid'
* `cancellation_reason`: TEXT NULLABLE
* `notes`: TEXT NULLABLE
* `created_at`, `updated_at`: TIMESTAMP NULLABLE

### 2.8. Tabel `payments`
Menyimpan riwayat transaksi pembayaran kasir.
* `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
* `payment_code`: VARCHAR(50) NOT NULL UNIQUE (Format: `PAY-YYYYMMDD-0001`)
* `rental_id`: BIGINT UNSIGNED NOT NULL. FK ke `rentals(id)` ON DELETE CASCADE
* `cashier_id`: BIGINT UNSIGNED NULLABLE. FK ke `users(id)` ON DELETE SET NULL
* `amount`: DECIMAL(12, 2) NOT NULL DEFAULT 0.00
* `payment_method`: ENUM('cash', 'transfer', 'qris') NOT NULL DEFAULT 'cash'
* `payment_date`: DATETIME NOT NULL
* `reference_number`: VARCHAR(100) NULLABLE (Nomor referensi bukti transfer/QRIS)
* `notes`: TEXT NULLABLE
* `created_at`, `updated_at`: TIMESTAMP NULLABLE

---

## 3. Indeks Performa & Optimasi Query

Untuk menjamin performa pencarian, paginasi, dan validasi bentrok jadwal yang cepat:
1. `units`: INDEX `idx_units_type_status` (`type`, `status`)
2. `rental_packages`: INDEX `idx_packages_active_type` (`is_active`, `console_type`)
3. `rentals`:
   * INDEX `idx_rentals_schedule_conflict` (`unit_id`, `status`, `start_time`, `planned_end_time`) — **Sangat krusial untuk pengecekan bentrok jadwal**.
   * INDEX `idx_rentals_customer` (`customer_id`, `status`)
   * INDEX `idx_rentals_cashier` (`cashier_id`)
   * INDEX `idx_rentals_status_payment` (`status`, `payment_status`)
   * INDEX `idx_rentals_created_at` (`created_at`)
4. `payments`: INDEX `idx_payments_rental` (`rental_id`, `payment_date`)

---

## 4. Aturan Logika Bisnis (Business Rules)

### 4.1. Formula Pencegahan Bentrok Jadwal (Schedule Conflict Detection)
Sebelum menyimpan sewa baru (`store`), booking pelanggan, atau perpanjangan waktu (`extend`), sistem wajib menjalankan validasi SQL berikut dengan DB Transaction & Pessimistic Locking (`lockForUpdate`):
```sql
SELECT id FROM rentals
WHERE unit_id = :target_unit_id
  AND id != :current_rental_id -- (opsional saat update/extend)
  AND status IN ('booked', 'in_progress')
  AND (start_time < :requested_end_time AND planned_end_time > :requested_start_time)
LIMIT 1;
```
Bila query mengembalikan hasil, sistem **menolak transaksi** dengan pesan error: *"Unit ini telah memiliki jadwal sewa lain pada rentang waktu yang dipilih."*

### 4.2. Sinkronisasi Otomatis Status Unit (`units.status`)
Status unit dikendalikan oleh state machine transaksi rental:
* Ketika rental berstatus `in_progress` dimulai: unit otomatis berubah ke `in_use`.
* Ketika rental berstatus `completed` atau `cancelled`: unit otomatis kembali ke `available` (kecuali unit sedang dalam status fisik `maintenance`).
* Kasir/Admin juga dapat mengubah status unit secara manual ke `maintenance` jika konsol sedang diservis/rusak. Unit `maintenance` tidak dapat dipilih untuk sewa baru.

### 4.3. Formula Kalkulasi Tarif & Denda Keterlambatan
1. **Harga Paket Pokok:** Snapshot dari `rental_packages.price` saat transaksi dibuat.
2. **Perpanjangan Sewa:**
   $$\text{Biaya Perpanjang} = \text{Jam Tambahan} \times \left(\frac{\text{Harga Paket Pokok}}{\text{Durasi Paket}}\right)$$
   atau tarif per jam yang disepakati.
3. **Keterlambatan Pengembalian (Overdue Penalty):**
   * Toleransi keterlambatan: **10 menit** pertama bebas denda.
   * Bila `actual_end_time > planned_end_time + 10 menit`:
     $$\text{Menit Telat} = \text{actual\_end\_time} - \text{planned\_end\_time}$$
     $$\text{Jam Denda} = \left\lceil \frac{\text{Menit Telat}}{60} \right\rceil$$
     $$\text{Total Denda} = \text{Jam Denda} \times \text{rental\_packages.hourly\_overdue\_penalty}$$
4. **Total Akhir:**
   $$\text{Total Bayar} = \text{package\_price} + \text{additional\_fee} + \text{penalty\_fee} - \text{discount}$$

### 4.4. Pembatasan Akses Data Pelanggan (Data Isolation)
* Pelanggan yang login hanya dapat melihat record `rentals` di mana `rentals.customer_id = auth()->user()->customer->id`.
* Setiap percobaan akses ID sewa milik orang lain menghasilkan response **403 Forbidden** melalui Laravel Policy / Middleware Otorisasi.
