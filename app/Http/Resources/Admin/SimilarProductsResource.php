<?php
declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Http\Resources\ApiResources\Search\ApiAutocompleteResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SimilarProductsResource extends JsonResource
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
            'product' => new ApiAutocompleteResource($this->product),
            // 'similar_product_ids' => $this->similar_product_ids,
            'similar_products' => ApiAutocompleteResource::collection($this->similarProducts),
            'distances' => $this->distances,
        ];
    }
}
