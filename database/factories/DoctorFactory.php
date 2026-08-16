<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Doctor>
 */
class DoctorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'department_id' => Department::factory(),
            'user_id' => null,
            'name' => 'Dr. ' . fake()->name(),
            'sex' => fake()->randomElement(['male', 'female']),
            'skill' => fake()->randomElement([
                'General Practitioner', 'Surgeon', 'Consultant', 'Specialist',
            ]),
            'phone' => fake()->numerify('0##-###-###'),
            'address' => fake()->address(),
        ];
    }
}
