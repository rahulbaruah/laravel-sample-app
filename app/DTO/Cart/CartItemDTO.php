<?php

declare(strict_types=1);

namespace App\DTO\Cart;

class CartItemDTO
{
    public readonly ?int $id;

    public readonly int $cart_id;

    public readonly int $product_id;

    public readonly ?int $shop_id;

    public readonly int $quantity;

    public readonly ?string $customer_notes;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->cart_id = (int) $data['cart_id'];
        $this->product_id = (int) $data['product_id'];
        $this->shop_id = isset($data['shop_id']) ? (int) $data['shop_id'] : null;
        $this->quantity = (int) $data['quantity'];
        $this->customer_notes = isset($data['customer_notes']) ? $data['customer_notes'] : null;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'cart_id' => $this->cart_id,
            'product_id' => $this->product_id,
            'shop_id' => $this->shop_id,
            'quantity' => $this->quantity,
            'customer_notes' => $this->customer_notes,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
