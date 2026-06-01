<?php

declare(strict_types=1);

namespace App\Service;

use App\DTO\ReportResultDTO;
use App\Enum\ProcessStatusEnum;
use App\Exception\ReportException;
use App\Models\ProcessStatus;
use App\Models\Product;
use App\Models\ReportProcess;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

final readonly class ReportService
{
    private const KEY_MANUFACTURER_NAME = 'manufacturer_name';
    private const KEY_PRODUCT_NAME = 'product_name';
    private const KEY_PRICE = 'price';
    private const KEY_PRICE_DATE = 'price_date';
    private const KEYS = [
        self::KEY_MANUFACTURER_NAME,
        self::KEY_PRODUCT_NAME,
        self::KEY_PRICE,
        self::KEY_PRICE_DATE,
    ];

    public function generateReport(int $categoryId): ReportResultDTO
    {
        $startedAt = microtime(true);
        $process = $this->startProcess();

        try {
            $products = Product::query()
                ->where('category_id', $categoryId)
                ->with([
                    'manufacturer',
                    'prices' => fn ($q) => $q->where('price_date', '>=', Carbon::today()->subDays(7)),
                ])
                ->get();

            if ($products->isEmpty()) {
                throw new ReportException("Товары для категории {$categoryId} не найдены.");
            }

            $rows = [];
            foreach ($products as $product) {
                if ($product->prices->isEmpty()) {
                    continue;
                }

                $minPrice = $product->prices->sortBy('price')->first();
                $maxPrice = $product->prices->sortByDesc('price')->first();

                $rows[] = [
                    self::KEY_MANUFACTURER_NAME => $product->manufacturer->name,
                    self::KEY_PRODUCT_NAME      => $product->name,
                    self::KEY_PRICE             => number_format((float) $minPrice->price, 2, '.', ''),
                    self::KEY_PRICE_DATE        => $minPrice->price_date->format('Y-m-d'),
                ];

                if ($minPrice->id !== $maxPrice->id) {
                    $rows[] = [
                        self::KEY_MANUFACTURER_NAME => $product->manufacturer->name,
                        self::KEY_PRODUCT_NAME      => $product->name,
                        self::KEY_PRICE             => number_format((float) $maxPrice->price, 2, '.', ''),
                        self::KEY_PRICE_DATE        => $maxPrice->price_date->format('Y-m-d'),
                    ];
                }
            }

            if (empty($rows)) {
                throw new ReportException("Нет данных о ценах за последние 7 дней для категории {$categoryId}.");
            }

            $filename = sprintf(
                'report_0_%d_%s.csv',
                $categoryId,
                Carbon::now()->format('Y-m-d_H-i-s')
            );

            $filePath = $this->writeCsv($filename, $rows);

            $this->finishProcess($process, $filePath, $startedAt);

            return new ReportResultDTO($filePath);
        } catch (Throwable $e) {
            if (!$e instanceof ReportException) {
                Log::error('Ошибка генерации отчёта', [
                    'category_id' => $categoryId,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }

            $this->failProcess($process);

            throw new ReportException($e->getMessage(), previous: $e);
        }
    }

    private function startProcess(): ReportProcess
    {
        $statusId = ProcessStatus::where('name', ProcessStatusEnum::RUN->value)->value('id');

        return ReportProcess::create([
            'pid' => getmypid(),
            'start_datetime' => Carbon::now(),
            'process_status_id' => $statusId,
        ]);
    }

    private function finishProcess(ReportProcess $process, string $filePath, float $startedAt): void
    {
        $statusId = ProcessStatus::where('name', ProcessStatusEnum::FINISHED->value)->value('id');

        $process->update([
            'process_status_id' => $statusId,
            'exec_time' => max(1, (int) round(microtime(true) - $startedAt)),
            'file_save_path' => $filePath,
        ]);
    }

    private function failProcess(ReportProcess $process): void
    {
        $statusId = ProcessStatus::where('name', ProcessStatusEnum::ERROR->value)->value('id');

        $process->update(['process_status_id' => $statusId]);
    }

    private function writeCsv(string $filename, array $rows): string
    {
        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, self::KEYS);

        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        $relativePath = "reports/{$filename}";
        Storage::disk('local')->put($relativePath, $csv);

        return Storage::disk('local')->path($relativePath);
    }
}
