<?php
declare(strict_types=1);

namespace App\Actions\SimilarProducts;

use App\Http\Resources\ApiResources\Product\ApiProductResource;
use App\Http\Resources\ProductCategory\ProductCategorySelectedResource;
use App\Repositories\ApiRepositories\Product\ApiProductRepository;
use App\Repositories\ApiRepositories\SimilarProducts\ApiSimilarProductsRepository;
use App\Services\Wishlist\WishlistService;
use function count;
use Illuminate\Support\Facades\Cache;

class SimilarProductsAction
{
    public function __construct(
        private ApiSimilarProductsRepository $similarProductsRepository,
        private ApiProductRepository $productRepository,
        private WishlistService $wishlistService
    ) {
    }

    public function execute(int $id)
    {
        // $id = product_id
        $similarProductsCollection = Cache::rememberForever('similar_products:'.$id, function () use ($id) {
            return $this->similarProductsRepository->view($id);
        });

        if (! $similarProductsCollection) {
            return [];
        }

        $product = Cache::rememberForever('product:'.$id, function () use ($id) {
            return $this->productRepository->view($id);
        });

        $checkUser = auth('sanctum')->check();

        $user = $checkUser ? auth('sanctum')->user() : null;

        $productCategories = $product->productCategories;

        $productCategory = count($productCategories) ?
                                    new ProductCategorySelectedResource($productCategories->first())
                                    : null;

        $data = [
            'primary_product' => new ApiProductResource($product),
            'primary_product_category' => $productCategory,
            'primary_product_available_in_wishlist' => $checkUser ?
                // @phpstan-ignore-next-line
                $this->wishlistService->checkItemWishlist($user, $product->id)
                : false,
            'products' => ApiProductResource::collection($similarProductsCollection->load('productB2cPrice', 'activeProductB2cOffer')),
            'user_wishlist_items' => $checkUser ?
                // @phpstan-ignore-next-line property.notFound
                $user->wishlistItems->pluck('product_id')->toArray()
                : [],
        ];

        return $data;
    }
}
