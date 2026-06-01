<?php

declare(strict_types=1);

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $product_id
 * @property float $price
 * @property DateTimeInterface $price_date
 * @property Product $product
 */
class Price extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['product_id', 'price', 'price_date'];

    protected $casts = [
        'price' => 'decimal:2',
        'price_date' => 'date',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
