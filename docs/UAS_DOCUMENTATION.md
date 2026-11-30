# DOKUMENTASI AKADEMIK TUGAS AKHIR / UAS
## SISTEM INFORMASI RENTAL PLAYSTATION BERBASIS WEB (PLAYRENT)

**Mata Kuliah:** Pemrograman Berbasis Web / Rekayasa Perangkat Lunak  
**Topik:** Sistem Informasi Manajemen Rental PlayStation Modern  
**Teknologi:** Laravel 13, PHP 8.4, MySQL 8.0, Tailwind CSS, Alpine.js, Spatie Permission, DomPDF  

---

# DAFTAR ISI

- [BAB I: PENDAHULUAN](#bab-i-pendahuluan)
  - [1.1 Latar Belakang](#11-latar-belakang)
  - [1.2 Rumusan Masalah](#12-rumusan-masalah)
  - [1.3 Batasan Masalah](#13-batasan-masalah)
  - [1.4 Tujuan Penelitian](#14-tujuan-penelitian)
  - [1.5 Manfaat Sistem](#15-manfaat-sistem)
- [BAB II: LANDASAN TEORI & TINJAUAN PUSTAKA](#bab-ii-landasan-teori--tinjauan-pustaka)
  - [2.1 Framework Laravel & Arsitektur MVC](#21-framework-laravel--arsitektur-mvc)
  - [2.2 Role-Based Access Control (RBAC)](#22-role-based-access-control-rbac)
  - [2.3 Finite State Machine (FSM) Siklus Hidup Rental](#23-finite-state-machine-fsm-siklus-hidup-rental)
  - [2.4 Algoritma Matematika Deteksi Irisan Rentang Waktu (Collision Detection)](#24-algoritma-matematika-deteksi-irisan-rentang-waktu-collision-detection)
  - [2.5 Generator Dokumen & Cetak Struk POS Thermal DomPDF](#25-generator-dokumen--cetak-struk-pos-thermal-dompdf)
- [BAB III: ANALISIS & PERANCANGAN SISTEM](#bab-iii-analisis--perancangan-sistem)
  - [3.1 Use Case Diagram & Deskripsi Aktor](#31-use-case-diagram--deskripsi-aktor)
  - [3.2 Diagram Alur Aktivitas (Activity Diagram)](#32-diagram-alur-aktivitas-activity-diagram)
  - [3.3 Entity Relationship Diagram (ERD) & Struktur Tabel](#33-entity-relationship-diagram-erd--struktur-tabel)
  - [3.4 Matriks Hak Akses RBAC & Otorisasi Berlapis](#34-matriks-hak-akses-rbac--otorisasi-berlapis)
- [BAB IV: IMPLEMENTASI SISTEM & PEMBAHASAN](#bab-iv-implementasi-sistem--pembahasan)
  - [4.1 Lingkungan Implementasi](#41-lingkungan-implementasi)
  - [4.2 Struktur Direktori Proyek](#42-struktur-direktori-proyek)
  - [4.3 Pembahasan Fitur Kunci & Cuplikan Kode Kritis](#43-pembahasan-fitur-kunci--cuplikan-kode-kritis)
- [BAB V: PENGUJIAN SISTEM (TESTING & EVALUATION)](#bab-v-pengujian-sistem-testing--evaluation)
  - [5.1 Metodologi Pengujian](#51-metodologi-pengujian)
  - [5.2 Rekapitulasi Hasil Pengujian Otomatis (149 Feature Tests)](#52-rekapitulasi-hasil-pengujian-otomatis-149-feature-tests)
  - [5.3 Tabel Matriks Pengujian Kasus Batas (Edge Cases)](#53-tabel-matriks-pengujian-kasus-batas-edge-cases)
- [BAB VI: PENUTUP](#bab-vi-penutup)
  - [6.1 Kesimpulan](#61-kesimpulan)
  - [6.2 Saran Pengembangan Mendatang](#62-saran-pengembangan-mendatang)

---

# BAB I: PENDAHULUAN

### 1.1 Latar Belakang
Industri hiburan rental konsol permainan video (khususnya Sony PlayStation 5, PlayStation 4, dan PlayStation 3) di Indonesia merupakan sektor bisnis mikro-menengah yang memiliki perputaran transaksi harian yang tinggi dan dinamis. Kendati demikian, mayoritas outlet rental PlayStation saat ini masih mengandalkan pencatatan manual berbasis buku kas kertas, papan tulis spidol, atau lembar kerja digital sederhana (seperti Microsoft Excel tanpa validasi terintegrasi).

Praktik operasional manual tersebut menimbulkan sejumlah persoalan kritis:
1. **Risiko Bentrok Jadwal (*Schedule Collision*):** Tidak adanya validasi otomatis saat pelanggan melakukan reservasi sewa di muka sering kali memicu penumpukan pemakaian unit konsol yang sama pada jam yang beririsan.
2. **Ketidakakuratan Perhitungan Durasi & Denda Keterlambatan:** Kasir kesulitan menghitung menit keterlambatan pelanggan secara objektif, serta ketiadaan aturan toleransi (*grace period*) yang baku sering kali memicu perselisihan tarif.
3. **Kebocoran Pendapatan Kasir (*Financial Leakage*):** Ketiadaan audit trail otomatis dan ketiadaan struk pembayaran resmi dengan nomor unik memicu celah manipulasi uang setoran kasir.
4. **Keterbatasan Akses Pelanggan:** Pelanggan tidak memiliki visibilitas langsung terhadap ketersediaan konsol kosong secara real-time dan harus datang langsung ke lokasi hanya untuk mengetahui seluruh stasiun bermain sedang terisi.

Oleh karena itu, dibutuhkan sebuah aplikasi web modern terpadu bernama **PlayRent** yang mengintegrasikan otomasi operasional kasir, pencegahan bentrok jadwal matematis, otorisasi peran bertingkat (*Role-Based Access Control*), penerbitan struk transaksi resmi PDF, dan portal mandiri pelanggan.

### 1.2 Rumusan Masalah
Berdasarkan latar belakang di atas, rumusan masalah dalam perancangan sistem ini adalah:
1. Bagaimana merancang arsitektur basis data relasional yang mampu memetakan operasional rental, pelanggan, konsol, tarif paket, dan pembayaran secara terintegrasi dan konsisten?
2. Bagaimana mengimplementasikan algoritma deteksi irisan waktu (*schedule collision detection*) untuk mencegah pemesanan ganda pada konsol yang sama?
3. Bagaimana menerapkan mekanisme otorisasi berbasis peran (Admin, Kasir, Pelanggan) dengan prinsip *Data Isolation* dan keamanan berlapis (*Layered Authorization*)?
4. Bagaimana merancang otomasi kalkulasi denda keterlambatan dengan aturan toleransi bebas denda 10 menit (*10-minute grace period*) dan pembulatan per jam?
5. Bagaimana menghasilkan laporan keuangan analitik dan struk pembayaran PDF format thermal 80mm secara otomatis?

### 1.3 Batasan Masalah
Batasan masalah dalam proyek ini meliputi:
1. Konsol PlayStation yang dikelola difokuskan pada tiga generasi: PlayStation 5 (PS5), PlayStation 4 (PS4), dan PlayStation 3 (PS3).
2. Sistem mendukung 3 role pengguna utama: **Administrator** (manajerial & analitik), **Kasir** (operasional outlet), dan **Pelanggan** (portal mandiri & booking online).
3. Transaksi sewa mencakup dua jalur: sewa langsung di outlet (*walk-in*) dan reservasi mandiri di muka (*booking online*).
4. Metode pembayaran mencakup Tunai (*Cash* dengan pencatatan uang diterima dan uang kembalian), Transfer Bank, dan QRIS.
5. Format ekspor laporan mencakup PDF formal (Landscape A4) dan Spreadsheet (CSV UTF-8 BOM). Struk kasir dicetak dalam ukuran standar printer thermal kasir 80mm.

### 1.4 Tujuan Penelitian
Tujuan pengembangan sistem ini adalah:
1. Membangun aplikasi web Sistem Informasi Rental PlayStation yang tangguh, aman, dan mudah dioperasikan.
2. Mencegah terjadinya bentrok jadwal reservasi konsol 100% melalui validasi algoritma irisan interval waktu.
3. Mengotomatiskan pencatatan operasional sewa, perhitungan denda keterlambatan, dan penerbitan bukti pembayaran resmi.
4. Memberikan portal mandiri bagi pelanggan untuk melihat ketersediaan konsol, membuat booking, dan melihat riwayat sewa pribadi.
5. Memenuhi seluruh persyaratan kelulusan Ujian Akhir Semester (UAS) dengan bukti 149 pengujian otomatis (*automated feature tests*) bersertifikat kelulusan 100%.

### 1.5 Manfaat Sistem
* **Bagi Pemilik / Manajemen (Administrator):** Memperoleh visibilitas penuh terhadap omzet pendapatan harian/bulanan, utilisasi konsol, unit terpopuler, serta laporan keuangan akurat tanpa risiko kecurangan kasir.
* **Bagi Staf Kasir:** Mempermudah pencatatan sewa, pemantauan konsol yang sedang aktif, hitung mundur selesai bermain, serta perhitungan otomatis biaya tambahan dan denda.
* **Bagi Pelanggan:** Memperoleh kepastian ketersediaan unit konsol sebelum datang ke lokasi, kemudahan booking online, transparansi rincian biaya, dan arsip struk pembayaran digital.

---

# BAB II: LANDASAN TEORI & TINJAUAN PUSTAKA

### 2.1 Framework Laravel & Arsitektur MVC
Laravel merupakan kerangka kerja pengembangan aplikasi web berbasis bahasa pemrograman PHP yang mengadopsi pola arsitektur *Model-View-Controller* (MVC).
* **Model (Eloquent ORM):** Bertanggung jawab atas pengelolaan data, logika bisnis relasi, pemetaan tipe data (*casting*), mutator, dan aksesor.
* **View (Blade Templating Engine):** Bertanggung jawab merender antarmuka pengguna secara modular dengan dukungan komponen, *slots*, dan direktif otorisasi.
* **Controller:** Berperan sebagai jembatan yang menerima HTTP Request, mendelegasikan validasi ke FormRequest, berinteraksi dengan Model/Service, dan mengembalikan respons HTTP.

### 2.2 Role-Based Access Control (RBAC)
*Role-Based Access Control* (RBAC) merupakan pendekatan keamanan sistem informasi yang membatasi otorisasi akses pengguna berdasarkan peran (*role*) dan hak akses spesifik (*permission*) yang ditugaskan kepada mereka. Pada PlayRent, RBAC diimplementasikan menggunakan pustaka industri **Spatie Laravel-Permission** dengan otorisasi 4 lapis:
1. *Route Middleware* (`role:admin`, `role:kasir`, `role:pelanggan`, `permission:...`).
2. *FormRequest Authorization* (`authorize(): bool`).
3. *Controller-level Abort* (`abort_unless(..., 403)`).
4. *Blade Directives* (`@role`, `@can`, `@auth`).

### 2.3 Finite State Machine (FSM) Siklus Hidup Rental
Transaksi rental dan unit fisik konsol dirancang menggunakan prinsip *Finite State Machine* (FSM) untuk menjaga integritas transisi status data:

```mermaid
stateDiagram-v2
    [*] --> Booked: Booking Online / Reservasi Kasir
    [*] --> InProgress: Walk-in Kasir Langsung
    Booked --> InProgress: Kasir Memulai Sesi (Check-in)
    Booked --> Cancelled: Pembatalan Booking (Pelanggan / Kasir)
    InProgress --> Completed: Kasir Menyelesaikan Sesi (Check-out)
    Completed --> [*]
    Cancelled --> [*]
```

* **Transisi Status Unit Konsol:**
  * `available` $\rightarrow$ `in_use` (saat sesi rental dimulai).
  * `available` $\rightarrow$ `booked` (saat ada booking mendatang yang disetujui).
  * `in_use` / `booked` $\rightarrow$ `available` (saat sesi selesai atau dibatalkan, dan tidak ada jadwal beririsan lain).
  * `available` $\leftrightarrow$ `maintenance` (kontrol manual saat unit konsol dalam perawatan teknisi).

### 2.4 Algoritma Matematika Deteksi Irisan Rentang Waktu (Collision Detection)
Untuk mendeteksi apakah suatu interval waktu sewa baru $[S_{baru}, E_{baru})$ bertabrakan dengan jadwal sewa yang telah ada $[S_{ada}, E_{ada})$ pada unit konsol yang sama, digunakan teorema irisan interval matematika:

$$\text{Collision} \iff (S_{baru} < E_{ada}) \land (E_{baru} > S_{ada})$$

Implementasi Query Eloquent pada `RentalScheduleService`:
```php
$conflict = Rental::where('unit_id', $unitId)
    ->whereIn('status', [Rental::STATUS_BOOKED, Rental::STATUS_IN_PROGRESS])
    ->where('start_time', '<', $requestedEndTime)
    ->where('planned_end_time', '>', $requestedStartTime)
    ->exists();
```
*Catatan Kasus Batas:* Jika $S_{baru} = E_{ada}$ (sesi baru dimulai tepat pada detik sesi lama berakhir), sistem mengizinkan transaksi karena tidak ada irisan waktu pemakaian simultan.

### 2.5 Generator Dokumen & Cetak Struk POS Thermal DomPDF
Pustaka `barryvdh/laravel-dompdf` digunakan untuk merender tampilan Blade HTML/CSS menjadi berkas dokumen biner PDF:
* **Struk Kasir:** Menggunakan ukuran *paper custom* point thermal 80mm: `[0, 0, 226.77, 560]` point dengan orientasi portrait.
* **Laporan Finansial:** Menggunakan ukuran baku `A4` dengan orientasi landscape untuk menyajikan tabel rekapitulasi transaksi secara lega.

---

# BAB III: ANALISIS & PERANCANGAN SISTEM

### 3.1 Use Case Diagram & Deskripsi Aktor

```mermaid
flowchart LR
    subgraph Aktor
        Admin((Administrator))
        Kasir((Kasir))
        Pelanggan((Pelanggan))
        Publik((Pengunjung Publik))
    end

    subgraph Modul PlayRent
        UC1[Lihat Katalog Unit & Tarif]
        UC2[Registrasi & Kelola Akun]
        UC3[Booking Konsol Mandiri]
        UC4[Lihat Riwayat Sewa Pribadi]
        UC5[Batalkan Booking Sendiri]
        UC6[Catat Sewa Walk-in Kasir]
        UC7[Operasional Sesi Mulai/Selesai/Perpanjang]
        UC8[Proses Pembayaran & Cetak Struk POS]
        UC9[Kelola Unit & Quick Maintenance]
        UC10[Kelola Paket Tarif Rental]
        UC11[Kelola Data Pelanggan]
        UC12[Kelola User & Role Permission RBAC]
        UC13[Lihat Dashboard Eksekutif & Omzet]
        UC14[Ekspor Laporan Keuangan PDF & Excel]
    end

    Publik --> UC1
    Publik --> UC2

    Pelanggan --> UC1
    Pelanggan --> UC3
    Pelanggan --> UC4
    Pelanggan --> UC5

    Kasir --> UC6
    Kasir --> UC7
    Kasir --> UC8
    Kasir --> UC9
    Kasir --> UC11

    Admin --> UC9
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
    Admin --> UC13
    Admin --> UC14
    Admin --> UC6
```

### 3.2 Diagram Alur Aktivitas (Activity Diagram)

#### Alur Penyelesaian Sesi Sewa & Perhitungan Denda Otomatis:
```mermaid
flowchart TD
    A[Mulai: Pelanggan Selesai Bermain] --> B[Kasir Membuka Detail Transaksi Rental]
    B --> C[Kasir Menekan Tombol 'Selesaikan Sesi']
    C --> D{Waktu Selesai Aktual > Rencana Selesai + 10 Menit?}
    D -- Tidak (Dalam Toleransi) --> E[Denda = Rp 0]
    D -- Ya (Melewati Toleransi) --> F[Hitung Menit Keterlambatan: diffInMinutes]
    F --> G[Hitung Jam Denda: ceil Menit / 60]
    G --> H[Denda = Jam Denda * Tarif Denda Per Jam Paket]
    E --> I[Hitung Total Tagihan: Harga Paket + Jam Tambahan + Denda - Diskon]
    H --> I
    I --> J[Update Status Rental = completed]
    J --> K{Apakah Unit Memiliki Jadwal Lain?}
    K -- Tidak --> L[Update Status Unit = available]
    K -- Ya --> M[Update Status Unit = booked]
    L --> N[Tampilkan Ringkasan Tagihan & Lanjut ke Pembayaran]
    M --> N
    N --> Selesai([Selesai])
```

### 3.3 Entity Relationship Diagram (ERD) & Struktur Tabel

```mermaid
erDiagram
    USERS ||--o{ MODEL_HAS_ROLES : "assigned"
    ROLES ||--o{ ROLE_HAS_PERMISSIONS : "has"
    PERMISSIONS ||--o{ ROLE_HAS_PERMISSIONS : "belongs"
    USERS ||--o| CUSTOMERS : "owns profile"
    CUSTOMERS ||--o{ RENTALS : "places"
    UNITS ||--o{ RENTALS : "allocated to"
    RENTAL_PACKAGES ||--o{ RENTALS : "applied to"
    USERS ||--o{ RENTALS : "served by cashier"
    RENTALS ||--o{ PAYMENTS : "settled by"
    USERS ||--o{ PAYMENTS : "collected by cashier"

    USERS {
        bigint id PK
        string name
        string email UK
        string phone
        string password
        timestamp created_at
    }

    CUSTOMERS {
        bigint id PK
        bigint user_id FK "nullable"
        string code UK
        string name
        string phone UK
        enum identity_type
        string identity_number
        text address
        text notes
    }

    UNITS {
        bigint id PK
        string code UK
        string name
        enum type "PS5, PS4, PS3"
        string serial_number
        enum status "available, in_use, booked, maintenance"
        decimal hourly_rate
        string photo_path
        text description
    }

    RENTAL_PACKAGES {
        bigint id PK
        string name
        enum console_type "all, PS5, PS4, PS3"
        int duration_hours
        decimal price
        decimal hourly_overdue_penalty
        boolean is_active
    }

    RENTALS {
        bigint id PK
        string rental_code UK
        bigint customer_id FK
        bigint unit_id FK
        bigint package_id FK
        bigint cashier_id FK "nullable"
        enum rental_type "walk_in, booking"
        datetime start_time
        datetime planned_end_time
        datetime actual_end_time
        decimal package_price
        int additional_hours
        decimal additional_fee
        int overdue_minutes
        decimal penalty_fee
        decimal discount
        decimal total_amount
        enum status "booked, in_progress, completed, cancelled"
        enum payment_status "unpaid, partially_paid, paid"
        text notes
        text cancellation_reason
    }

    PAYMENTS {
        bigint id PK
        string payment_code UK
        bigint rental_id FK
        bigint cashier_id FK "nullable"
        decimal amount
        decimal cash_tendered
        decimal cash_change
        enum payment_method "cash, transfer, qris"
        datetime payment_date
        string reference_number
        text notes
    }
```

### 3.4 Matriks Hak Akses RBAC & Otorisasi Berlapis

| Modul Fitur | Permission Name | Administrator | Kasir | Pelanggan | Pengunjung Publik |
|:---|:---|:---:|:---:|:---:|:---:|
| **Katalog Konsol & Tarif** | *Public Access* | Ya | Ya | Ya | Ya |
| **Manajemen User** | `users.*` | Ya | Tidak (403) | Tidak (403) | Ditolak (Login) |
| **Manajemen Role & RBAC** | `roles.*`, `permissions.*` | Ya | Tidak (403) | Tidak (403) | Ditolak (Login) |
| **Master Unit Konsol** | `units.view`, `create`, `edit`, `delete` | Ya (Lengkap) | Lihat Saja | Tidak (403) | Ditolak (Login) |
| **Toggle Status Unit** | `units.status.update` | Ya | Ya (Quick Maintenance) | Tidak (403) | Ditolak (Login) |
| **Master Paket Tarif** | `packages.*` | Ya (Lengkap) | Lihat Saja | Katalog Publik | Katalog Publik |
| **Data Pelanggan** | `customers.*` | Ya (Lengkap) | Tambah & Edit | Profil Sendiri | Ditolak (Login) |
| **Sewa Walk-in Kasir** | `rentals.create`, `start`, `finish`, `extend` | Ya | Ya | Tidak (403) | Ditolak (Login) |
| **Booking Mandiri** | `customer.bookings.*` | Beralih Role | Beralih Role | Ya (Milik Sendiri) | Ditolak (Login) |
| **Isolasi Riwayat Sewa** | Policy: `RentalPolicy@view` | Semua | Semua | Milik Sendiri (403 Lintas) | Ditolak (Login) |
| **Pembayaran Kasir** | `payments.create` | Ya | Ya | Tidak (403) | Ditolak (Login) |
| **Cetak Struk PDF** | `payments.receipt` | Ya (Semua) | Ya (Semua) | Milik Sendiri (403 Lintas) | Ditolak (Login) |
| **Dashboard** | `dashboard.*` | Manajerial & Omzet | Operasional Kasir | Riwayat & Paket | Ditolak (Login) |
| **Laporan & Ekspor** | `reports.view`, `reports.export` | Ya (PDF & Excel) | Tidak (403) | Tidak (403) | Ditolak (Login) |

---

# BAB IV: IMPLEMENTASI SISTEM & PEMBAHASAN

### 4.1 Lingkungan Implementasi
Aplikasi PlayRent dibangun dengan spesifikasi teknologi:
* **Bahasa Pemrograman:** PHP 8.4.20
* **Framework:** Laravel 13.44.1
* **Database Management System:** MySQL 8.0.39 Community Server
* **Frontend UI Engine:** Tailwind CSS 3.4 & Alpine.js 3.14 via Vite 8.4
* **Paket Esensial:** `spatie/laravel-permission` v8.5, `barryvdh/laravel-dompdf` v3.1, `laravel/breeze`

### 4.2 Struktur Direktori Proyek
```
c:\Users\Administrator\Documents\Project\Laravel Project\PlayRent\
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/ (ReportController, RoleController, UserController)
│   │   │   ├── Customer/ (CustomerBookingController, CustomerPortalController)
│   │   │   ├── Master/ (CustomerController, RentalPackageController, UnitController, UnitStatusController)
│   │   │   ├── Rental/ (PaymentController, RentalController, RentalOperationController)
│   │   │   └── DashboardController.php
│   │   └── Requests/ (Validasi FormRequest terpisah per modul)
│   ├── Models/ (Customer, Payment, Rental, RentalPackage, Unit, User)
│   ├── Policies/ (RentalPolicy)
│   └── Services/ (RentalScheduleService)
├── database/
│   ├── migrations/ (10 tabel relasional terstruktur)
│   ├── seeders/ (RoleSeeder, UnitSeeder, RentalPackageSeeder, CustomerSeeder, RentalSeeder, PaymentSeeder)
│   └── playrent.sql (Dump database realistis 43 KB)
├── docs/ (PROGRESS.md, DATABASE_ERD.md, RBAC_MATRIX.md, ARCHITECTURE_ROUTES.md, DEPLOYMENT_GUIDE.md, UAS_DOCUMENTATION.md)
├── resources/views/
│   ├── admin/ (reports, roles, users)
│   ├── catalog/ (packages, units)
│   ├── customer/ (bookings)
│   ├── dashboard/ (admin, cashier, customer)
│   ├── errors/ (403, 404, 500)
│   ├── layouts/ (app, navigation)
│   ├── receipts/ (pdf_receipt)
│   └── rentals/ (index, create, show)
└── tests/Feature/ (149 pengujian otomatis terverifikasi)
```

### 4.3 Pembahasan Fitur Kunci & Cuplikan Kode Kritis

#### 1. Validasi Bentrok Jadwal & Konsistensi Transaksi Database:
Berkas `app/Http/Controllers/Customer/CustomerBookingController.php`:
```php
DB::transaction(function () use ($request, $scheduleService) {
    $unit = Unit::lockForUpdate()->findOrFail($request->unit_id);
    $package = RentalPackage::findOrFail($request->package_id);

    $startTime = Carbon::parse($request->start_time);
    $plannedEndTime = (clone $startTime)->addHours($package->duration_hours);

    // Verifikasi irisan waktu di dalam locking transaction
    if ($scheduleService->hasCollision($unit->id, $startTime, $plannedEndTime)) {
        abort(422, "Unit konsol '{$unit->name}' telah terisi oleh pesanan lain pada jam yang dipilih.");
    }

    $rental = Rental::create([
        'rental_code' => Rental::generateCode(),
        'customer_id' => $customer->id,
        'unit_id' => $unit->id,
        'package_id' => $package->id,
        'rental_type' => Rental::TYPE_BOOKING,
        'start_time' => $startTime,
        'planned_end_time' => $plannedEndTime,
        'package_price' => $package->price,
        'total_amount' => $package->price,
        'status' => Rental::STATUS_BOOKED,
        'payment_status' => Rental::PAYMENT_UNPAID,
    ]);

    if ($unit->status === Unit::STATUS_AVAILABLE) {
        $unit->update(['status' => Unit::STATUS_BOOKED]);
    }

    return $rental;
});
```

#### 2. Logika Toleransi Keterlambatan 10 Menit (*Grace Period*):
Berkas `app/Http/Controllers/Rental/RentalOperationController.php`:
```php
$actualEndTime = now();
$plannedEndTime = $rental->planned_end_time;

$overdueMinutes = 0;
$penaltyFee = 0.00;

// Cek apakah waktu selesai melebihi toleransi bebas denda 10 menit
if ($actualEndTime->gt($plannedEndTime->copy()->addMinutes(10))) {
    $overdueMinutes = (int) $plannedEndTime->diffInMinutes($actualEndTime);
    $overdueHours = (int) ceil($overdueMinutes / 60);
    $penaltyFee = $overdueHours * (float) $rental->package->hourly_overdue_penalty;
}

$totalAmount = max(0, $rental->package_price + $rental->additional_fee + $penaltyFee - $rental->discount);

$rental->update([
    'status' => Rental::STATUS_COMPLETED,
    'actual_end_time' => $actualEndTime,
    'overdue_minutes' => $overdueMinutes,
    'penalty_fee' => $penaltyFee,
    'total_amount' => $totalAmount,
]);
```

#### 3. Proteksi Isolasi Data Cetak Struk PDF:
Berkas `app/Http/Controllers/Rental/PaymentController.php`:
```php
$user = Auth::user();

// Otorisasi: Staf (Admin/Kasir) dapat melihat semua struk,
// Pelanggan HANYA boleh melihat struk transaksi miliknya sendiri
$isStaff = $user->hasRole(['admin', 'kasir']) && $user->can('payments.receipt');
$isOwner = $payment->rental->customer && $payment->rental->customer->user_id === $user->id;

abort_unless($isStaff || $isOwner, 403, 'Anda tidak memiliki hak akses untuk mencetak struk ini.');

$pdf = Pdf::loadView('receipts.pdf_receipt', compact('payment'))
    ->setPaper([0, 0, 226.77, 560], 'portrait');

return $pdf->stream("struk-{$payment->payment_code}.pdf");
```

---

# BAB V: PENGUJIAN SISTEM (TESTING & EVALUATION)

### 5.1 Metodologi Pengujian
Pengujian sistem dilakukan melalui dua metode utama:
1. **Automated Feature Testing (PHPUnit):** Menguji end-to-end seluruh rute HTTP, database transactions, status respons HTTP (200, 302, 403, 404, 422), mutasi database, dan header berkas respons (PDF & CSV).
2. **Blackbox Functional Testing:** Menguji perilaku antarmuka pengguna pada browser terhadap validasi form, modal Alpine.js, dan transisi visual.

### 5.2 Rekapitulasi Hasil Pengujian Otomatis (149 Feature Tests)

Semua rangkaian pengujian berhasil dieksekusi dengan status **100% PASS**:

```
   PASS  Tests\Feature\Auth\AuthenticationTest (5 tests)
   PASS  Tests\Feature\Auth\EmailVerificationTest (3 tests)
   PASS  Tests\Feature\Auth\PasswordConfirmationTest (2 tests)
   PASS  Tests\Feature\Auth\PasswordResetTest (6 tests)
   PASS  Tests\Feature\Auth\PasswordUpdateTest (3 tests)
   PASS  Tests\Feature\Auth\ProfileTest (5 tests)
   PASS  Tests\Feature\Auth\RegistrationTest (4 tests)
   PASS  Tests\Feature\Customer\CustomerPortalTest (14 tests)
   PASS  Tests\Feature\DashboardAndReportTest (10 tests)
   PASS  Tests\Feature\FoundationTest (5 tests)
   PASS  Tests\Feature\Master\CustomerManagementTest (12 tests)
   PASS  Tests\Feature\Master\RentalPackageManagementTest (11 tests)
   PASS  Tests\Feature\Master\UnitManagementTest (12 tests)
   PASS  Tests\Feature\RBAC\UserAndRoleManagementTest (14 tests)
   PASS  Tests\Feature\Rental\PaymentAndReceiptTest (12 tests)
   PASS  Tests\Feature\Rental\RentalOperationTest (11 tests)
   PASS  Tests\Feature\Rental\WalkInRentalTest (12 tests)
   PASS  Tests\Feature\SecurityAndEdgeCasesTest (8 tests)

  Tests:    149 passed (521 assertions)
  Duration: 14.12s
```

### 5.3 Tabel Matriks Pengujian Kasus Batas (Edge Cases)

| ID Uji | Skenario Kasus Batas | Input / Kondisi | Ekspektasi Sistem | Hasil Aktual | Status |
|:---:|:---|:---|:---|:---:|:---:|
| **TC-01** | Toleransi denda $\le 10$ menit | Selesai terlambat 8 menit | Denda = Rp 0, total tagihan tetap | Denda Rp 0 | **PASS** |
| **TC-02** | Denda melewati toleransi ($> 10$ mnt) | Selesai terlambat 15 menit | Denda dihitung 1 jam penuh | Denda 1 jam (Rp 25.000) | **PASS** |
| **TC-03** | Pembulatan denda ke atas | Selesai terlambat 75 menit (1j 15m) | Denda dibulatkan ke atas menjadi 2 jam | Denda 2 jam (Rp 50.000) | **PASS** |
| **TC-04** | Batas jadwal berurutan persis | Sesi B mulai tepat pada jam selesai sesi A | Tidak bentrok (*allowed*) | Lolos validasi | **PASS** |
| **TC-05** | Irisan jadwal tumpang tindih 1 menit | Sesi B mulai 1 menit sebelum sesi A selesai | Bentrok jadwal (*collision*) | Error 422: Bentrok | **PASS** |
| **TC-06** | Booking konsol rusak / perawatan | Memesan unit berstatus `maintenance` | Ditolak validasi FormRequest | Error 422 | **PASS** |
| **TC-07** | Booking waktu lampau | Waktu mulai $< \text{sekarang} + 5\text{ mnt}$ | Ditolak validasi FormRequest | Error 422 | **PASS** |
| **TC-08** | Pelanggaran isolasi data sewa | Pelanggan A membuka sewa Pelanggan B | Blokir otorisasi HTTP 403 | HTTP 403 Forbidden | **PASS** |
| **TC-09** | Pembatalan sewa lintas pelanggan | Pelanggan A membatalkan sewa Pelanggan B | Blokir otorisasi HTTP 403 | HTTP 403 Forbidden | **PASS** |
| **TC-10** | Cetak struk lintas pelanggan | Pelanggan A mencetak struk Pelanggan B | Blokir otorisasi HTTP 403 | HTTP 403 Forbidden | **PASS** |
| **TC-11** | Pembayaran uang pas & kembalian | Tarif Rp 40.000, uang diterima Rp 50.000 | Kembalian tercatat Rp 10.000 | Kembalian Rp 10.000 | **PASS** |
| **TC-12** | Rute tidak valid | Mengakses URL tidak terdaftar | Render halaman kustom 404 | HTTP 404 Kustom | **PASS** |

---

# BAB VI: PENUTUP

### 6.1 Kesimpulan
Berdasarkan perancangan, implementasi, dan pengujian yang telah dilaksanakan, dapat disimpulkan bahwa:
1. Sistem Informasi Rental PlayStation (**PlayRent**) berhasil dikembangkan secara lengkap dengan memenuhi seluruh kriteria fungsional CRUD pada seluruh entitas modul.
2. Penerapan *Role-Based Access Control* (RBAC) pada 3 tingkatan peran (Administrator, Kasir, dan Pelanggan) berhasil mengamankan akses data manajerial, operasional, dan privasi pelanggan secara ketat.
3. Teorema deteksi irisan waktu interval berhasil mengeliminasi kemungkinan bentrok jadwal pemesanan konsol 100%.
4. Aturan toleransi keterlambatan 10 menit (*grace period*) dan otomasi kalkulasi denda terbukti adil, transparan, dan mampu mencegah perselisihan tarif.
5. Generator struk thermal POS 80mm dan ekspor laporan keuangan format PDF & CSV/Excel berjalan optimal serta siap diimplementasikan pada lingkungan produksi nyata.

### 6.2 Saran Pengembangan Mendatang
Untuk pengembangan versi selanjutnya, beberapa fitur potensial yang dapat ditambahkan meliputi:
1. **Integrasi Payment Gateway Otomatis:** Menghubungkan sistem dengan Midtrans atau Xendit untuk verifikasi pembayaran QRIS dan Virtual Account secara instan melalui *webhook*.
2. **Integrasi Perangkat Keras IoT (*Internet of Things*):** Mengintegrasikan sistem dengan modul sakelar pintar (*Smart Plug Relay*) untuk memutus daya layar TV secara otomatis saat sesi sewa berakhir.
3. **Katalog Master Game & Inventaris Stik:** Menyediakan modul katalog permainan terpasang di setiap unit konsol dan pelacakan kondisi fisik kontroler DualSense.
4. **Pemberitahuan Otomatis WhatsApp:** Mengirimkan pesan pengingat booking dan tautan struk digital langsung ke nomor WhatsApp pelanggan melalui gateway resmi.
