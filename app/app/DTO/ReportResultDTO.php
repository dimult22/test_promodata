<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class ReportResultDTO
{
    public function __construct(
        public string $fileName,
    ) {}
}
