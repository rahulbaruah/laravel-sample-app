<?php

declare(strict_types=1);

namespace App\DTO\OldDbMigration;

use App\DTO\Product\ProductB2cPriceDTO;

class OldProductDbDTO
{
    public readonly int $id;

    public readonly string $product_name;

    public readonly string $details;

    public readonly float $price;

    public readonly ?float $weight;

    public readonly ?string $weight_unit;

    public readonly int $shop_id;

    public readonly ?string $notes;

    public readonly ?string $hsn;

    public readonly ?float $length;

    public readonly ?float $breadth;

    public readonly ?float $height;

    public readonly ?string $dimension_unit;

    public readonly ?float $cgst;

    public readonly ?float $sgst;

    public readonly ?float $igst;

    public readonly ?bool $b2b_flag;

    public readonly ?float $tax_percent;

    public readonly ?bool $deactivate;

    public readonly ?string $tags;

    public readonly array|int $product_categories;

    public readonly ?float $discount;

    public readonly ?int $discount_type;

    public readonly ?string $offer_valid_from;

    public readonly ?string $offer_valid_to;

    public function __construct(array $data)
    {
        $this->id = (int) $data['id'];
        $this->product_name = $data['product_name'];
        $this->details = $data['details'] ?? 'N/A';
        $this->price = (float) $data['t_price'];
        $this->weight = (float) $data['weight'];
        $this->weight_unit = $data['weight_unit'] ?? 'kg';
        $this->shop_id = (int) $data['shop_id'];
        $this->notes = $data['notes'];
        $this->hsn = $data['hsn'] ?? '111111';
        $this->length = (float) $data['length'];
        $this->breadth = (float) $data['breadth'];
        $this->height = (float) $data['height'];
        $this->dimension_unit = $data['dimension_unit'] ?? 'cm';
        $this->cgst = (float) $data['cgst'];
        $this->sgst = (float) $data['sgst'];
        $this->igst = (float) $data['igst'];
        $this->b2b_flag = (bool) $data['b2b_flag'];
        $this->tax_percent = (float) $data['igst'];
        $this->deactivate = (bool) $data['deactivate'];
        $this->tags = $data['tags'];
        $this->product_categories = [];

        $this->discount = (float) $data['discount'];
        $this->discount_type = (int) $data['discount_type'];
        $this->offer_valid_from = $data['offer_valid_from'];
        $this->offer_valid_to = $data['offer_valid_to'];
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'product_name' => $this->product_name,
            'details' => $this->details,
            'weight' => $this->weight,
            'weight_unit' => $this->weight_unit,
            'length' => $this->length,
            'breadth' => $this->breadth,
            'height' => $this->height,
            'dimension_unit' => $this->dimension_unit,
            'private_notes' => $this->notes,
            'shop_id' => $this->shop_id,
            // 'is_b2c_available' => $this->is_b2c_available,
            'is_b2b_available' => $this->b2b_flag,
            'hsn' => $this->hsn,
            'tax_percent' => $this->tax_percent,
            'is_active' => $this->deactivate ? false : true,
        ];
    }

    public function getTags(): array
    {
        return $this->tags ? explode(',', $this->tags) : [];
    }

    public function getPriceDto(int $productId): ProductB2cPriceDTO
    {
        $price = $this->price;
        // $taxPercent = $this->tax_percent;

        $discountPercent = null;
        $discountFlat = null;

        if ($this->discount_type === 1) {
            $updatedDiscountType = 'percentage_discount';
            $discountPercent = $this->discount;
        } elseif ($this->discount_type === 2) {
            $updatedDiscountType = 'flat_discount';
            $discountFlat = $this->discount;
        } else {
            $updatedDiscountType = 'none';
        }

        return new ProductB2cPriceDTO([
            'product_id' => $productId,
            'quantity' => 1,
            'price' => $price,
            'discount_type' => $updatedDiscountType,
            'discount_percent' => $discountPercent,
            'discount_flat' => $discountFlat,
            'offer_valid_from' => $this->offer_valid_from,
            'offer_valid_to' => $this->offer_valid_to,
            'has_no_expiry' => 1,
            'is_active' => 1,
        ]);
    }

    // Not Used but method required
    public function getCategories(): array
    {
        return $this->product_categories;
    }
}
