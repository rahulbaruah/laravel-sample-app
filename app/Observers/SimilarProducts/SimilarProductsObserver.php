<?php
declare(strict_types=1);

namespace App\Observers\SimilarProducts;

use App\Models\SimilarProduct;
use Illuminate\Support\Facades\Cache;

class SimilarProductsObserver
{
    /**
     * Handle the SimilarProduct "created" event.
     */
    public function created(SimilarProduct $similarProduct): void
    {
        //
    }

    /**
     * Handle the SimilarProduct "updated" event.
     */
    public function updated(SimilarProduct $similarProduct): void
    {
        Cache::forget('similar_products:'.$similarProduct->product_id);
    }

    /**
     * Handle the SimilarProduct "deleted" event.
     */
    public function deleted(SimilarProduct $similarProduct): void
    {
        /**
         * Iterate through the array of similar product IDs.
         *
         * @property array<int> $similarProduct->similar_product_ids Array of product IDs that are similar to the current product
         * @phpstan-ignore-next-line
         */
        foreach ($similarProduct->similar_product_ids as $product_id) {
            Cache::forget('similar_products:'.$product_id);
        }
    }

    /**
     * Handle the SimilarProduct "restored" event.
     */
    public function restored(SimilarProduct $similarProduct): void
    {
        //
    }

    /**
     * Handle the SimilarProduct "force deleted" event.
     */
    public function forceDeleted(SimilarProduct $similarProduct): void
    {
        //
    }
}
