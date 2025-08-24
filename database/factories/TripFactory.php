<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trip>
 */
class TripFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // helper to create a "lat,lng" coordinate string
        $coord = function () {
            return fake()->latitude() . ',' . fake()->longitude();
        };

        return [
            'user_id'          => User::factory(),
            'driver_id'        => Driver::factory(),
            'is_started'       => fake()->boolean(),
            'is_completed'     => fake()->boolean(),
            'origin'           => $coord(),
            'destination'      => $coord(),
            'destination_name' => fake()->city(),
            'driver_location'  => $coord(),
        ];
    }
}
