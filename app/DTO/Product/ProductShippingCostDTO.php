<?php

declare(strict_types=1);

namespace App\DTO\Product;

class ProductShippingCostDTO
{
    public readonly ?int $id;

    public readonly int $product_id;

    public readonly ?bool $is_available_for_export;

    public readonly ?string $shipping_cost_type;

    public readonly ?float $flat_shipping_cost_national;

    public readonly ?float $shipping_rate_national;

    public readonly ?float $flat_shipping_cost_international;

    public readonly ?string $international_shipping_cost_type;

    public readonly ?float $shipping_rate_international;

    public readonly ?string $shipping_rate_unit;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;

        $this->product_id = isset($data['product_id']) ? (int) $data['product_id'] : null;

        $this->is_available_for_export =
                isset($data['is_available_for_export'])
                ? (bool) $data['is_available_for_export']
                : false;

        $this->shipping_cost_type = $data['shipping_cost_type'] ?? null;

        $this->flat_shipping_cost_national =
                isset($data['flat_shipping_cost_national'])
                ? (float) $data['flat_shipping_cost_national']
                : null;

        $this->shipping_rate_national =
                isset($data['shipping_rate_national'])
                ? (float) $data['shipping_rate_national']
                : null;

        $this->international_shipping_cost_type = $data['international_shipping_cost_type'] ?? null;

        $this->flat_shipping_cost_international =
                isset($data['flat_shipping_cost_international'])
                ? (float) $data['flat_shipping_cost_international']
                : null;

        $this->shipping_rate_international =
                isset($data['shipping_rate_international'])
                ? (float) $data['shipping_rate_international']
                : null;

        $this->shipping_rate_unit = $data['shipping_rate_unit'] ?? null;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'is_available_for_export' => $this->is_available_for_export,
            'shipping_cost_type' => $this->shipping_cost_type,
            'flat_shipping_cost_national' => $this->flat_shipping_cost_national,
            'shipping_rate_national' => $this->shipping_rate_national,
            'international_shipping_cost_type' => $this->international_shipping_cost_type,
            'flat_shipping_cost_international' => $this->flat_shipping_cost_international,
            'shipping_rate_international' => $this->shipping_rate_international,
            'shipping_rate_unit' => $this->shipping_rate_unit,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
