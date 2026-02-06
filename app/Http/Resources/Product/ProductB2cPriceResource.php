<?php
declare(strict_types=1);

namespace App\Http\Resources\Product;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductB2cPriceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $b2cOffer = $this->b2cOffer;
        $stock = $this->stock;

        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'price' => $this->price,
            'final_price' => $this->final_price,
            'quantity' => $stock?->quantity,
            'offer' => $b2cOffer ? new ProductB2cOfferResource($b2cOffer) : [],
        ];
    }
}
