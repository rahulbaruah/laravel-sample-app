<?php
declare(strict_types=1);

namespace App\Services\Order;

use App\Models\Order\OrderItem;

class OrderItemAmountService
{
    public function __construct(private OrderItem $orderItem) {}

    public function productPrice()
    {
        $orderItem = $this->orderItem;

        return [
            'price_before_discount' => $orderItem->price,
            'discount_amount' => $orderItem->discount_amount,
            'final_price' => $orderItem->final_price,
        ];
    }

    public function amountSummary()
    {
        $orderItem = $this->orderItem;

        $quantity = $orderItem->quantity;

        return [
            'sub_total' => $orderItem->final_price * $quantity,
            'shipping_amount' => $orderItem->shipping_amount * $quantity,
            'total_amount' => $orderItem->final_price_with_shipping * $quantity,
        ];
    }
}
