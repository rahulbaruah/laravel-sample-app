<?php

declare(strict_types=1);

namespace App\DTO\Wishlist;

class WishlistItemDTO
{
    public readonly ?int $id;

    public readonly ?int $wishlist_id;

    public readonly int $product_id;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->wishlist_id = isset($data['wishlist_id']) ? (int) $data['wishlist_id'] : null;
        $this->product_id = (int) $data['product_id'];
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'wishlist_id' => $this->wishlist_id ?? null,
            'product_id' => $this->product_id,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
