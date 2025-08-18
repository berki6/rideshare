<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Driver>
 */
class DriverFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'licence_number' => 'DL' . fake()->unique()->numerify('####') . 'AA',
            'phone_number' => fake()->phoneNumber(),
            'state' => fake()->state(),
            'city' => fake()->city(),
            'address' => fake()->streetAddress(),
            'vehicle_make' => fake()->company(),
            'vehicle_model' => fake()->word(),
            'vehicle_plate' => strtoupper(fake()->bothify('########')),
            'status' => fake()->randomElement(['active', 'inactive', 'suspended'])
        ];
    }
}
