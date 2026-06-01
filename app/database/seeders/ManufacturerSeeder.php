<?php

namespace Database\Seeders;

use App\Models\Manufacturer;
use Illuminate\Database\Seeder;

class ManufacturerSeeder extends Seeder
{
    public function run(): void
    {
        Manufacturer::factory()->createMany([
            ['name' => 'Samsung'],
            ['name' => 'Apple'],
            ['name' => 'LG Electronics'],
            ['name' => 'Sony'],
            ['name' => 'Bosch'],
        ]);
    }
}
