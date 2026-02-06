<?php
declare(strict_types=1);

namespace App\Http\Resources\Product;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductShippingCostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'is_available_for_export' => $this->is_available_for_export ?? false,
            'shipping_cost_type' => $this->shipping_cost_type, // @return ShippingCostTypeEnum
            'flat_shipping_cost_national' => $this->flat_shipping_cost_national ?? null,
            'flat_shipping_cost_international' => $this->flat_shipping_cost_international ?? null,
            'shipping_rate_national' => $this->shipping_rate_national ?? null,
            'shipping_rate_international' => $this->shipping_rate_international ?? null,
            'shipping_rate_unit' => $this->shipping_rate_unit ?? null,
        ];
    }
}
