<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'doctor_id' => Doctor::factory(),
            'appointment_at' => fake()->dateTimeBetween('-1 month', '+2 weeks'),
            'status' => fake()->randomElement(['pending', 'confirmed', 'cancelled', 'done']),
            'note' => fake()->optional()->sentence(),
        ];
    }
}
