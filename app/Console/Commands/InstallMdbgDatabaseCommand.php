<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class InstallMdbgDatabaseCommand extends Command
{
    protected $signature = 'mdbg:db-install
                            {--schema-only : Load schema only, skip seed data}
                            {--data-only : Restore seed data only (schema must already exist)}
                            {--force : Run without confirmation}';

    protected $description = 'Install MDBG PostGIS schema and seed GIS data (migrate + seed equivalent)';

    public function handle(): int
    {
        $schemaOnly = (bool) $this->option('schema-only');
        $dataOnly = (bool) $this->option('data-only');

        if (! $this->option('force') && ! $this->confirm('This will load the MDBG schema/data into the configured database. Continue?', true)) {
            return self::SUCCESS;
        }

        $schemaPath = database_path('schema/pgsql-schema.sql');
        $dumpPath = database_path('seeders/dumps/mdbg_data.dump');

        if (! $dataOnly && ! is_file($schemaPath)) {
            $this->error("Missing schema file: {$schemaPath}");

            return self::FAILURE;
        }

        if (! $schemaOnly && ! is_file($dumpPath)) {
            $this->error("Missing seed dump: {$dumpPath}");

            return self::FAILURE;
        }

        try {
            if (! $dataOnly) {
                $this->info('Loading PostGIS schema...');
                $this->loadSchema($schemaPath);
                $this->info('Schema loaded.');
                $this->markMigrationsRan();
            }

            if (! $schemaOnly) {
                $this->info('Restoring seed data (this may take a few minutes)...');
                $this->restoreData($dumpPath);
                $this->info('Seed data restored.');
            }

            $this->components->info('MDBG database install complete.');

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }

    private function loadSchema(string $schemaPath): void
    {
        $sql = file_get_contents($schemaPath);
        if ($sql === false || trim($sql) === '') {
            throw new \RuntimeException('Schema SQL is empty.');
        }

        // Ensure PostGIS is available before schema objects that depend on geometry.
        DB::unprepared('CREATE EXTENSION IF NOT EXISTS postgis');
        DB::unprepared($sql);
    }

    private function restoreData(string $dumpPath): void
    {
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");

        $host = $config['host'] ?? '127.0.0.1';
        $port = (string) ($config['port'] ?? '5432');
        $database = $config['database'] ?? '';
        $username = $config['username'] ?? '';
        $password = $config['password'] ?? '';

        if ($database === '' || $username === '') {
            throw new \RuntimeException('Database connection is not configured in .env');
        }

        $pgRestore = trim((string) shell_exec('command -v pg_restore')) ?: 'pg_restore';
        $command = sprintf(
            'PGPASSWORD=%s %s --no-owner --no-acl --data-only --disable-triggers -h %s -p %s -U %s -d %s %s 2>&1',
            escapeshellarg($password),
            escapeshellcmd($pgRestore),
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            escapeshellarg($database),
            escapeshellarg($dumpPath)
        );

        $output = [];
        $exitCode = 0;
        exec($command, $output, $exitCode);

        // pg_restore often returns 1 for ignorable warnings (e.g. missing optional tables).
        if ($exitCode > 1) {
            throw new \RuntimeException("pg_restore failed ({$exitCode}):\n".implode("\n", $output));
        }

        if ($output !== []) {
            $this->line(implode("\n", array_slice($output, 0, 30)));
        }
    }

    private function markMigrationsRan(): void
    {
        $files = collect(glob(database_path('migrations/*.php')) ?: [])
            ->map(fn (string $path) => basename($path, '.php'))
            ->values();

        if ($files->isEmpty()) {
            return;
        }

        DB::table('migrations')->delete();

        $batch = 1;
        foreach ($files as $migration) {
            DB::table('migrations')->insert([
                'migration' => $migration,
                'batch' => $batch,
            ]);
        }

        $this->info('Marked '.$files->count().' Laravel migrations as complete.');
    }
}
