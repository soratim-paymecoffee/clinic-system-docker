<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\RoomType>
 */
class RoomTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['AC', 'Fan', 'Normal', 'VIP', 'Emergency']),
            'description' => fake()->sentence(8),
        ];
    }
}
