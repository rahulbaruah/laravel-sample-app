<?php
declare(strict_types=1);

/* namespace App\Observers\Order;

use App\Models\Order\OrderItem;
use App\Services\Image\ImageTransformService;
use App\Services\Product\ProductMediaHelperService;

class OrderItemObserver
{
    public function created(OrderItem $orderItem): void
    {
        $product = (new ProductMediaHelperService)->getSingleProductMedia(
            $orderItem->product->activeProductMedia);

        $productThumbbase64 = (new ImageTransformService)->convertToBase64($product->path);

        $orderItem->product_thumb = $productThumbbase64;

        $orderItem->save();
    }
} */
