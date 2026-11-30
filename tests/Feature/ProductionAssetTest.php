<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProductionAssetTest extends TestCase
{
    /**
     * Memastikan .gitignore tidak mengabaikan direktori /public/build
     * agar aset frontend hasil kompilasi tersedia langsung untuk hosting tanpa Node.js / NPM.
     */
    public function test_gitignore_does_not_exclude_public_build(): void
    {
        $gitignorePath = base_path('.gitignore');
        $this->assertFileExists($gitignorePath);

        $content = file_get_contents($gitignorePath);
        $this->assertDoesNotMatchRegularExpression(
            '/^\/?public\/build\b/m',
            $content,
            '.gitignore tidak boleh mengabaikan direktori /public/build demi kesiapan hosting shared cPanel'
        );
    }

    /**
     * Memastikan public/build/manifest.json ada dan valid.
     */
    public function test_public_build_manifest_exists_and_is_valid(): void
    {
        $manifestPath = public_path('build/manifest.json');
        $this->assertFileExists($manifestPath, 'File public/build/manifest.json harus ada');

        $manifest = json_decode(file_get_contents($manifestPath), true);
        $this->assertIsArray($manifest, 'Manifest build Vite harus berformat JSON valid');
        $this->assertNotEmpty($manifest, 'Manifest build Vite tidak boleh kosong');
    }
}
