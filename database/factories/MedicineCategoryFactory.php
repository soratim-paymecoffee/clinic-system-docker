<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\MedicineCategory>
 */
class MedicineCategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Antibiotics', 'Painkillers', 'Vitamins', 'Antacids',
                'Antihistamines', 'Cough & Cold', 'Antiseptics',
            ]),
            'description' => fake()->sentence(8),
        ];
    }
}
