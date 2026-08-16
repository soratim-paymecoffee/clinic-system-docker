<?php

namespace Database\Factories;

use App\Models\IllInvoice;
use App\Models\IllType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\IllInvoiceDetail>
 */
class IllInvoiceDetailFactory extends Factory
{
    public function definition(): array
    {
        return [
            'ill_invoice_id' => IllInvoice::factory(),
            'ill_type_id' => IllType::factory(),
            'price_usd' => fake()->randomFloat(2, 5, 60),
        ];
    }
}
