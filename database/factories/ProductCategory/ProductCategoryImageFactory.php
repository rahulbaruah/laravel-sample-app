<?php

declare(strict_types=1);

namespace Database\Factories\ProductCategory;

use App\Enums\CategoryImageTypeEnum;
use App\Enums\ScreenSizeEnum;
use App\Models\ProductCategory\ProductCategoryImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductCategoryImage>
 */
class ProductCategoryImageFactory extends Factory
{
    protected $model = ProductCategoryImage::class;

    public function definition(): array
    {
        return [
            'product_category_id' => null, // Set in test
            'screen_size' => $this->faker->randomElement(ScreenSizeEnum::cases()),
            'type' => $this->faker->randomElement(CategoryImageTypeEnum::cases()),
            'filename' => $this->faker->uuid,
            'path' => $this->faker->imageUrl(),
            'alt' => $this->faker->sentence,
            'width' => $this->faker->numberBetween(500, 1200),
            'height' => $this->faker->numberBetween(500, 1200),
            'mime_type' => $this->faker->randomElement(['image/jpeg', 'image/png']),
        ];
    }
}
