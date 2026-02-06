<?php

declare(strict_types=1);

namespace App\DTO\Product;

class ProductSpecificationDTO
{
    public readonly int $product_id;

    public readonly ?int $id;

    public readonly ?string $specification_key;

    public readonly ?string $specification_value;

    public function __construct(array $data)
    {
        $this->product_id = isset($data['product_id']) ? (int) $data['product_id'] : null;
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->specification_key = $data['specification_key'] ?? null;
        $this->specification_value = $data['specification_value'] ?? null;
    }

    public function toArray(): array
    {
        $data = [
            'product_id' => $this->product_id,
            'id' => $this->id,
            'specification_key' => $this->specification_key,
            'specification_value' => $this->specification_value,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }

    public function getId(): int
    {
        return $this->id;
    }
}
