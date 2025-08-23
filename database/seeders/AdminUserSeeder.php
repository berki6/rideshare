<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a default admin user if not exists
        User::firstOrCreate(
            ['phone_number' => '0901010101'],
            [
                'name' => 'admin',
                'is_admin' => true,
            ]
        );
    }
}
