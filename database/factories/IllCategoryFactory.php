<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\IllCategory>
 */
class IllCategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Respiratory', 'Digestive', 'Skin', 'Cardiovascular', 'Infectious',
            ]),
            'description' => fake()->sentence(8),
        ];
    }
}
