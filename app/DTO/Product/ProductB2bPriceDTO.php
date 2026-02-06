<?php

declare(strict_types=1);

namespace App\DTO\Product;

class ProductB2bPriceDTO
{
    public readonly int $product_id;

    public readonly ?int $id;

    public readonly float $min_qty_text;

    public readonly float $max_qty_text;

    public readonly float $bulk_rate_text;

    public readonly string $unit;

    public function __construct(array $data)
    {
        $this->product_id = (int) $data['product_id'];
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->min_qty_text = (float) $data['min_qty_text'];
        $this->max_qty_text = (float) $data['max_qty_text'];
        $this->bulk_rate_text = (float) $data['bulk_rate_text'];
        $this->unit = $data['unit'];
    }

    public function toArray(): array
    {
        $data = [
            'product_id' => $this->product_id,
            'id' => $this->id,
            'min_qty_text' => $this->min_qty_text,
            'max_qty_text' => $this->max_qty_text,
            'bulk_rate_text' => $this->bulk_rate_text,
            'unit' => $this->unit,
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
