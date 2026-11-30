<?php

namespace Tests\Feature;

use Tests\TestCase;

class DatabaseDumpTest extends TestCase
{
    /**
     * Pastikan database/playrent.sql portabel dan tidak mengandung statement CREATE DATABASE atau USE
     * yang merusak impor pada hosting cPanel dengan nama basis data ter-prefix.
     */
    public function test_sql_dump_does_not_contain_hardcoded_create_database_or_use_statements(): void
    {
        $dumpPath = base_path('database/playrent.sql');
        $this->assertFileExists($dumpPath);

        $content = file_get_contents($dumpPath);

        $this->assertDoesNotMatchRegularExpression('/CREATE\s+DATABASE/i', $content, 'playrent.sql tidak boleh memuat statement CREATE DATABASE');
        $this->assertDoesNotMatchRegularExpression('/USE\s+[`\'"]?[a-zA-Z0-9_\-]+[`\'"]?;/i', $content, 'playrent.sql tidak boleh memuat statement USE database');
    }
}
