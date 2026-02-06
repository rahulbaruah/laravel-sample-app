<?php
declare(strict_types=1);

namespace App\Http\Resources\Product;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductB2cOfferResource extends JsonResource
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
            'discount_type' => $this->discount_type, // @return DiscountTypeEnum
            'discount_percent' => $this->discount_percent ?? null,
            'discount_flat' => $this->discount_flat ?? null,
            'discount_amount' => $this->discount_amount ?? null,
            'offer_valid_from' => $this->offer_valid_from ?? null,
            'offer_valid_to' => $this->offer_valid_to ?? null,
            'has_no_expiry' => $this->has_no_expiry ?? null,
            'is_active' => $this->is_active ?? null,
        ];
    }
}
