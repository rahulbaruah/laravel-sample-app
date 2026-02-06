<?php
declare(strict_types=1);

namespace App\Observers\FeaturedList;

use App\Enums\FeaturedListPageTypeEnum;
use App\Models\FeaturedList;
use Illuminate\Support\Facades\Cache;

class FeaturedListObserver
{
    /**
     * Handle the FeaturedList "created" event.
     */
    public function created(FeaturedList $featuredList): void
    {
        //
    }

    /**
     * Handle the FeaturedList "updated" event.
     */
    public function updated(FeaturedList $featuredList): void
    {
        if ($featuredList->page_type === FeaturedListPageTypeEnum::HomePage->value) {
            Cache::forget('home_featured_lists');
        }

        Cache::forget('featured_products:'.$featuredList->id);
    }

    /**
     * Handle the FeaturedList "deleted" event.
     */
    public function deleted(FeaturedList $featuredList): void
    {
        if ($featuredList->page_type === FeaturedListPageTypeEnum::HomePage->value) {
            Cache::forget('home_featured_lists');
        }

        /**
         * Observer class for handling events related to the FeaturedList model.
         *
         * @property array<int> $featuredList->product_ids Array of product IDs associated with the featured list.
         * @phpstan-ignore-next-line
         */
        foreach ($featuredList->product_ids as $productId) {
            Cache::forget('featured_products:'.$productId);
        }
    }

    /**
     * Handle the FeaturedList "restored" event.
     */
    public function restored(FeaturedList $featuredList): void
    {
        //
    }

    /**
     * Handle the FeaturedList "force deleted" event.
     */
    public function forceDeleted(FeaturedList $featuredList): void
    {
        //
    }
}
