<?php
declare(strict_types=1);

namespace Database\Factories\Product;

use App\Enums\Product\MediaTypeEnum;
use App\Enums\ScreenSizeEnum;
use App\Models\Product\ProductMedia;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductMediaFactory extends Factory
{
    protected $model = ProductMedia::class;

    public function definition(): array
    {
        return [
            'product_id' => fn () => \App\Models\Product\Product::factory()->withoutCallbacks()->create(),
            'filename' => $this->faker->word(),
            'path' => parse_url($this->faker->imageUrl(), PHP_URL_PATH),
            'alt' => $this->faker->sentence(3),
            'width' => $this->faker->numberBetween(500, 2000),
            'height' => $this->faker->numberBetween(500, 2000),
            'mime_type' => 'image/jpeg',
            'screen_size' => $this->faker->randomElement(ScreenSizeEnum::cases()),
            'type' => $this->faker->randomElement(MediaTypeEnum::cases()),
            'is_primary' => $this->faker->boolean(),
            'is_active' => $this->faker->boolean(),
            'position' => $this->faker->numberBetween(1, 10),
            'video_poster' => parse_url($this->faker->imageUrl(), PHP_URL_PATH),
            'video_poster_width' => $this->faker->numberBetween(500, 2000),
            'video_poster_height' => $this->faker->numberBetween(500, 2000),
        ];
    }
}
