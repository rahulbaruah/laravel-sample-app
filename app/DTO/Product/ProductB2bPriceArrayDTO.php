<?php

declare(strict_types=1);

namespace App\DTO\Product;

class ProductB2bPriceArrayDTO
{
    public readonly ?array $collection;

    // public readonly int $product_id;

    // public readonly ?array $id;

    // public readonly array $min_qty_text;

    // public readonly array $max_qty_text;

    // public readonly array $bulk_rate_text;

    // public readonly array $unit;

    public function __construct(array $data)
    {
        $productId = (int) $data['product_id'];

        $b2bArr = [];

        foreach ($data['id'] as $key => $idValue) {
            $b2bArr[] = new ProductB2bPriceDTO([
                'product_id' => $productId,
                'id' => $data['id'][$key],
                'min_qty_text' => (float) $data['min_qty_text'][$key],
                'max_qty_text' => (float) $data['max_qty_text'][$key],
                'bulk_rate_text' => (float) $data['bulk_rate_text'][$key],
                'unit' => $data['unit'][$key],
            ]);
        }

        $this->collection = $b2bArr;
    }

    public function toCollection(): array
    {
        return $this->collection;
    }
}
