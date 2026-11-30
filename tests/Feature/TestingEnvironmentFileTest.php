<?php

namespace Tests\Feature;

use Tests\TestCase;

class TestingEnvironmentFileTest extends TestCase
{
    /**
     * Memastikan file .env.testing eksplisit tersedia di root proyek
     * untuk melindungi basis data demo dari risiko eksekusi perintah pengujian tanpa flag phpunit.
     */
    public function test_env_testing_file_exists_and_configured_with_isolated_database(): void
    {
        $envTestingPath = base_path('.env.testing');
        $this->assertFileExists($envTestingPath, 'File .env.testing wajib ada di root proyek demi isolasi lingkungan uji');

        $content = file_get_contents($envTestingPath);
        $this->assertStringContainsString('APP_ENV=testing', $content);
        $this->assertStringContainsString('DB_CONNECTION=sqlite', $content);
        $this->assertStringContainsString('DB_DATABASE=:memory:', $content);
    }
}
