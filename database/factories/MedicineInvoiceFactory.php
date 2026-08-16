<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\MedicineInvoice>
 */
class MedicineInvoiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'invoice_date' => fake()->dateTimeBetween('-2 months', 'now'),
            'total_usd' => 0, // filled in by the seeder after details are attached
            'status' => fake()->randomElement(['paid', 'pending']),
        ];
    }
}
