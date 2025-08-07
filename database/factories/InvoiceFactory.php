<?php

namespace Database\Factories;

use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'driver_id' => Driver::factory(),
            'invoice_number' => fake()->unique()->regexify('[A-Z0-9]{15}'),
            'amount' => fake()->randomFloat(2, 100, 20000),
            'due_date' => fake()->dateTimeThisDecade('+1 year'),
            'status' => fake()->randomElement(['pending', 'paid', 'overdue']),
            'paid_at' => fake()->optional()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
