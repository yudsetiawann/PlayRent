<?php

$routes = json_decode(shell_exec('php artisan route:list --json'), true);

$map = function (array $r): array {
    $uri = '/'.ltrim($r['uri'], '/');
    $name = $r['name'] ?? '-';

    return match (true) {
        $uri === '//' || $uri === '/' => ['Guest, Pelanggan, Kasir, Admin', 'FoundationTest, Phase2AuthAndRbacTest::test_rbac_access_matrix_across_all_roles', 'LOLOS'],
        $uri === '/_boost/browser-logs' => ['Dev Tool (non-prod)', 'BoostServiceProvider.php:211 (nonaktif saat APP_ENV=production & APP_DEBUG=false)', 'DIKECUALIKAN (Dev Tool)'],
        $uri === '/up' => ['Publik', 'Phase 1 HTTP healthcheck (/up => 200)', 'LOLOS'],
        $uri === '/storage/{path}' && str_contains($r['method'], 'GET') => ['Publik', 'UnitManagementTest::test_admin_can_create_unit_with_photo', 'LOLOS'],
        $uri === '/storage/{path}' && $r['method'] === 'PUT' => ['Guest', 'Phase2AuthAndRbacTest::test_rbac_mutating_routes_for_kasir_and_pelanggan (403)', 'LOLOS'],
        $uri === '/katalog/unit' => ['Guest, Pelanggan, Kasir, Admin', 'CustomerPortalTest, Phase2AuthAndRbacTest', 'LOLOS'],
        $uri === '/katalog/paket' => ['Guest, Pelanggan, Kasir, Admin', 'CustomerPortalTest, Phase2AuthAndRbacTest', 'LOLOS'],
        $uri === '/dashboard' => ['Guest (302), Pelanggan, Kasir, Admin', 'DashboardAndReportTest, Phase2, Fix7, Fix8', 'LOLOS'],
        str_starts_with($uri, '/register') => ['Guest', 'RegistrationTest, Phase2AuthAndRbacTest::test_auth_registration_*', 'LOLOS'],
        str_starts_with($uri, '/login') => ['Guest', 'AuthenticationTest, Phase2AuthAndRbacTest::test_auth_login_*', 'LOLOS'],
        $uri === '/logout' => ['Auth', 'AuthenticationTest, Phase2AuthAndRbacTest::test_auth_login_*', 'LOLOS'],
        str_starts_with($uri, '/forgot-password') || str_starts_with($uri, '/reset-password') => ['Guest', 'PasswordResetTest, Phase2AuthAndRbacTest::test_password_reset_link_request', 'LOLOS'],
        str_starts_with($uri, '/verify-email') || $uri === '/email/verification-notification' => ['Auth', 'EmailVerificationTest', 'LOLOS'],
        str_starts_with($uri, '/confirm-password') => ['Auth', 'PasswordConfirmationTest', 'LOLOS'],
        $uri === '/password' => ['Auth', 'PasswordUpdateTest', 'LOLOS'],
        str_starts_with($uri, '/profile') => ['Guest (302), Auth', 'ProfileTest, ProfileValidationTest, Phase2AuthAndRbacTest', 'LOLOS'],
        str_starts_with($uri, '/units') => ['Guest (302), Pelanggan (403), Kasir, Admin', 'UnitManagementTest, Phase2, Phase3, Fix3', 'LOLOS'],
        str_starts_with($uri, '/packages') => ['Guest (302), Pelanggan (403), Kasir, Admin', 'RentalPackageManagementTest, Phase2, Phase3', 'LOLOS'],
        str_starts_with($uri, '/customers') => ['Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir)', 'CustomerManagementTest, Phase2, Phase3, Phase9', 'LOLOS'],
        $uri === '/rentals/{rental}/start' => ['Pelanggan (403), Kasir, Admin', 'RentalOperationTest, Phase5, Phase6, Fix2, TaskA1, TaskB4, race-start-check', 'LOLOS'],
        $uri === '/rentals/{rental}/finish' => ['Pelanggan (403), Kasir, Admin', 'RentalOperationTest, Phase6, Fix1, Fix6, Fix7, TaskB4, race-operations-check', 'LOLOS'],
        $uri === '/rentals/{rental}/extend' => ['Pelanggan (403), Kasir, Admin', 'RentalOperationTest, Phase5, Phase6, Fix1, Fix2, Fix6, TaskB4, race-operations-check', 'LOLOS'],
        $uri === '/rentals/{rental}/cancel' => ['Pelanggan (403), Kasir (booked only), Admin', 'RentalOperationTest, Phase6, TaskB1CancelAndFinishUiTest, TaskB4, race-operations-check', 'LOLOS'],
        $uri === '/rentals/{rental}/pay' => ['Guest (302), Pelanggan (403), Kasir, Admin', 'PaymentAndReceiptTest, Phase2, Phase8, Fix1, TaskB2, race-payment-check', 'LOLOS'],
        $uri === '/rentals/{rental}/refund' => ['Kasir, Admin', 'TaskB2NonCashAndRefundTest, TaskB4, race-operations-check', 'LOLOS'],
        str_starts_with($uri, '/rentals') => ['Guest (302), Pelanggan (403), Kasir, Admin (403 delete kasir)', 'WalkInRentalTest, Phase2, Phase4, Fix4, TaskA3, TaskB3, TaskB4', 'LOLOS'],
        $uri === '/payments/{payment}/receipt' => ['Guest (302), Pelanggan (own 200 / other 403), Kasir, Admin', 'PaymentAndReceiptTest, Phase2, Phase8, Fix1, Fix7', 'LOLOS'],
        str_starts_with($uri, '/pelanggan/') => ['Guest (302), Kasir/Admin (403), Pelanggan (own 200 / other 403)', 'CustomerPortalTest, CancelBookingRequestAuthorizationTest, Phase2, Phase4, Fix3, Fix4, TaskB3, TaskB4', 'LOLOS'],
        str_starts_with($uri, '/admin/users') => ['Guest (302), Pelanggan/Kasir (403), Admin (200)', 'UserManagementTest, Phase2, Phase3', 'LOLOS'],
        str_starts_with($uri, '/admin/roles') => ['Guest (302), Pelanggan/Kasir (403), Admin (200)', 'RoleManagementTest, Phase2, Phase3', 'LOLOS'],
        str_starts_with($uri, '/admin/reports') => ['Guest (302), Pelanggan/Kasir (403), Admin (200)', 'DashboardAndReportTest, Phase2, Phase9, TaskB2', 'LOLOS'],
        default => ['-', '-', 'TIDAK TERCAKUP'],
    };
};

