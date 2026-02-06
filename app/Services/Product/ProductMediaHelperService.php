<?php

declare(strict_types=1);

namespace App\Services\Product;

use App\Enums\ScreenSizeEnum;
use App\Http\Resources\Order\OrderItemMediaResource;
use App\Http\Resources\Product\ProductMediaResource;
use App\Models\Product\ProductMedia;
use Illuminate\Database\Eloquent\Collection;

class ProductMediaHelperService
{
    /**
     * @param Collection<int|string, ProductMedia> $productMedia
     */
    public function getSingleProductMedia(
        Collection $productMedia,
        bool $isPrimary = true,
        ScreenSizeEnum $screenSizeEnum = ScreenSizeEnum::Full
    ) {
        return $productMedia
            ->where('is_primary', $isPrimary)
            ->filter(function (ProductMedia $value) use ($screenSizeEnum) {
                /**
                 * Filter the collection by matching screen size enum value.
                 *
                 * @param object $value The value object containing screen_size property
                 * @property \App\Enums\ScreenSizeEnum $value->screen_size The screen size enum instance
                 * @param \App\Enums\ScreenSizeEnum $screenSizeEnum The screen size enum to compare against
                 * @return bool True if the screen size values match, false otherwise
                 * @phpstan-ignore-next-line
                 */
                return $value->screen_size->value === $screenSizeEnum->value;
            })
            ->first();
    }

    /**
     * @param Collection<int|string, ProductMedia> $productMedia
     */
    public function mainMediaForAutocomplete(
        Collection $productMedia,
        bool $isPrimary = true,
        ScreenSizeEnum $screenSizeEnum = ScreenSizeEnum::Xxs
    ) {
        return $productMedia->filter(function (ProductMedia $value) use ($isPrimary, $screenSizeEnum) {
            /**
             * Filters a collection item by comparing its screen size enum value.
             *
             * @param object $value An object containing a 'screen_size' property.
             * @param \App\Enums\ScreenSizeEnum $screenSizeEnum The screen size enum to compare against.
             * @return bool Returns true if the screen size values match, false otherwise.
             * @phpstan-ignore-next-line
             */
            return ($value->is_primary === $isPrimary) && ($value->screen_size->value === $screenSizeEnum->value);
        })->select(['path', 'alt', 'width', 'height']);
    }

    /**
     * @param Collection<int|string, ProductMedia> $productMedia
     */
    public function groupMainProductMediaBySizes(
        Collection $productMedia,
        bool $isPrimary = true
    ) {
        return $productMedia
            ->where('is_primary', $isPrimary)
            ->groupBy('screen_size')
            ->map(function ($item, $key) {
                return new ProductMediaResource($item[0]);
            });
    }

    /**
     * @param Collection<int|string, ProductMedia> $productMedia
     */
    public function groupGalleryProductMediaBySizes(
        Collection $productMedia,
        bool $isPrimary = false
    ) {
        return $productMedia
            ->where('is_primary', $isPrimary)
            ->groupBy('filename')
            ->map(function ($itemsByFilename, $key) {
                if ($itemsByFilename->contains('screen_size', ScreenSizeEnum::Full)) {
                    return $itemsByFilename->groupBy('screen_size')
                        ->map(function ($item) {
                            return new ProductMediaResource($item[0]);
                        });
                }
            });
    }

    public function groupMainOrderItemMediaBySizes(Collection $orderItemMedia)
    {
        return $orderItemMedia
            ->groupBy('screen_size')
            ->map(function ($item, $key) {
                return new OrderItemMediaResource($item[0]);
            });
    }
}
