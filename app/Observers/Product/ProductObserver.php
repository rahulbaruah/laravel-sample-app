<?php

declare(strict_types=1);

namespace App\Observers\Product;

use App\Enums\FeaturedListPageTypeEnum;
use App\Models\Product\Product;
use App\Traits\AddSlug;
use Cache;

class ProductObserver
{
    use AddSlug;

    public function creating(Product $product)
    {
        $product->slug = $this->createSlug($product->product_name, Product::class, 'product_name');
    }

    public function updating(Product $product)
    {
        $product->slug = $this->updateSlug(
            $product->product_name,
            $product->id,
            Product::class,
            'product_name'
        );
        /** @disregard */
        $product->edited_by_user_id = auth()->user()?->id;
    }

    public function created(Product $product): void
    {
        /** @disregard */
        $product->created_by_user_id = auth()->user()?->id;

        foreach ($product->productCategories as $productCategory) {
            Cache::forget('productCategoryProducts:'.$productCategory->id);
        }

        foreach ($product->featuredLists as $featuredList) {
            if ($featuredList->page_type === FeaturedListPageTypeEnum::HomePage->value) {
                Cache::forget('home_featured_lists');
            }

            Cache::forget('featured_products:'.$featuredList->id);
        }
    }

    public function updated(Product $product): void
    {
        Cache::forget('product:'.$product->id);

        foreach ($product->productCategories as $productCategory) {
            Cache::forget('productCategoryProducts:'.$productCategory->id);
        }

        foreach ($product->featuredLists as $featuredList) {
            if ($featuredList->page_type === FeaturedListPageTypeEnum::HomePage->value) {
                Cache::forget('home_featured_lists');
            }

            Cache::forget('featured_products:'.$featuredList->id);
        }

        // / Tax has changed
        // if ($product->isDirty('tax_percent')) {
        //     $new_tax_percent = $product->tax_percent;
        //     $old_tax_percent = $product->getOriginal('tax_percent');

        //     if ($new_tax_percent !== $old_tax_percent) {
        //         if ($product->productB2cPrice()->exists()) {
        //             (new ProductB2cPriceRepository)
        //                 ->update(new ProductB2cPriceDTO($product->productB2cPrice->toArray()), $product->id);
        //         }
        //     }
        // }
    }

    public function deleted(Product $product): void
    {
        Cache::forget('product:'.$product->id);

        foreach ($product->productCategories as $productCategory) {
            Cache::forget('productCategoryProducts:'.$productCategory->id);
        }

        foreach ($product->featuredLists as $featuredList) {
            if ($featuredList->page_type === FeaturedListPageTypeEnum::HomePage->value) {
                Cache::forget('home_featured_lists');
            }

            Cache::forget('featured_products:'.$featuredList->id);
        }
    }
}
