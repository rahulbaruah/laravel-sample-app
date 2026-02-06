<?php

declare(strict_types=1);

namespace App\DTO\Order;

class CartToOrderItemArrayDTO
{
    public ?array $cartItemArr;

    public function __construct($cartItems)
    {
        $this->cartItemArr = [];

        foreach ($cartItems as $cartItem) {
            $this->cartItemArr[] = [
                // 'order_id' => '',
                'product_id' => $cartItem->product_id,
                'product_name' => $cartItem->product->product_name,
                'quantity' => $cartItem->quantity,
                'quantity_unit' => $cartItem->product->productStock?->quantity_unit,
                'variation_text' => '',
                'shipping_return_terms' => $cartItem->product->productTerm->shipping_return_terms ?? '',
                'handling_care_instructions' => $cartItem->product->productTerm->handling_care_instructions ?? '',
                'sku' => $cartItem->product->sku,
                'details' => $cartItem->product->details,
                'weight' => $cartItem->product->weight,
                'weight_unit' => $cartItem->product->weight_unit,
                'length' => $cartItem->product->length,
                'breadth' => $cartItem->product->breadth,
                'height' => $cartItem->product->height,
                'dimension_unit' => $cartItem->product->dimension_unit,
                'shop_id' => $cartItem->product->shop_id,
                'hsn' => $cartItem->product->hsn,
                'tax_percent' => $cartItem->product->tax_percent,
                'unit_base_price' => $cartItem->unit_base_price,
                'discount_amount' => $cartItem->discount_amount,
                'gst_amount' => $cartItem->gst_amount,
                'price' => $cartItem->product->productB2cPrice->price,
                'final_price' => $cartItem->product->productB2cPrice->final_price,
                'final_price_with_shipping' => $cartItem->price + $cartItem->shipping_amount,
                'shipping_amount' => $cartItem->shipping_amount,
                'shipping_base_amount' => $cartItem->shipping_base_amount,
                'shipping_gst_amount' => $cartItem->shipping_gst_amount,
                'customer_instructions' => '',
            ];
        }
    }

    public function toArray(): array
    {
        return $this->cartItemArr;
    }
}
