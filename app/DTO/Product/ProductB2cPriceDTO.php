<?php

declare(strict_types=1);

namespace App\DTO\Product;

class ProductB2cPriceDTO
{
    public readonly ?int $id;

    public readonly int $product_id;

    public readonly ?float $price;

    // Stock
    public readonly ?int $quantity;

    // ProductB2cOffer
    public readonly ?string $discount_type;

    public readonly ?float $discount_percent;

    public readonly ?float $discount_flat;

    public readonly ?string $offer_valid_from;

    public readonly ?string $offer_valid_to;

    public readonly ?bool $has_no_expiry;

    public readonly ?bool $is_active;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->product_id = isset($data['product_id']) ? (int) $data['product_id'] : null;
        $this->price = isset($data['price']) ? (float) $data['price'] : null;
        $this->quantity = isset($data['quantity']) ? (int) $data['quantity'] : null;
        // ProductB2cOffer
        $this->discount_type = isset($data['discount_type']) ? $data['discount_type'] : null;
        $this->discount_percent = isset($data['discount_percent']) ? (float) $data['discount_percent'] : null;
        $this->discount_flat = isset($data['discount_flat']) ? (float) $data['discount_flat'] : null;
        $this->offer_valid_from = isset($data['offer_valid_from']) ? $data['offer_valid_from'] : null;
        $this->offer_valid_to = isset($data['offer_valid_to']) ? $data['offer_valid_to'] : null;
        $this->has_no_expiry = isset($data['has_no_expiry']) ? (bool) $data['has_no_expiry'] : false;
        $this->is_active = isset($data['is_active']) ? (bool) $data['is_active'] : false;
    }

    public function toArrayB2cPrice($finalPrice): array
    {
        $data = [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'price' => $this->price,
            'final_price' => $finalPrice,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }

    public function toArrayStock(): array
    {
        $data = [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'quantity' => $this->quantity,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }

    public function toArrayB2cOffer(?float $discountAmount = 0): array
    {
        return [
            'product_id' => $this->product_id,
            'discount_type' => $this->discount_type,
            'discount_percent' => $this->discount_percent,
            'discount_flat' => $this->discount_flat,
            'discount_amount' => $discountAmount,
            'offer_valid_from' => $this->offer_valid_from,
            'offer_valid_to' => $this->offer_valid_to,
            'has_no_expiry' => $this->has_no_expiry,
            'is_active' => $this->is_active,
        ];
    }

    public function getPrice(): float
    {
        return $this->price;
    }
}
