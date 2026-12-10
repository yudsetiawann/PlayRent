# Matriks Cakupan Per Route (85 Route — `php artisan route:list --json`)

| # | Method | URI | Nama | Middleware | Peran yang Diuji | ID Tes | Hasil |
|---|---|---|---|---|---|---|---|
| 1 | `GET|HEAD` | `/` | `-` | `web` | Guest, Pelanggan, Kasir, Admin | FoundationTest, Phase2AuthAndRbacTest::test_rbac_access_matrix_across_all_roles | **LOLOS** |
| 2 | `POST` | `/_boost/browser-logs` | `boost.browser-logs` | `-` | Dev Tool (non-prod) | BoostServiceProvider.php:211 (nonaktif saat APP_ENV=production & APP_DEBUG=false) | **DIKECUALIKAN (Dev Tool)** |
| 3 | `GET|HEAD` | `/admin/reports` | `admin.reports.index` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | DashboardAndReportTest, Phase2, Phase9, TaskB2 | **LOLOS** |
| 4 | `GET|HEAD` | `/admin/reports/excel` | `admin.reports.excel` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | DashboardAndReportTest, Phase2, Phase9, TaskB2 | **LOLOS** |
| 5 | `GET|HEAD` | `/admin/reports/pdf` | `admin.reports.pdf` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | DashboardAndReportTest, Phase2, Phase9, TaskB2 | **LOLOS** |
| 6 | `GET|HEAD` | `/admin/roles` | `admin.roles.index` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | RoleManagementTest, Phase2, Phase3 | **LOLOS** |
| 7 | `POST` | `/admin/roles` | `admin.roles.store` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | RoleManagementTest, Phase2, Phase3 | **LOLOS** |
| 8 | `GET|HEAD` | `/admin/roles/create` | `admin.roles.create` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | RoleManagementTest, Phase2, Phase3 | **LOLOS** |
| 9 | `GET|HEAD` | `/admin/roles/{role}` | `admin.roles.show` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | RoleManagementTest, Phase2, Phase3 | **LOLOS** |
| 10 | `PUT|PATCH` | `/admin/roles/{role}` | `admin.roles.update` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | RoleManagementTest, Phase2, Phase3 | **LOLOS** |
| 11 | `DELETE` | `/admin/roles/{role}` | `admin.roles.destroy` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | RoleManagementTest, Phase2, Phase3 | **LOLOS** |
| 12 | `GET|HEAD` | `/admin/roles/{role}/edit` | `admin.roles.edit` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | RoleManagementTest, Phase2, Phase3 | **LOLOS** |
| 13 | `GET|HEAD` | `/admin/users` | `admin.users.index` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | UserManagementTest, Phase2, Phase3 | **LOLOS** |
| 14 | `POST` | `/admin/users` | `admin.users.store` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | UserManagementTest, Phase2, Phase3 | **LOLOS** |
| 15 | `GET|HEAD` | `/admin/users/create` | `admin.users.create` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | UserManagementTest, Phase2, Phase3 | **LOLOS** |
| 16 | `GET|HEAD` | `/admin/users/{user}` | `admin.users.show` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | UserManagementTest, Phase2, Phase3 | **LOLOS** |
| 17 | `PUT|PATCH` | `/admin/users/{user}` | `admin.users.update` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | UserManagementTest, Phase2, Phase3 | **LOLOS** |
| 18 | `DELETE` | `/admin/users/{user}` | `admin.users.destroy` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | UserManagementTest, Phase2, Phase3 | **LOLOS** |
| 19 | `GET|HEAD` | `/admin/users/{user}/edit` | `admin.users.edit` | `web, auth, role:admin` | Guest (302), Pelanggan/Kasir (403), Admin (200) | UserManagementTest, Phase2, Phase3 | **LOLOS** |
| 20 | `GET|HEAD` | `/confirm-password` | `password.confirm` | `web, auth` | Auth | PasswordConfirmationTest | **LOLOS** |
| 21 | `POST` | `/confirm-password` | `-` | `web, auth` | Auth | PasswordConfirmationTest | **LOLOS** |
| 22 | `GET|HEAD` | `/customers` | `customers.index` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | CustomerManagementTest, Phase2, Phase3, Phase9 | **LOLOS** |
| 23 | `POST` | `/customers` | `customers.store` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | CustomerManagementTest, Phase2, Phase3, Phase9 | **LOLOS** |
| 24 | `GET|HEAD` | `/customers/create` | `customers.create` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | CustomerManagementTest, Phase2, Phase3, Phase9 | **LOLOS** |
| 25 | `GET|HEAD` | `/customers/{customer}` | `customers.show` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | CustomerManagementTest, Phase2, Phase3, Phase9 | **LOLOS** |
| 26 | `PUT|PATCH` | `/customers/{customer}` | `customers.update` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | CustomerManagementTest, Phase2, Phase3, Phase9 | **LOLOS** |
| 27 | `DELETE` | `/customers/{customer}` | `customers.destroy` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | CustomerManagementTest, Phase2, Phase3, Phase9 | **LOLOS** |
| 28 | `GET|HEAD` | `/customers/{customer}/edit` | `customers.edit` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | CustomerManagementTest, Phase2, Phase3, Phase9 | **LOLOS** |
| 29 | `GET|HEAD` | `/dashboard` | `dashboard` | `web, auth, verified` | Guest (302), Pelanggan, Kasir, Admin | DashboardAndReportTest, Phase2, Fix7, Fix8 | **LOLOS** |
| 30 | `POST` | `/email/verification-notification` | `verification.send` | `web, auth, throttle:6,1` | Auth | EmailVerificationTest | **LOLOS** |
| 31 | `GET|HEAD` | `/forgot-password` | `password.request` | `web, guest` | Guest | PasswordResetTest, Phase2AuthAndRbacTest::test_password_reset_link_request | **LOLOS** |
| 32 | `POST` | `/forgot-password` | `password.email` | `web, guest` | Guest | PasswordResetTest, Phase2AuthAndRbacTest::test_password_reset_link_request | **LOLOS** |
| 33 | `GET|HEAD` | `/katalog/paket` | `catalog.packages` | `web` | Guest, Pelanggan, Kasir, Admin | CustomerPortalTest, Phase2AuthAndRbacTest | **LOLOS** |
| 34 | `GET|HEAD` | `/katalog/unit` | `catalog.units` | `web` | Guest, Pelanggan, Kasir, Admin | CustomerPortalTest, Phase2AuthAndRbacTest | **LOLOS** |
| 35 | `GET|HEAD` | `/login` | `login` | `web, guest` | Guest | AuthenticationTest, Phase2AuthAndRbacTest::test_auth_login_* | **LOLOS** |
| 36 | `POST` | `/login` | `-` | `web, guest` | Guest | AuthenticationTest, Phase2AuthAndRbacTest::test_auth_login_* | **LOLOS** |
| 37 | `POST` | `/logout` | `logout` | `web, auth` | Auth | AuthenticationTest, Phase2AuthAndRbacTest::test_auth_login_* | **LOLOS** |
| 38 | `GET|HEAD` | `/packages` | `packages.index` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | RentalPackageManagementTest, Phase2, Phase3 | **LOLOS** |
| 39 | `POST` | `/packages` | `packages.store` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | RentalPackageManagementTest, Phase2, Phase3 | **LOLOS** |
| 40 | `GET|HEAD` | `/packages/create` | `packages.create` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | RentalPackageManagementTest, Phase2, Phase3 | **LOLOS** |
| 41 | `GET|HEAD` | `/packages/{package}` | `packages.show` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | RentalPackageManagementTest, Phase2, Phase3 | **LOLOS** |
| 42 | `PUT|PATCH` | `/packages/{package}` | `packages.update` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | RentalPackageManagementTest, Phase2, Phase3 | **LOLOS** |
| 43 | `DELETE` | `/packages/{package}` | `packages.destroy` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | RentalPackageManagementTest, Phase2, Phase3 | **LOLOS** |
| 44 | `GET|HEAD` | `/packages/{package}/edit` | `packages.edit` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | RentalPackageManagementTest, Phase2, Phase3 | **LOLOS** |
| 45 | `PUT` | `/password` | `password.update` | `web, auth` | Auth | PasswordUpdateTest | **LOLOS** |
| 46 | `GET|HEAD` | `/payments/{payment}/receipt` | `payments.receipt` | `web, auth` | Guest (302), Pelanggan (own 200 / other 403), Kasir, Admin | PaymentAndReceiptTest, Phase2, Phase8, Fix1, Fix7 | **LOLOS** |
| 47 | `POST` | `/pelanggan/booking` | `customer.bookings.store` | `web, auth, role:pelanggan` | Guest (302), Kasir/Admin (403), Pelanggan (own 200 / other 403) | CustomerPortalTest, CancelBookingRequestAuthorizationTest, Phase2, Phase4, Fix3, Fix4, TaskB3, TaskB4 | **LOLOS** |
| 48 | `GET|HEAD` | `/pelanggan/booking/baru` | `customer.bookings.create` | `web, auth, role:pelanggan` | Guest (302), Kasir/Admin (403), Pelanggan (own 200 / other 403) | CustomerPortalTest, CancelBookingRequestAuthorizationTest, Phase2, Phase4, Fix3, Fix4, TaskB3, TaskB4 | **LOLOS** |
| 49 | `GET|HEAD` | `/pelanggan/riwayat-sewa` | `customer.bookings.index` | `web, auth, role:pelanggan` | Guest (302), Kasir/Admin (403), Pelanggan (own 200 / other 403) | CustomerPortalTest, CancelBookingRequestAuthorizationTest, Phase2, Phase4, Fix3, Fix4, TaskB3, TaskB4 | **LOLOS** |
| 50 | `GET|HEAD` | `/pelanggan/riwayat-sewa/{rental}` | `customer.bookings.show` | `web, auth, role:pelanggan` | Guest (302), Kasir/Admin (403), Pelanggan (own 200 / other 403) | CustomerPortalTest, CancelBookingRequestAuthorizationTest, Phase2, Phase4, Fix3, Fix4, TaskB3, TaskB4 | **LOLOS** |
| 51 | `POST` | `/pelanggan/riwayat-sewa/{rental}/batal` | `customer.bookings.cancel` | `web, auth, role:pelanggan` | Guest (302), Kasir/Admin (403), Pelanggan (own 200 / other 403) | CustomerPortalTest, CancelBookingRequestAuthorizationTest, Phase2, Phase4, Fix3, Fix4, TaskB3, TaskB4 | **LOLOS** |
| 52 | `GET|HEAD` | `/profile` | `profile.edit` | `web, auth` | Guest (302), Auth | ProfileTest, ProfileValidationTest, Phase2AuthAndRbacTest | **LOLOS** |
| 53 | `PATCH` | `/profile` | `profile.update` | `web, auth` | Guest (302), Auth | ProfileTest, ProfileValidationTest, Phase2AuthAndRbacTest | **LOLOS** |
| 54 | `DELETE` | `/profile` | `profile.destroy` | `web, auth` | Guest (302), Auth | ProfileTest, ProfileValidationTest, Phase2AuthAndRbacTest | **LOLOS** |
| 55 | `GET|HEAD` | `/register` | `register` | `web, guest` | Guest | RegistrationTest, Phase2AuthAndRbacTest::test_auth_registration_* | **LOLOS** |
| 56 | `POST` | `/register` | `-` | `web, guest` | Guest | RegistrationTest, Phase2AuthAndRbacTest::test_auth_registration_* | **LOLOS** |
| 57 | `GET|HEAD` | `/rentals` | `rentals.index` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | WalkInRentalTest, Phase2, Phase4, Fix4, TaskA3, TaskB3, TaskB4 | **LOLOS** |
| 58 | `POST` | `/rentals` | `rentals.store` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | WalkInRentalTest, Phase2, Phase4, Fix4, TaskA3, TaskB3, TaskB4 | **LOLOS** |
| 59 | `GET|HEAD` | `/rentals/create` | `rentals.create` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | WalkInRentalTest, Phase2, Phase4, Fix4, TaskA3, TaskB3, TaskB4 | **LOLOS** |
| 60 | `GET|HEAD` | `/rentals/{rental}` | `rentals.show` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | WalkInRentalTest, Phase2, Phase4, Fix4, TaskA3, TaskB3, TaskB4 | **LOLOS** |
| 61 | `PUT|PATCH` | `/rentals/{rental}` | `rentals.update` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | WalkInRentalTest, Phase2, Phase4, Fix4, TaskA3, TaskB3, TaskB4 | **LOLOS** |
| 62 | `DELETE` | `/rentals/{rental}` | `rentals.destroy` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | WalkInRentalTest, Phase2, Phase4, Fix4, TaskA3, TaskB3, TaskB4 | **LOLOS** |
| 63 | `POST` | `/rentals/{rental}/cancel` | `rentals.cancel` | `web, auth, role:admin|kasir` | Pelanggan (403), Kasir (booked only), Admin | RentalOperationTest, Phase6, TaskB1CancelAndFinishUiTest, TaskB4, race-operations-check | **LOLOS** |
| 64 | `GET|HEAD` | `/rentals/{rental}/edit` | `rentals.edit` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir) | WalkInRentalTest, Phase2, Phase4, Fix4, TaskA3, TaskB3, TaskB4 | **LOLOS** |
| 65 | `POST` | `/rentals/{rental}/extend` | `rentals.extend` | `web, auth, role:admin|kasir` | Pelanggan (403), Kasir, Admin | RentalOperationTest, Phase5, Phase6, Fix1, Fix2, Fix6, TaskB4, race-operations-check | **LOLOS** |
| 66 | `POST` | `/rentals/{rental}/finish` | `rentals.finish` | `web, auth, role:admin|kasir` | Pelanggan (403), Kasir, Admin | RentalOperationTest, Phase6, Fix1, Fix6, Fix7, TaskB4, race-operations-check | **LOLOS** |
| 67 | `GET|HEAD` | `/rentals/{rental}/pay` | `payments.create` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | PaymentAndReceiptTest, Phase2, Phase8, Fix1, TaskB2, race-payment-check | **LOLOS** |
| 68 | `POST` | `/rentals/{rental}/pay` | `payments.store` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | PaymentAndReceiptTest, Phase2, Phase8, Fix1, TaskB2, race-payment-check | **LOLOS** |
| 69 | `POST` | `/rentals/{rental}/refund` | `payments.refund` | `web, auth, role:admin|kasir` | Kasir, Admin | TaskB2NonCashAndRefundTest, TaskB4, race-operations-check | **LOLOS** |
| 70 | `POST` | `/rentals/{rental}/start` | `rentals.start` | `web, auth, role:admin|kasir` | Pelanggan (403), Kasir, Admin | RentalOperationTest, Phase5, Phase6, Fix2, TaskA1, TaskB4, race-start-check | **LOLOS** |
| 71 | `POST` | `/reset-password` | `password.store` | `web, guest` | Guest | PasswordResetTest, Phase2AuthAndRbacTest::test_password_reset_link_request | **LOLOS** |
| 72 | `GET|HEAD` | `/reset-password/{token}` | `password.reset` | `web, guest` | Guest | PasswordResetTest, Phase2AuthAndRbacTest::test_password_reset_link_request | **LOLOS** |
| 73 | `GET|HEAD` | `/storage/{path}` | `storage.local` | `-` | Publik | UnitManagementTest::test_admin_can_create_unit_with_photo | **LOLOS** |
| 74 | `PUT` | `/storage/{path}` | `storage.local.upload` | `-` | Guest | Phase2AuthAndRbacTest::test_rbac_mutating_routes_for_kasir_and_pelanggan (403) | **LOLOS** |
| 75 | `GET|HEAD` | `/units` | `units.index` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | UnitManagementTest, Phase2, Phase3, Fix3 | **LOLOS** |
| 76 | `POST` | `/units` | `units.store` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | UnitManagementTest, Phase2, Phase3, Fix3 | **LOLOS** |
| 77 | `GET|HEAD` | `/units/create` | `units.create` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | UnitManagementTest, Phase2, Phase3, Fix3 | **LOLOS** |
| 78 | `GET|HEAD` | `/units/{unit}` | `units.show` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | UnitManagementTest, Phase2, Phase3, Fix3 | **LOLOS** |
| 79 | `PUT|PATCH` | `/units/{unit}` | `units.update` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | UnitManagementTest, Phase2, Phase3, Fix3 | **LOLOS** |
| 80 | `DELETE` | `/units/{unit}` | `units.destroy` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | UnitManagementTest, Phase2, Phase3, Fix3 | **LOLOS** |
| 81 | `GET|HEAD` | `/units/{unit}/edit` | `units.edit` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | UnitManagementTest, Phase2, Phase3, Fix3 | **LOLOS** |
| 82 | `PATCH` | `/units/{unit}/status` | `units.status.update` | `web, auth, role:admin|kasir` | Guest (302), Pelanggan (403), Kasir, Admin | UnitManagementTest, Phase2, Phase3, Fix3 | **LOLOS** |
| 83 | `GET|HEAD` | `/up` | `-` | `-` | Publik | Phase 1 HTTP healthcheck (/up => 200) | **LOLOS** |
| 84 | `GET|HEAD` | `/verify-email` | `verification.notice` | `web, auth` | Auth | EmailVerificationTest | **LOLOS** |
| 85 | `GET|HEAD` | `/verify-email/{id}/{hash}` | `verification.verify` | `web, auth, signed, throttle:6,1` | Auth | EmailVerificationTest | **LOLOS** |

## Ringkasan Cakupan
- **Total Route**: 85
- **Tercakup Pengujian**: 84 route
- **Dikecualikan (Dev Tool)**: 1 route (`POST /_boost/browser-logs`, terverifikasi nonaktif saat `APP_ENV=production` dan `APP_DEBUG=false` di `vendor/laravel/boost/src/BoostServiceProvider.php:211`)
- **TIDAK TERCAKUP**: 0 route
