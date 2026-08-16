<?php

namespace Database\Factories;

use App\Models\MedicineCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Medicine>
 */
class MedicineFactory extends Factory
{
    public function definition(): array
    {
        return [
            'medicine_category_id' => MedicineCategory::factory(),
            'name' => fake()->unique()->words(2, true) . ' ' . fake()->randomElement(['Tablet', 'Syrup', 'Capsule']),
            'price_usd' => fake()->randomFloat(2, 0.5, 25),
            'stock_qty' => fake()->numberBetween(0, 500),
            'unit' => fake()->randomElement(['tablets', 'bottles', 'boxes', 'vials', 'strips']),
            'low_stock_threshold' => fake()->numberBetween(10, 30),
            'description' => fake()->sentence(10),
        ];
    }

    /**
     * Force stock below the low-stock threshold, for demoing the low-stock badge.
     */
    public function lowStock(): static
    {
        return $this->state(fn () => [
            'stock_qty' => fake()->numberBetween(0, 8),
            'low_stock_threshold' => 15,
        ]);
    }
}
