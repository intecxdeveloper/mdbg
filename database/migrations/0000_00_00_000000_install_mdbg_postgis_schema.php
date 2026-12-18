<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Load the full MDBG PostGIS schema when starting from an empty database.
     * Data is loaded separately via `php artisan db:seed` or `mdbg:db-install`.
     */
    public function up(): void
    {
        if (Schema::hasTable('users') && $this->hasGisTable()) {
            return;
        }

        $schemaPath = database_path('schema/pgsql-schema.sql');
        if (! is_file($schemaPath)) {
            throw new RuntimeException("Missing schema file: {$schemaPath}");
        }

        DB::unprepared('CREATE EXTENSION IF NOT EXISTS postgis');
        $sql = file_get_contents($schemaPath);
        if ($sql === false || trim($sql) === '') {
            throw new RuntimeException('Schema SQL is empty.');
        }

        DB::unprepared($sql);
    }

    public function down(): void
    {
        // Destructive full rollback is intentionally not automated.
    }

    private function hasGisTable(): bool
    {
        try {
            return (bool) DB::selectOne("SELECT to_regclass('assessment.penilaian_shp') AS reg")?->reg;
        } catch (Throwable) {
            return false;
        }
    }
};
