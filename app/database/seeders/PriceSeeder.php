<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Price;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PriceSeeder extends Seeder
{
    private const HISTORY_DAYS = 10;

    public function run(): void
    {
        $products = Product::all();
        $today = Carbon::today();

        foreach ($products as $product) {
            for ($i = 0; $i < self::HISTORY_DAYS; $i++) {
                Price::create([
                    'product_id' => $product->id,
                    'price' => fake()->randomFloat(2, 100, 99999),
                    'price_date' => $today->copy()->subDays($i)->format('Y-m-d'),
                ]);
            }
        }
    }
}
