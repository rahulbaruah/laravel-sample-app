<?php
declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Http\Resources\ApiResources\Search\ApiAutocompleteResource;
use App\Http\Resources\ProductCategory\ProductCategoryResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FeaturedListResource extends JsonResource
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
            'title' => $this->title,
            // 'product_ids' => $this->product_ids,
            'view_more_link' => $this->view_more_link,
            'products' => ApiAutocompleteResource::collection($this->products),
            'page_type' => $this->page_type,
            'page_type_id' => $this->page_type_id,
            'product_category' => new ProductCategoryResource($this->productCategory),
            'is_active' => (bool) $this->is_active,
        ];
    }
}
