<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class PriceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'price'      => $this->faker->randomFloat(2, 10, 9999),
            'price_date' => $this->faker->dateTimeBetween('-10 days', 'now')->format('Y-m-d'),
        ];
    }

    public function forDate(string $date): static
    {
        return $this->state(['price_date' => $date]);
    }
}
