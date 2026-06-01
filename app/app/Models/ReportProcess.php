<?php

declare(strict_types=1);

namespace App\Models;

use App\Enum\ProcessStatusEnum;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $pid
 * @property DateTimeInterface $start_datetime
 * @property int $exec_time
 * @property int $process_status_id
 * @property string|null $file_save_path
 * @property ProcessStatus $status
 */
class ReportProcess extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'pid',
        'start_datetime',
        'exec_time',
        'process_status_id',
        'file_save_path',
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
    ];

    public function status(): BelongsTo
    {
        return $this->belongsTo(ProcessStatus::class, 'process_status_id', 'id');
    }

    public function isError(): bool
    {
        return $this->status->name === ProcessStatusEnum::ERROR->value;
    }

    public function isFinished(): bool
    {
        return $this->status->name === ProcessStatusEnum::FINISHED->value;
    }
}
