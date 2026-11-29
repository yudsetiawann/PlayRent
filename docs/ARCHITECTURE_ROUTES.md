# ARSITEKTUR APLIKASI & SPESIFIKASI ROUTE — PLAYRENT

Dokumen ini memuat arsitektur folder kode sumber, konvensi penamaan, daftar route lengkap, controller, Form Request, Policy, Service, serta struktur template Blade antarmuka sistem PlayRent.

---

## 1. Arsitektur Struktur Folder Kode Sumber

Aplikasi menggunakan pola arsitektur *Clean MVC* dengan penambahan lapisan *Service Layer* untuk logika bisnis transaksi rental dan kalkulasi tarif:

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── AuthenticatedSessionController.php  (Login/Logout)
│   │   │   ├── RegisteredUserController.php        (Registrasi Pelanggan)
│   │   │   ├── PasswordResetLinkController.php     (Lupa Password)
│   │   │   └── NewPasswordController.php           (Reset Password Baru)
│   │   ├── Admin/
│   │   │   ├── UserController.php                  (CRUD User & Staf)
│   │   │   ├── RoleController.php                  (CRUD Role)
│   │   │   ├── RolePermissionController.php        (Pengaturan Checkbox Hak Akses via UI)
│   │   │   └── ReportController.php                (Laporan Keuangan & Ekspor PDF/Excel)
│   │   ├── Master/
│   │   │   ├── UnitController.php                  (CRUD Unit Konsol PS)
│   │   │   ├── UnitStatusController.php            (Update Cepat Status Maintenance)
│   │   │   ├── RentalPackageController.php         (CRUD Paket & Tarif Sewa)
│   │   │   ├── CustomerController.php              (CRUD Data Pelanggan)
│   │   │   └── GameController.php                  (CRUD Game & Relasi Unit - Opsional)
│   │   ├── Rental/
│   │   │   ├── RentalController.php                (Daftar, Detail, Tambah Sewa/Booking)
│   │   │   ├── RentalOperationController.php       (Mulai Sewa, Selesai, Batal, Perpanjang)
│   │   │   └── PaymentController.php               (Input Bayar Kasir & Unduh Struk PDF)
│   │   ├── Customer/
│   │   │   ├── CustomerPortalController.php        (Katalog Unit & Tarif Terbuka)
│   │   │   ├── CustomerBookingController.php       (Booking Online & Riwayat Sewa Mandiri)
│   │   │   └── CustomerProfileController.php       (Edit Profil & Password Pelanggan)
│   │   └── DashboardController.php                 (Pengarah Dashboard Sesuai Role)
│   ├── Requests/                                   (Form Request Validasi Lengkap)
│   │   ├── Master/
│   │   │   ├── StoreUnitRequest.php
│   │   │   ├── UpdateUnitRequest.php
│   │   │   ├── StoreRentalPackageRequest.php
│   │   │   ├── UpdateRentalPackageRequest.php
│   │   │   ├── StoreCustomerRequest.php
│   │   │   └── UpdateCustomerRequest.php
│   │   ├── Rental/
│   │   │   ├── StoreRentalRequest.php
│   │   │   ├── ExtendRentalRequest.php
│   │   │   ├── FinishRentalRequest.php
│   │   │   └── StorePaymentRequest.php
│   │   ├── Admin/
│   │   │   ├── StoreUserRequest.php
│   │   │   ├── UpdateUserRequest.php
│   │   │   ├── StoreRoleRequest.php
│   │   │   └── UpdateRolePermissionsRequest.php
│   │   └── Customer/
│   │       ├── StoreCustomerBookingRequest.php
│   │       └── UpdateCustomerProfileRequest.php
│   └── Middleware/
│       └── RoleRedirectMiddleware.php
├── Models/
│   ├── User.php
│   ├── Customer.php
│   ├── Unit.php
│   ├── RentalPackage.php
│   ├── Game.php
│   ├── Rental.php
│   └── Payment.php
├── Policies/
│   ├── RentalPolicy.php                            (Data Isolation Pelanggan)
│   └── CustomerPolicy.php
└── Services/
    ├── RentalScheduleService.php                   (Validasi Pencegahan Bentrok Jadwal)
    ├── RentalPricingService.php                    (Kalkulasi Biaya Pokok, Tambahan, & Denda)
    └── ReceiptPdfService.php                       (Generasi Struk Transaksi PDF)
