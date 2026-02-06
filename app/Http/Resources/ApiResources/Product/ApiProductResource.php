<?php

declare(strict_types=1);

namespace App\Http\Resources\ApiResources\Product;

use App\Http\Resources\Product\ProductB2bPriceResource;
use App\Http\Resources\Product\ProductB2cOfferResource;
use App\Http\Resources\Product\ProductMediaResource;
use App\Http\Resources\ProductCategory\ProductCategorySelectedResource;
use App\Services\Product\ProductMediaHelperService;

use function count;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $productMediaQuery = $this->activeProductMedia;
        $b2cOffer = $this->activeProductB2cOffer;

        return [
            'id' => $this->id,
            'product_name' => $this->product_name,
            'path' => $this->path ?? null,
            'details' => $this->details,
            'price' => $this->productB2cPrice?->price,
            'final_price' => $this->productB2cPrice?->final_price,
            'offer' => $b2cOffer ? new ProductB2cOfferResource($this->activeProductB2cOffer) : null,
            'is_similar_products_available' => $this->isSimilarProductsAvailable,
            'media' => [
                'main' => (new ProductMediaHelperService)->groupMainProductMediaBySizes($productMediaQuery),
                // 'main' => new ProductMediaResource($productMediaQuery->where('is_primary', true)->first()),
                // 'gallery' => ProductMediaResource::collection($productMediaQuery->where('is_primary', false)),
            ],
        ];
    }

    public function productPage(Request $request): array
    {
        $productMediaQuery = $this->activeProductMedia;

        // $checkUser = auth('sanctum')->check();
        // $user = $checkUser ? auth('sanctum')->user() : null;

        $productCategories = $this->productCategories;

        $productCategory = count($productCategories) ?
                                    new ProductCategorySelectedResource($productCategories->first())
                                    : null;

        $productDataArr = $this->toArray($request);

        $moreProductDataArr = [
            'media' => [
                'main' => (new ProductMediaHelperService)->groupMainProductMediaBySizes($productMediaQuery),
                'gallery' => (new ProductMediaHelperService)->groupGalleryProductMediaBySizes($productMediaQuery),
            ],
            'is_b2c_available' => $this->is_b2c_available,
            'is_b2b_available' => $this->is_b2b_available,
            'product_category' => $productCategory,
            'quantity' => $this->productStock?->quantity,
            'b2b' => ProductB2bPriceResource::collection($this->productB2bPrice),
            'tags' => $this->getTagNames(),
        ];

        return array_merge($productDataArr, $moreProductDataArr);
    }

    /* public function mainImageGroup(Collection $media)
    {
        return $media->groupBy('screen_size')
                    ->map(function ($item, $key) {
                        return new ProductMediaResource($item[0]);
                    });
    } */

    /* public function galleryImageGroup(Collection $media)
    {
        return $media->groupBy('filename')
                    ->map(function ($itemsByFilename, $key) {
                        return $itemsByFilename->groupBy('screen_size')
                                            ->map(function ($item) {
                                                return new ProductMediaResource($item[0]);
                                            });
                    });
    } */
}
