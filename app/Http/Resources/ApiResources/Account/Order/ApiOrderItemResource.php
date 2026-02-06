<?php
declare(strict_types=1);

namespace App\Http\Resources\ApiResources\Account\Order;

use App\Services\Product\ProductMediaHelperService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiOrderItemResource extends JsonResource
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
            'order_id' => $this->order_id,
            'order_date' => $this->created_at,
            'product_name' => $this->product_name,
            'path' => $this->product?->path,
            'media' => [
                'main' => (new ProductMediaHelperService)->groupMainOrderItemMediaBySizes($this->orderItemMedia),
            ],
            'quantity' => $this->quantity,
            'quantity_unit' => $this->quantity_unit,
            'variation_text' => $this->variation_text,
            'delivery_status' => $this->delivery_status,
        ];
    }
}