```

---

## 2. Daftar Route Lengkap (Comprehensive Route List)

### 2.1. Rute Publik & Tamu (Guest)
| Method | URI | Route Name | Action Controller | Middleware | Deskripsi |
|:---|:---|:---|:---|:---|:---|
| `GET` | `/` | `home` | `CustomerPortalController@welcome` | `web` | Beranda promosi PlayRent |
| `GET` | `/katalog/unit` | `catalog.units` | `CustomerPortalController@units` | `web` | Katalog unit konsol real-time |
| `GET` | `/katalog/paket`| `catalog.packages` | `CustomerPortalController@packages` | `web` | Daftar tarif sewa transparan |
| `GET` | `/login` | `login` | `Auth\AuthenticatedSessionController@create` | `guest` | Form login |
| `POST` | `/login` | `login.store` | `Auth\AuthenticatedSessionController@store` | `guest` | Proses autentikasi login |
| `GET` | `/register` | `register` | `Auth\RegisteredUserController@create` | `guest` | Form registrasi pelanggan baru |
| `POST` | `/register` | `register.store` | `Auth\RegisteredUserController@store` | `guest` | Simpan akun pelanggan baru |
| `GET` | `/forgot-password` | `password.request` | `Auth\PasswordResetLinkController@create` | `guest` | Form lupa password |
| `POST` | `/forgot-password` | `password.email` | `Auth\PasswordResetLinkController@store` | `guest` | Kirim tautan reset password |
| `GET` | `/reset-password/{token}` | `password.reset` | `Auth\NewPasswordController@create` | `guest` | Form reset password baru |
| `POST` | `/reset-password` | `password.update` | `Auth\NewPasswordController@store` | `guest` | Simpan password baru |

### 2.2. Rute Bersama (Telah Login - Semua Role)
| Method | URI | Route Name | Action Controller | Middleware | Deskripsi |
|:---|:---|:---|:---|:---|:---|
| `POST` | `/logout` | `logout` | `Auth\AuthenticatedSessionController@destroy` | `auth` | Proses logout akun |
| `GET` | `/dashboard` | `dashboard` | `DashboardController@index` | `auth` | Pengarah tampilan dashboard sesuai role |
| `GET` | `/profile` | `profile.edit` | `CustomerProfileController@edit` | `auth` | Form profil & ganti kata sandi |
| `PUT` | `/profile` | `profile.update` | `CustomerProfileController@update` | `auth` | Simpan profil |
| `PUT` | `/profile/password` | `profile.password.update` | `CustomerProfileController@updatePassword`| `auth` | Simpan kata sandi baru |

### 2.3. Rute Khusus Portal Pelanggan (Role: Pelanggan)
| Method | URI | Route Name | Action Controller | Middleware / Permission | Deskripsi |
|:---|:---|:---|:---|:---|:---|
| `GET` | `/pelanggan/dashboard` | `customer.dashboard` | `DashboardController@customer` | `auth, role:pelanggan` | Dashboard pelanggan |
| `GET` | `/pelanggan/booking/baru` | `customer.bookings.create` | `CustomerBookingController@create` | `auth, role:pelanggan` | Form pemesanan booking online |
| `POST` | `/pelanggan/booking` | `customer.bookings.store` | `CustomerBookingController@store` | `auth, role:pelanggan` | Simpan booking mandiri |
| `GET` | `/pelanggan/riwayat-sewa` | `customer.bookings.index` | `CustomerBookingController@index` | `auth, role:pelanggan` | Daftar riwayat sewa milik sendiri |
| `GET` | `/pelanggan/riwayat-sewa/{rental}`| `customer.bookings.show` | `CustomerBookingController@show` | `auth, role:pelanggan` | Detail sewa (Dicek via Policy) |
| `POST`| `/pelanggan/riwayat-sewa/{rental}/batal`| `customer.bookings.cancel` | `CustomerBookingController@cancel` | `auth, role:pelanggan` | Batalkan sewa status pending |
| `GET` | `/pelanggan/struk/{payment}` | `customer.payments.receipt` | `PaymentController@receipt` | `auth, role:pelanggan` | Cetak/unduh struk sewa sendiri |

### 2.4. Rute Operasional Kasir & Admin (Role: Admin & Kasir)
| Method | URI | Route Name | Action Controller | Middleware / Permission | Deskripsi |
|:---|:---|:---|:---|:---|:---|
| `GET` | `/kasir/dashboard` | `cashier.dashboard` | `DashboardController@cashier` | `auth, role:kasir` | Dashboard staf kasir |
| `RESOURCE` | `/customers` | `customers.*` | `Master\CustomerController` | `auth, permission:customers.view` | CRUD data pelanggan (daftar, tambah, edit, detail) |
| `GET` | `/units` | `units.index` | `Master\UnitController@index` | `auth, permission:units.view` | Daftar unit konsol |
| `GET` | `/units/{unit}` | `units.show` | `Master\UnitController@show` | `auth, permission:units.view` | Detail unit konsol |
| `PATCH` | `/units/{unit}/status` | `units.status.update` | `Master\UnitStatusController@update` | `auth, permission:units.status.update` | Toggle status perawatan unit |
| `GET` | `/packages` | `packages.index` | `Master\RentalPackageController@index`| `auth, permission:packages.view` | Daftar paket & tarif sewa |
| `GET` | `/packages/{package}` | `packages.show` | `Master\RentalPackageController@show` | `auth, permission:packages.view` | Detail paket tarif |
| `GET` | `/rentals` | `rentals.index` | `Rental\RentalController@index` | `auth, permission:rentals.view` | Daftar semua transaksi sewa & filter |
| `GET` | `/rentals/create` | `rentals.create` | `Rental\RentalController@create` | `auth, permission:rentals.create` | Form sewa walk-in kasir |
| `POST` | `/rentals` | `rentals.store` | `Rental\RentalController@store` | `auth, permission:rentals.create` | Simpan sewa baru (cek bentrok jadwal) |
| `GET` | `/rentals/{rental}` | `rentals.show` | `Rental\RentalController@show` | `auth, permission:rentals.view` | Rincian lengkap transaksi sewa |
| `POST` | `/rentals/{rental}/start` | `rentals.start` | `Rental\RentalOperationController@start` | `auth, permission:rentals.start` | Mulai sesi sewa (status -> in_progress) |
| `POST` | `/rentals/{rental}/finish` | `rentals.finish` | `Rental\RentalOperationController@finish`| `auth, permission:rentals.finish` | Selesaikan sewa & kalkulasi denda telat |
| `POST` | `/rentals/{rental}/extend` | `rentals.extend` | `Rental\RentalOperationController@extend`| `auth, permission:rentals.extend` | Tambah jam sewa berjalan |
| `POST` | `/rentals/{rental}/cancel` | `rentals.cancel` | `Rental\RentalOperationController@cancel`| `auth, permission:rentals.cancel` | Batalkan sewa |
| `GET` | `/rentals/{rental}/pay` | `payments.create` | `Rental\PaymentController@create` | `auth, permission:payments.create` | Form penerimaan kasir |
| `POST` | `/rentals/{rental}/pay` | `payments.store` | `Rental\PaymentController@store` | `auth, permission:payments.create` | Simpan pembayaran & ubah status lunas |
| `GET` | `/payments/{payment}/receipt` | `payments.receipt` | `Rental\PaymentController@receipt` | `auth, permission:payments.receipt` | Download/Cetak PDF struk resmi |

### 2.5. Rute Khusus Administrator (Role: Admin)
| Method | URI | Route Name | Action Controller | Middleware / Permission | Deskripsi |
|:---|:---|:---|:---|:---|:---|
| `GET` | `/admin/dashboard` | `admin.dashboard` | `DashboardController@admin` | `auth, role:admin` | Dashboard analitik manajerial |
| `RESOURCE` | `/admin/users` | `admin.users.*` | `Admin\UserController` | `auth, permission:users.view` | CRUD manajemen user & staf |
| `RESOURCE` | `/admin/roles` | `admin.roles.*` | `Admin\RoleController` | `auth, permission:roles.view` | CRUD data peran pengguna |
| `GET` | `/admin/roles/{role}/permissions` | `admin.roles.permissions.edit` | `Admin\RolePermissionController@edit` | `auth, permission:permissions.manage` | Antarmuka checklist hak akses per role |
| `PUT` | `/admin/roles/{role}/permissions` | `admin.roles.permissions.update`| `Admin\RolePermissionController@update` | `auth, permission:permissions.manage` | Simpan perubahan permission role |
| `GET` | `/units/create` | `units.create` | `Master\UnitController@create` | `auth, permission:units.create` | Form konsol baru |
| `POST` | `/units` | `units.store` | `Master\UnitController@store` | `auth, permission:units.create` | Simpan konsol baru |
| `GET` | `/units/{unit}/edit` | `units.edit` | `Master\UnitController@edit` | `auth, permission:units.edit` | Form edit konsol |
| `PUT` | `/units/{unit}` | `units.update` | `Master\UnitController@update` | `auth, permission:units.edit` | Simpan update konsol |
| `DELETE` | `/units/{unit}` | `units.destroy` | `Master\UnitController@destroy` | `auth, permission:units.delete` | Hapus konsol (validasi riwayat) |
| `GET` | `/packages/create` | `packages.create` | `Master\RentalPackageController@create`| `auth, permission:packages.create` | Form paket tarif baru |
| `POST` | `/packages` | `packages.store` | `Master\RentalPackageController@store` | `auth, permission:packages.create` | Simpan paket baru |
| `GET` | `/packages/{package}/edit`| `packages.edit` | `Master\RentalPackageController@edit` | `auth, permission:packages.edit` | Form edit paket |
| `PUT` | `/packages/{package}` | `packages.update` | `Master\RentalPackageController@update`| `auth, permission:packages.edit` | Simpan update paket |
| `DELETE` | `/packages/{package}` | `packages.destroy` | `Master\RentalPackageController@destroy`| `auth, permission:packages.delete` | Hapus paket |
| `GET` | `/admin/reports` | `admin.reports.index` | `Admin\ReportController@index` | `auth, permission:reports.view` | Halaman filter laporan pendapatan |
| `GET` | `/admin/reports/export/pdf` | `admin.reports.pdf` | `Admin\ReportController@exportPdf` | `auth, permission:reports.export` | Unduh laporan transaksi PDF |
| `GET` | `/admin/reports/export/excel` | `admin.reports.excel` | `Admin\ReportController@exportExcel` | `auth, permission:reports.export` | Unduh laporan transaksi Excel/CSV |

---

## 3. Struktur Layout & Antarmuka Blade

Untuk menjaga konsistensi antarmuka berbahasa Indonesia yang bersih, responsif, dan elegan:
* `resources/views/layouts/`
  * `app.blade.php`: Layout induk utama (Sidebar, Topbar, Notifikasi Flash, Footer).
  * `guest.blade.php`: Layout halaman auth (Login, Register, Lupa Password).
  * `navigation.blade.php`: Komponen menu navigasi cerdas yang menyesuaikan hak akses pengguna (`@can` & `@role`).
  * `alerts.blade.php`: Komponen notifikasi sukses, error validasi, dan peringatan.
* `resources/views/errors/`
  * `403.blade.php`: Halaman larangan akses kustom ("403 - Akses Ditolak"). Menampilkan penjelasan hak akses dan tombol kembali ke dashboard.
  * `404.blade.php`: Halaman data tidak ditemukan ("404 - Halaman Tidak Ditemukan").
