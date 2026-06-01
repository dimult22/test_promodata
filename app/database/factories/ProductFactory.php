<?php

namespace Database\Factories;

use App\Models\Manufacturer;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'            => $this->faker->words(3, true),
            'category_id'     => $this->faker->numberBetween(1, 5),
            'manufacturer_id' => Manufacturer::factory(),
        ];
    }

    public function forCategory(int $categoryId): static
    {
        return $this->state(['category_id' => $categoryId]);
    }
}
