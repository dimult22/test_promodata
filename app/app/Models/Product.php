<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property int $category_id
 * @property int $manufacturer_id
 * @property Manufacturer $manufacturer
 * @property Price[] $prices
 */
class Product extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['name', 'category_id', 'manufacturer_id'];

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(Price::class);
    }
}
