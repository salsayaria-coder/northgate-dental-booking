<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the single staff login for the admin panel.
     * Credentials are documented in the README (demo project only).
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@northgate.test'],
            [
                'name' => 'Northgate Admin',
                'password' => Hash::make('password'),
            ],
        );
    }
}
