<?php
declare(strict_types=1);

namespace App\Models\ProductCategory;

use App\Enums\CategoryImageTypeEnum;
use App\Enums\ScreenSizeEnum;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCategoryImage extends Model
{
    use HasFactory;

    // $category_image->size->value
    // $category_image->type->value
    // \App\Enums\CategoryImageTypeEnum::cases() as $type
    // $type->value, $type->label()
    protected function casts(): array
    {
        return [
            'screen_size' => ScreenSizeEnum::class,
            'type' => CategoryImageTypeEnum::class,
        ];
    }

    protected function path(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => cdn($value),
        );
    }
}
