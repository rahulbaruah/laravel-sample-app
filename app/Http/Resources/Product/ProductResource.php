<?php
declare(strict_types=1);

namespace App\Http\Resources\Product;

use App\Enums\ScreenSizeEnum;
use App\Http\Resources\ProductCategory\ProductCategorySelectedResource;
use App\Services\Product\ProductMediaHelperService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    private $action;

    public function __construct($resource, $action = '')
    {
        parent::__construct($resource);
        $this->action = $action;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if ($this->action === 'show') {
            $productMedia = $this->relationLoaded('activeProductMedia')
                ? (new ProductMediaHelperService)->getSingleProductMedia($this->activeProductMedia, true, ScreenSizeEnum::Xl)
                : null;
            $productMedia = [$productMedia];
        } else {
            $productMedia = $this->relationLoaded('activeProductMedia')
                ? (new ProductMediaHelperService)->mainMediaForAutocomplete($this->activeProductMedia)
                : null;
        }

        return [
            'id' => $this->id,
            'product_name' => $this->product_name,
            'product_categories_selected' => ProductCategorySelectedResource::collection($this->productCategories),
            // 'path' => $this->path ?? null,
            'sku' => $this->sku ?? null,
            'details' => $this->details ?? null,
            'weight' => $this->weight ?? null,
            'weight_unit' => $this->weight_unit ?? null,
            'length' => $this->length ?? null,
            'breadth' => $this->breadth ?? null,
            'height' => $this->height ?? null,
            'dimension_unit' => $this->dimension_unit ?? null,
            'private_notes' => $this->private_notes ?? null,
            'shop_id' => $this->shop_id ?? null,
            'is_b2c_available' => $this->is_b2c_available ?? null,
            'is_b2b_available' => $this->is_b2b_available ?? null,
            'is_similar_products_available' => $this->isSimilarProductsAvailable,
            'hsn' => $this->hsn ?? null,
            'tax_percent' => $this->tax_percent ?? null,
            'is_active' => $this->is_active ?? null,
            'is_approved' => $this->is_approved ?? null,
            'is_available_google_merchant' => $this->is_available_google_merchant ?? null,
            'tag_names' => $this->getTagNames(),
            'media' => [
                'main' => $productMedia,
            ],
        ];
    }
}
