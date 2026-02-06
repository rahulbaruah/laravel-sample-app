<?php
declare(strict_types=1);

namespace App\Http\Resources\ApiResources\Cart;

use App\Http\Resources\ApiResources\Product\ApiProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiCartItemResource extends JsonResource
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
            'quantity' => $this->quantity,
            'customer_notes' => $this->customer_notes ?? null,
            'product' => new ApiProductResource($this->product),
        ];
    }
}
