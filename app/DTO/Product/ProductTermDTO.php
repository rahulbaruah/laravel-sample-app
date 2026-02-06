<?php

declare(strict_types=1);

namespace App\DTO\Product;

class ProductTermDTO
{
    public readonly ?int $id;

    public readonly int $product_id;

    public readonly ?string $shipping_return_terms;

    public readonly ?string $handling_care_instructions;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->product_id = isset($data['product_id']) ? (int) $data['product_id'] : null;
        $this->shipping_return_terms = $data['shipping_return_terms'] ?? null;
        $this->handling_care_instructions = $data['handling_care_instructions'] ?? null;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'shipping_return_terms' => $this->shipping_return_terms,
            'handling_care_instructions' => $this->handling_care_instructions,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
