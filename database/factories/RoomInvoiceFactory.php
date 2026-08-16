<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\RoomInvoice>
 */
class RoomInvoiceFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-2 months', '-1 days');
        $numDays = fake()->numberBetween(1, 14);
        $end = (clone $start)->modify("+{$numDays} days");

        return [
            'patient_id' => Patient::factory(),
            'room_id' => Room::factory(),
            'start_date' => $start,
            'end_date' => $end,
            'num_days' => $numDays,
            'total_usd' => 0, // filled in by the seeder based on the room's daily rate
            'status' => fake()->randomElement(['paid', 'pending']),
        ];
    }
}
