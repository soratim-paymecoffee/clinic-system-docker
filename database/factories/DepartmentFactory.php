<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Department>
 */
class DepartmentFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->randomElement([
            'General Medicine', 'Pediatrics', 'Cardiology', 'Dermatology',
            'Orthopedics', 'ENT', 'Dental', 'Obstetrics & Gynecology',
        ]);

        return [
            'name' => $name,
            'description' => fake()->sentence(10),
        ];
    }
}
