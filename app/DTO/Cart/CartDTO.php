<?php

declare(strict_types=1);

namespace App\DTO\Cart;

class CartDTO
{
    public readonly ?int $id;

    public readonly int $user_id;

    public readonly ?string $discount_code;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->user_id = $data['user_id'];
        $this->discount_code = $data['discount_code'] ?? null;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'discount_code' => $this->discount_code,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
