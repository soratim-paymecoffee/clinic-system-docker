<?php

namespace Database\Factories;

use App\Models\IllCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\IllType>
 */
class IllTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'ill_category_id' => IllCategory::factory(),
            'name' => fake()->randomElement([
                'Common Cold', 'Flu', 'Gastritis', 'Migraine', 'Bronchitis',
                'Allergy', 'Hypertension', 'Diabetes Checkup',
            ]),
            'price_usd' => fake()->randomFloat(2, 5, 60),
            'description' => fake()->sentence(10),
        ];
    }
}
