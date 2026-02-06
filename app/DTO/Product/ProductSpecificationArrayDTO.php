<?php

declare(strict_types=1);

namespace App\DTO\Product;

class ProductSpecificationArrayDTO
{
    public readonly ?array $collection;

    // public readonly int $product_id;

    // public readonly ?array $id;

    // public readonly ?array $specification_key;

    // public readonly ?array $specification_value;

    public function __construct(array $data)
    {
        $productId = (int) $data['product_id'];

        $specificationArr = [];

        foreach ($data['id'] as $key => $idValue) {
            $specificationArr[] = new ProductSpecificationDTO([
                'id' => $data['id'][$key],
                'product_id' => $productId,
                'specification_key' => $data['specification_key'][$key],
                'specification_value' => $data['specification_value'][$key],
            ]);
        }

        $this->collection = $specificationArr;
    }

    public function toCollection(): array
    {
        return $this->collection;
    }
}
