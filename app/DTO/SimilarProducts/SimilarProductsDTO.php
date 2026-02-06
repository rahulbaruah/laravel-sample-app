<?php

declare(strict_types=1);

namespace App\DTO\SimilarProducts;

class SimilarProductsDTO
{
    public readonly ?int $id;

    public readonly int $product_id;

    public readonly array $similar_product_ids;

    public readonly ?array $distances;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->product_id = (int) $data['product_id'];
        $this->similar_product_ids = $data['product_ids'];
        $this->distances = $data['distances'] ?? null;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'similar_product_ids' => $this->similar_product_ids,
            'distances' => $this->distances,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
