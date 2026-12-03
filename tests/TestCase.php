<?php

namespace Tests;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Pengaman: trait reset database (RefreshDatabase, dsb.) menjalankan migrate:fresh
     * atau truncate. Tolak jika koneksi aktif bukan database khusus test, agar data
     * asli tidak pernah terhapus.
     */
    protected function setUpTraits()
    {
        $uses = class_uses_recursive(static::class);
        $resetsDatabase = isset($uses[RefreshDatabase::class])
            || isset($uses[DatabaseMigrations::class])
            || isset($uses[DatabaseTruncation::class]);

        if ($resetsDatabase) {
            $connection = config('database.default');
            $database = (string) config("database.connections.{$connection}.database");

            if ($database !== ':memory:' && !str_ends_with($database, '_testing')) {
                throw new RuntimeException(
                    "Test dihentikan: database '{$database}' bukan database test (*_testing). Periksa phpunit.xml."
                );
            }
        }

        return parent::setUpTraits();
    }
}
