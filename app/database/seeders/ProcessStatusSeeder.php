<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enum\ProcessStatusEnum;
use App\Models\ProcessStatus;
use Illuminate\Database\Seeder;

class ProcessStatusSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ProcessStatusEnum::cases() as $case) {
            ProcessStatus::create([
                'name' => $case->value,
            ]);
        }
    }
}
