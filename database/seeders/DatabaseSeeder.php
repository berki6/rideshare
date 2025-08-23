<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory()->create(['name' => 'berki', 'email' => "berki@gmail.com", 'password' => "12345678"]);
        User::factory()->create(['name' => 'berki', 'phone_number' => "0912345678"]);
        $this->call(AdminUserSeeder::class);
        $this->call(DriverSeeder::class);
        $this->call(InvoiceSeeder::class);
    }
}
