<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\ProductCategory\ProductCategory;
use App\Traits\AddSlug;
use Cache;

class ProductCategoryObserver
{
    use AddSlug;

    public function creating(ProductCategory $productCategory)
    {
        $productCategory->slug = $this->createSlug($productCategory->name, ProductCategory::class);
    }

    public function updating(ProductCategory $productCategory)
    {
        $productCategory->slug = $this->updateSlug(
            $productCategory->name,
            $productCategory->id,
            ProductCategory::class
        );
    }

    public function created(ProductCategory $productCategory): void
    {
        Cache::forget('getAllProductCategories');
    }

    public function updated(ProductCategory $productCategory): void
    {
        Cache::forget('productCategory:'.$productCategory->id);

        Cache::forget('getAllProductCategories');
    }

    public function deleted(ProductCategory $productCategory): void
    {
        Cache::forget('productCategory:'.$productCategory->id);

        Cache::forget('getAllProductCategories');
    }
}
