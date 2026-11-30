<?php

namespace Tests\Feature;

use Tests\TestCase;

class DocumentationAccuracyTest extends TestCase
{
    /**
     * Memastikan dokumen tidak memuat rute fiktif 404.
     */
    public function test_documentation_does_not_contain_fictional_404_routes(): void
    {
        $docsDir = base_path('docs');
        $files = glob($docsDir . '/*.md');

        $fictionalRoutes = [
            '/admin/dashboard',
            '/cashier/dashboard',
            '/customer/dashboard',
            '/pelanggan/booking/saya',
        ];

        foreach ($files as $file) {
            $filename = basename($file);
            // Lewati AUDIT_REPORT.md karena dokumen audit sengaja mencatat temuan ini sebagai bukti
            if ($filename === 'AUDIT_REPORT.md') {
                continue;
            }

            $content = file_get_contents($file);
            foreach ($fictionalRoutes as $route) {
                $this->assertStringNotContainsString(
                    $route,
                    $content,
                    "Dokumen {$filename} tidak boleh memuat rute fiktif '{$route}'"
                );
            }
        }
    }

    /**
     * Memastikan dokumen tidak memuat nama tabel salah atau entitas fiktif.
     */
    public function test_documentation_does_not_contain_fictional_tables_or_controllers(): void
    {
        $docsDir = base_path('docs');
        $files = glob($docsDir . '/*.md');

        $fictionalTerms = [
            'playstation_units',
            'PlaystationUnitController',
            'game_unit',
        ];

        foreach ($files as $file) {
            $filename = basename($file);
            if ($filename === 'AUDIT_REPORT.md') {
                continue;
            }

            $content = file_get_contents($file);
            foreach ($fictionalTerms as $term) {
                $this->assertStringNotContainsString(
                    $term,
                    $content,
                    "Dokumen {$filename} tidak boleh memuat istilah/entitas fiktif '{$term}'"
                );
            }
        }
    }

    /**
     * Memastikan dokumen deployment dan demo cheatsheet tidak memuat klaim palsu.
     */
    public function test_documentation_does_not_contain_false_platform_claims(): void
    {
        $deployGuide = base_path('docs/DEPLOYMENT_GUIDE.md');
        if (file_exists($deployGuide)) {
            $deployContent = file_get_contents($deployGuide);
            $this->assertStringNotContainsString('PHP >= 8.2', $deployContent, 'DEPLOYMENT_GUIDE.md harus menyatakan PHP >= 8.3 sesuai composer.json');
        }

        $cheatsheet = base_path('docs/LIVE_DEMO_CHEATSHEET.md');
        if (file_exists($cheatsheet)) {
            $cheatContent = file_get_contents($cheatsheet);
            $this->assertStringNotContainsString('Pest', $cheatContent, 'LIVE_DEMO_CHEATSHEET.md tidak boleh mengklaim framework Pest yang tidak terpasang');
        }
    }
}
