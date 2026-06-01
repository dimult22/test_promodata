<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Service\ReportService;
use Illuminate\Console\Command;
use Throwable;

final class GenerateProductReport extends Command
{
    protected $signature = 'report:generate {category_id : ID категории товаров}';
    protected $description = 'Генерирует CSV-отчёт по товарам категории с мин/макс ценой за последние 7 дней';

    public function __construct(
        private readonly ReportService $reportService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $categoryId = (int) $this->argument('category_id');

        try {
            $result = $this->reportService->generateReport($categoryId);
            $this->info("Отчёт сохранён в: {$result->fileName}");

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}
