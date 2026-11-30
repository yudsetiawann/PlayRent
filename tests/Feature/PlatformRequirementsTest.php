<?php

namespace Tests\Feature;

use Tests\TestCase;

class PlatformRequirementsTest extends TestCase
{
    /**
     * Memastikan composer.json mengunci platform target PHP 8.3 untuk kompatibilitas hosting
     * dan composer.lock tidak memuat paket produksi yang mewajibkan PHP >= 8.4.
     */
    public function test_composer_platform_php_is_configured_for_php_8_3(): void
    {
        $composerJsonPath = base_path('composer.json');
        $this->assertFileExists($composerJsonPath);

        $composer = json_decode(file_get_contents($composerJsonPath), true);
        $this->assertIsArray($composer);

        $platformPhp = $composer['config']['platform']['php'] ?? null;
        $this->assertNotNull($platformPhp, 'composer.json config.platform.php harus dikonfigurasi untuk mencegah resolusi dependensi yang melebihi PHP 8.3');
        $this->assertStringStartsWith('8.3', $platformPhp, 'composer.json config.platform.php harus bernilai 8.3.x');
    }

    /**
     * Memastikan tidak ada paket produksi di composer.lock yang membutuhkan PHP > 8.3.
     */
    public function test_composer_lock_packages_are_compatible_with_php_8_3(): void
    {
        $composerLockPath = base_path('composer.lock');
        $this->assertFileExists($composerLockPath);

        $lock = json_decode(file_get_contents($composerLockPath), true);
        $this->assertIsArray($lock);

        $incompatiblePackages = [];

        foreach ($lock['packages'] ?? [] as $pkg) {
            $name = $pkg['name'] ?? 'unknown';
            $phpReq = $pkg['require']['php'] ?? null;

            if ($phpReq && preg_match('/>=\s*8\.4/i', $phpReq)) {
                $incompatiblePackages[] = "{$name} requires {$phpReq}";
            }
        }

        $this->assertEmpty(
            $incompatiblePackages,
            'Paket produksi di composer.lock tidak boleh mewajibkan PHP >= 8.4: ' . implode(', ', $incompatiblePackages)
        );
    }
}
