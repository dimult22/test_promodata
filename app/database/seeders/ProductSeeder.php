<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    private const CATEGORIES = [
        'Смартфоны' => 1,
        'Ноутбуки' => 2,
        'Телевизоры' => 3,
        'Холодильники' => 4,
        'Стиральные машины' => 5,
    ];

    public function run(): void
    {
        $manufacturers = Manufacturer::all()->keyBy('name');

        $products = [
            ['name' => 'Samsung Galaxy S24', 'category_id' => self::CATEGORIES['Смартфоны'], 'manufacturer' => 'Samsung'],
            ['name' => 'Samsung Galaxy A55', 'category_id' => self::CATEGORIES['Смартфоны'], 'manufacturer' => 'Samsung'],
            ['name' => 'Apple iPhone 15', 'category_id' => self::CATEGORIES['Смартфоны'], 'manufacturer' => 'Apple'],
            ['name' => 'Apple iPhone 15 Pro', 'category_id' => self::CATEGORIES['Ноутбуки'], 'manufacturer' => 'Apple'],
            ['name' => 'Samsung Galaxy Book4', 'category_id' => self::CATEGORIES['Ноутбуки'], 'manufacturer' => 'Samsung'],
            ['name' => 'Apple MacBook Air M3', 'category_id' => self::CATEGORIES['Ноутбуки'], 'manufacturer' => 'Apple'],
            ['name' => 'LG OLED C4 55"', 'category_id' => self::CATEGORIES['Телевизоры'], 'manufacturer' => 'LG Electronics'],
            ['name' => 'Samsung QE55Q80D', 'category_id' => self::CATEGORIES['Телевизоры'], 'manufacturer' => 'Samsung'],
            ['name' => 'Sony XR-55A80L', 'category_id' => self::CATEGORIES['Телевизоры'], 'manufacturer' => 'Sony'],
            ['name' => 'Bosch KGN39XL316', 'category_id' => self::CATEGORIES['Холодильники'], 'manufacturer' => 'Bosch'],
            ['name' => 'Samsung RB38T676FSA', 'category_id' => self::CATEGORIES['Холодильники'], 'manufacturer' => 'Samsung'],
            ['name' => 'Bosch WAX32EH0OE', 'category_id' => self::CATEGORIES['Стиральные машины'], 'manufacturer' => 'Bosch'],
            ['name' => 'LG F4WV509S0E', 'category_id' => self::CATEGORIES['Стиральные машины'], 'manufacturer' => 'LG Electronics'],
        ];

        foreach ($products as $data) {
            Product::create([
                'name'            => $data['name'],
                'category_id'     => $data['category_id'],
                'manufacturer_id' => $manufacturers[$data['manufacturer']]->id,
            ]);
        }
    }
}
