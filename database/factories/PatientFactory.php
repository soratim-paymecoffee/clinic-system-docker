<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Patient>
 */
class PatientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'gender' => fake()->randomElement(['male', 'female']),
            'age' => fake()->numberBetween(1, 90),
            'phone' => fake()->numerify('0##-###-###'),
            'address' => fake()->address(),
            'registered_date' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
