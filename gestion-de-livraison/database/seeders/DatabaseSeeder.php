<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Appeler ton seeder qui crée les permissions, rôles et admin
        $this->call([
            PermissionseSeeder::class,
        ]);
    }
}
