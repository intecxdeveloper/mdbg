<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Preferred full install (schema + data):
     *   php artisan mdbg:db-install --force
     *
     * Or after schema is loaded:
     *   php artisan db:seed
     */
    public function run(): void
    {
        $this->call([
            MdbgDataSeeder::class,
        ]);
    }
}
