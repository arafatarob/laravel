<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's initial role set.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);
    }
}
