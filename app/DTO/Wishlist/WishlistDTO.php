<?php

declare(strict_types=1);

namespace App\DTO\Wishlist;

class WishlistDTO
{
    public readonly ?int $id;

    public readonly string $list_name;

    public readonly int $user_id;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->list_name = $data['list_name'];
        $this->user_id = $data['user_id'];
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'list_name' => $this->list_name,
            'user_id' => $this->user_id,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
