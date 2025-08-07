<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Driver::factory(25)->hasInvoices(10)->create();
        Driver::factory(5)->create();
        Driver::factory(20)->hasInvoices(15)->create(
            [
                'status' => 'inactive'
            ]
        );
        Driver::factory(25)->hasInvoices(5)->create(
            [
                'status' => 'suspended'
            ]
        );
    }
}
