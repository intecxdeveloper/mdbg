<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class MdbgDataSeeder extends Seeder
{
    /**
     * Restore GIS / module seed data from database/seeders/dumps/mdbg_data.dump
     */
    public function run(): void
    {
        $code = Artisan::call('mdbg:db-install', [
            '--data-only' => true,
            '--force' => true,
        ]);

        if ($code !== 0) {
            $this->command?->error(Artisan::output());
            throw new \RuntimeException('Failed to restore MDBG seed data. Ensure pg_restore is installed and DB credentials in .env are correct.');
        }

        $this->command?->info(Artisan::output());
    }
}
