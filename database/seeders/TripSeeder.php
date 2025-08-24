<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = \App\Models\User::factory()->count(2)->create();
        $drivers = \App\Models\Driver::factory()->count(2)->create();

        foreach (range(1, 10) as $i) {
            $user = $users->random();
            $driver = $drivers->random();

            $trip = \App\Models\Trip::factory()->create([
            'user_id' => $user->id,
            'driver_id' => $driver->id,
            ]);

            $user->trips()->save($trip);
            $driver->trips()->save($trip);
        }
    }
}
