<?php

namespace Database\Factories;

use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'room_type_id' => RoomType::factory(),
            'room_number' => fake()->unique()->numerify('R-###'),
            'price_per_day_usd' => fake()->randomFloat(2, 10, 150),
            'status' => fake()->randomElement(['available', 'available', 'occupied']),
        ];
    }
}
