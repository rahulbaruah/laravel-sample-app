<?php

declare(strict_types=1);

namespace App\DTO\Product;

class ProductBulkActionDTO
{
    /**
     * @var int[]
     */
    public readonly array $product_ids;

    /**
     * @var int[]|null
     */
    public readonly ?array $product_categories;

    // public readonly ?bool $b2c_b2b_flag;

    public readonly ?bool $is_b2c_available;

    public readonly ?bool $is_b2b_available;

    // public readonly ?bool $hsn_tax_flag;

    public readonly ?int $hsn;

    public readonly ?float $tax_percent;

    // public readonly ?bool $active_inactive_flag;

    public readonly ?bool $is_active;

    // public readonly ?bool $tags_flag;

    public readonly ?string $tags;

    public function __construct(array $data)
    {
        $this->product_ids = is_array($data['product_ids'])
                                        ? $data['product_ids']
                                        : [(int) $data['product_ids']];

        if (isset($data['product_categories']) && ! empty($data['product_categories'])) {
            $categories = is_array($data['product_categories'])
                ? array_filter($data['product_categories'], static fn ($v) => ! is_null($v))
                : [(int) $data['product_categories']];
            $this->product_categories = ! empty($categories) ? $categories : null;
        } else {
            $this->product_categories = null;
        }
        // $this->b2c_b2b_flag = isset($data['b2c_b2b_flag']) ? (bool) $data['b2c_b2b_flag'] : null; //Does not exist in Product model
        $this->is_b2c_available = isset($data['b2c_b2b_flag']) ? (bool) $data['is_b2c_available'] : null;
        $this->is_b2b_available = isset($data['b2c_b2b_flag']) ? (bool) $data['is_b2b_available'] : null;
        // $this->hsn_tax_flag = isset($data['hsn_tax_flag']) ? (bool) $data['hsn_tax_flag'] : null; //Does not exist in Product model
        $this->hsn = isset($data['hsn_tax_flag']) ? (int) $data['hsn'] : null;
        $this->tax_percent = isset($data['tax_percent']) ? (float) $data['tax_percent'] : null;
        // $this->active_inactive_flag = isset($data['active_inactive_flag']) ? (bool) $data['active_inactive_flag'] : null; //Does not exist in Product model
        $this->is_active = isset($data['active_inactive_flag']) ? (bool) $data['is_active'] : null;
        // $this->tags_flag = isset($data['tags_flag']) ? (bool) $data['tags_flag'] : null; //Does not exist in Product model

        $this->tags = isset($data['tags_flag']) ? $data['tags'] : null;
    }

    public function toArray(): array
    {
        return [
            'product_ids' => $this->product_ids,
            'product_categories' => $this->product_categories,
            // 'b2c_b2b_flag' => $this->b2c_b2b_flag,
            'is_b2c_available' => $this->is_b2c_available,
            'is_b2b_available' => $this->is_b2b_available,
            // 'hsn_tax_flag' => $this->hsn_tax_flag,
            'hsn' => $this->hsn,
            'tax_percent' => $this->tax_percent,
            // 'active_inactive_flag' => $this->active_inactive_flag,
            'is_active' => $this->is_active,
            // 'tags_flag' => $this->tags_flag,
            // 'tags' => $this->tags,
        ];
    }

    public function getTags(): array
    {
        return $this->tags ? explode(',', $this->tags) : [];
    }
}
