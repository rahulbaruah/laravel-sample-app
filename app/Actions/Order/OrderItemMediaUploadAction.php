<?php

declare(strict_types=1);

namespace App\Actions\Order;

use App\Exceptions\CustomException;
use App\Models\Cart\CartItem;
use App\Models\Order\OrderItem;
use App\Services\Product\ProductMediaHelperService;
use Exception;

class OrderItemMediaUploadAction
{
    public function __construct(private string $basePath)
    {
    }

    public function execute(
        CartItem $cartItem,
        OrderItem $orderItem,
    ) {
        try {
            $productMediaArr = (new ProductMediaHelperService)
                ->groupMainProductMediaBySizes(
                    // @phpstan-ignore-next-line property.notFound
                    $cartItem->product->activeProductMedia
                );

            $orderId = $orderItem->order_id;

            $orderItemId = $orderItem->id;

            foreach ($productMediaArr as $productMedia) {
                dispatch(new \App\Jobs\Order\OrderItemMediaUploadJob($this->basePath, $orderId, $orderItemId, $productMedia));
            }
        } catch (Exception $e) {
            throw new CustomException($e->getMessage());
        }
    }
}
