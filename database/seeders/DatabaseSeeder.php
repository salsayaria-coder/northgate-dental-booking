<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database: the staff login and a few
     * demo appointments for the admin panel.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            AppointmentSeeder::class,
        ]);
    }
}
