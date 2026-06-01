<?php

declare(strict_types=1);

namespace App\Enum;

enum ProcessStatusEnum: string
{
    case RUN = 'Запуск';
    case FINISHED = 'Завершен';
    case ERROR = 'Ошибка';
}
