<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TestingEnvironmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_ekstensi_pdo_sqlite_aktif(): void
    {
        $this->assertTrue(extension_loaded('pdo_sqlite'), 'Ekstensi pdo_sqlite wajib aktif untuk pengujian.');
    }

    public function test_koneksi_database_pengujian_memakai_sqlite_in_memory(): void
    {
        $connection = DB::connection();

        $this->assertSame('sqlite', $connection->getDriverName());
        $this->assertSame(':memory:', $connection->getDatabaseName());
    }
}
