<?php

declare(strict_types=1);

namespace App\Actions;

use App\Http\Resources\ApiResources\Product\ApiProductResource;
use App\Repositories\ApiRepositories\ApiFeaturedListRepository;
use App\Repositories\ApiRepositories\Product\ApiProductRepository;
use Illuminate\Support\Facades\Cache;

class FeaturedListProductsAction
{
    public function __construct(
        private ApiProductRepository $productRepository,
        private ApiFeaturedListRepository $featuredListRepository
    ) {
    }

    public function execute(int $id)
    {
        $featuredList = $this->featuredListRepository->view($id);

        if (! $featuredList) {
            return [];
        }

        $products = Cache::rememberForever('featured_products:'.$id, function () use ($featuredList) {
            return $this->productRepository->viewByProductIds($featuredList->product_ids);
        });

        $data = [
            'products' => ApiProductResource::collection($products->load('productB2cPrice')),
            'user_wishlist_items' => auth('sanctum')->check() ?
                // @phpstan-ignore-next-line property.notFound
                auth('sanctum')->user()->wishlistItems->pluck('product_id')->toArray()
                : [],
            'featured_title' => $featuredList->title,
            'view_more_link' => $featuredList->view_more_link,
        ];

        return $data;
    }
}
