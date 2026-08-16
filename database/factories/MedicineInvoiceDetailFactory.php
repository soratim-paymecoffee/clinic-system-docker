<?php

namespace Database\Factories;

use App\Models\Medicine;
use App\Models\MedicineInvoice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\MedicineInvoiceDetail>
 */
class MedicineInvoiceDetailFactory extends Factory
{
    public function definition(): array
    {
        $qty = fake()->numberBetween(1, 10);
        $price = fake()->randomFloat(2, 0.5, 25);

        return [
            'medicine_invoice_id' => MedicineInvoice::factory(),
            'medicine_id' => Medicine::factory(),
            'qty' => $qty,
            'price_usd' => $price,
            'amount_usd' => round($qty * $price, 2),
        ];
    }
}
