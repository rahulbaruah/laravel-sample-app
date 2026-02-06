<?php
declare(strict_types=1);

namespace App\Http\Resources\Product;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductB2bPriceResource extends JsonResource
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
            'min_qty_text' => $this->min_qty_text,
            'max_qty_text' => $this->max_qty_text,
            'bulk_rate_text' => $this->bulk_rate_text,
            'unit' => $this->unit,
        ];
    }
}
