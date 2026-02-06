<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Product;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResources\Product\ApiProductResource;
use App\Repositories\ApiRepositories\Product\ApiProductRepository;
use App\Services\ApiResponserService;
use App\Services\Cart\CartService;
use App\Services\Wishlist\WishlistService;
use Cache;
use Illuminate\Http\Request;

class ApiViewProductController extends Controller
{
    public function __construct(
        private ApiProductRepository $productRepository,
        private CartService $cartService,
        private WishlistService $wishlistService
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $slug, int $id)
    {
        $product = Cache::rememberForever('product:'.$id, function () use ($id) {
            return $this->productRepository->view($id);
        });

        if (! $product) {
            return (new ApiResponserService)->errorResponse(__('Product not found.'), 404);
        }

        $checkUser = auth('sanctum')->check();

        $user = $checkUser ? auth('sanctum')->user() : null;

        $data = [
            'product' => (new ApiProductResource($product))->productPage($request),
            'available_in_cart' => $checkUser ?
                // @phpstan-ignore-next-line
                $this->cartService->checkItemCart($user, $product->id)
                : false,
            'available_in_wishlist' => $checkUser ?
                // @phpstan-ignore-next-line
                $this->wishlistService->checkItemWishlist($user, $product->id)
                : false,
        ];

        return (new ApiResponserService)->successResponse($data);
    }
}
