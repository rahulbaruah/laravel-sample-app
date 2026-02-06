<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Shop\Shop;
use App\Traits\AddSlug;

class ShopObserver
{
    use AddSlug;

    public function creating(Shop $shop)
    {
        $shop->slug = $this->createSlug($shop->shop_name, Shop::class, 'shop_name');
    }

    public function updating(Shop $shop)
    {
        $shop->slug = $this->updateSlug(
            $shop->shop_name,
            $shop->id,
            Shop::class,
            'shop_name'
        );
        /** @disregard */
        $shop->edited_by_user_id = auth()->user()?->id;
    }

    /**
     * Handle the Shop "created" event.
     */
    public function created(Shop $shop): void
    {
        /** @disregard */
        $shop->created_by_user_id = auth()->user()?->id;
    }
}
