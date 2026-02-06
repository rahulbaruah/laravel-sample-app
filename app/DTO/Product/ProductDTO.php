<?php

declare(strict_types=1);

namespace App\DTO\Product;

use function is_array;

class ProductDTO
{
    public readonly ?int $id;

    public readonly string $product_name;

    public readonly array|int $product_categories;

    public readonly ?string $slug;

    public readonly ?string $sku;

    public readonly string $details;

    public readonly float $weight;

    public readonly string $weight_unit;

    public readonly float $length;

    public readonly float $breadth;

    public readonly ?float $height;

    public readonly string $dimension_unit;

    public readonly ?string $private_notes;

    public readonly int $shop_id;

    public readonly ?bool $is_b2c_available;

    public readonly ?bool $is_b2b_available;

    public readonly int $hsn;

    public readonly float $tax_percent;

    public readonly ?bool $is_active;

    public readonly ?bool $is_available_google_merchant;

    public readonly ?string $tags;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->product_name = $data['product_name'];
        $this->product_categories = is_array($data['product_categories'])
                                        ? $data['product_categories']
                                        : [(int) $data['product_categories']];
        $this->slug = $data['slug'] ?? null;
        $this->sku = $data['sku'] ?? null;
        $this->details = $data['details'];
        $this->weight = (float) $data['weight'];
        $this->weight_unit = $data['weight_unit'];
        $this->length = (float) $data['length'];
        $this->breadth = (float) $data['breadth'];
        $this->height =
                isset($data['height'])
                ? (float) $data['height']
                : null;
        $this->dimension_unit = $data['dimension_unit'];
        $this->private_notes = $data['private_notes'] ?? null;
        $this->shop_id = (int) $data['shop_id'];
        $this->is_b2c_available =
                isset($data['is_b2c_available'])
                ? (bool) $data['is_b2c_available']
                : false;
        $this->is_b2b_available =
                isset($data['is_b2b_available'])
                ? (bool) $data['is_b2b_available']
                : false;
        $this->hsn = (int) $data['hsn'];
        $this->tax_percent = (float) $data['tax_percent'];
        $this->is_active =
                isset($data['is_active'])
                ? (bool) $data['is_active']
                : false;
        $this->is_available_google_merchant =
                isset($data['is_available_google_merchant'])
                ? (bool) $data['is_available_google_merchant']
                : false;
        $this->tags = $data['tags'] ?? '';
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'product_name' => $this->product_name,
            'sku' => $this->sku,
            'details' => $this->details,
            'weight' => $this->weight,
            'weight_unit' => $this->weight_unit,
            'length' => $this->length,
            'breadth' => $this->breadth,
            'height' => $this->height,
            'dimension_unit' => $this->dimension_unit,
            'private_notes' => $this->private_notes,
            'shop_id' => $this->shop_id,
            'is_b2c_available' => $this->is_b2c_available,
            'is_b2b_available' => $this->is_b2b_available,
            'hsn' => $this->hsn,
            'tax_percent' => $this->tax_percent,
            'is_active' => $this->is_active,
            'is_available_google_merchant' => $this->is_available_google_merchant,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }

    public function getTags(): array
    {
        return $this->tags ? explode(',', $this->tags) : [];
    }

    public function getCategories(): array
    {
        return $this->product_categories;
    }
}
