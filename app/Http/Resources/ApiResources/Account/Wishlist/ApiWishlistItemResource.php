<?php
declare(strict_types=1);

namespace App\Http\Resources\ApiResources\Account\Wishlist;

use App\Http\Resources\ApiResources\Product\ApiProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiWishlistItemResource extends JsonResource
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
            'product' => new ApiProductResource($this->product),
        ];
    }
}
