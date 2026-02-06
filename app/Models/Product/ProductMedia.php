<?php
declare(strict_types=1);

namespace App\Models\Product;

use App\Enums\Product\MediaTypeEnum;
use App\Enums\ScreenSizeEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductMedia extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'screen_size' => ScreenSizeEnum::class,
            'type' => MediaTypeEnum::class,
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    protected function path(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => cdn($value),
        );
    }

    protected function videoPoster(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => isset($value) ? cdn($value) : '',
        );
    }

    protected function scopeActive(Builder $query): void
    {
        $query->where('is_active', 1);
    }

    protected function scopePrimary(Builder $query): void
    {
        $query->where('is_primary', 1);
    }
}