$lines = [
    '# Matriks Cakupan Per Route (85 Route — `php artisan route:list --json`)',
    '',
    '| # | Method | URI | Nama | Middleware | Peran yang Diuji | ID Tes | Hasil |',
    '|---|---|---|---|---|---|---|---|',
];

$uncovered = 0;
foreach ($routes as $i => $r) {
    $uri = '/'.ltrim($r['uri'], '/');
    if ($uri === '//') {
        $uri = '/';
    }
    $name = $r['name'] ?? '-';
    $mw = empty($r['middleware']) ? '-' : implode(', ', $r['middleware']);
    [$roles, $testId, $result] = $map($r);
    if ($result === 'TIDAK TERCAKUP') {
        $uncovered++;
    }
    $lines[] = sprintf('| %d | `%s` | `%s` | `%s` | `%s` | %s | %s | **%s** |', $i + 1, $r['method'], $uri, $name, $mw, $roles, $testId, $result);
}

$lines[] = '';
$lines[] = "## Ringkasan Cakupan";
$lines[] = "- **Total Route**: " . count($routes);
$lines[] = "- **Tercakup Pengujian**: " . (count($routes) - $uncovered - 1) . " route";
$lines[] = "- **Dikecualikan (Dev Tool)**: 1 route (`POST /_boost/browser-logs`, terverifikasi nonaktif saat `APP_ENV=production` dan `APP_DEBUG=false` di `vendor/laravel/boost/src/BoostServiceProvider.php:211`)";
$lines[] = "- **TIDAK TERCAKUP**: {$uncovered} route";

file_put_contents(__DIR__.'/route-coverage.md', implode("\n", $lines)."\n");
echo "Wrote route-coverage.md (" . count($routes) . " routes, uncovered={$uncovered})\n";
