<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\SimilarProducts;

use App\Actions\SimilarProducts\SimilarProductsAction;
use App\Http\Controllers\Controller;
use App\Repositories\ApiRepositories\Product\ApiProductRepository;
use App\Repositories\ApiRepositories\SimilarProducts\ApiSimilarProductsRepository;
use App\Services\ApiResponserService;
use App\Services\Wishlist\WishlistService;

class ApiViewSimilarProductsController extends Controller
{
    public function __construct(
        private ApiSimilarProductsRepository $similarProductsRepository,
        private ApiProductRepository $productRepository,
        private WishlistService $wishlistService
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
        $similarProductsAction = new SimilarProductsAction(
            $this->similarProductsRepository,
            $this->productRepository,
            $this->wishlistService
        );

        $data = $similarProductsAction->execute($id);

        if (! $data) {
            return (new ApiResponserService)->errorResponse(__('Similar products not available.'), 404);
        }

        return (new ApiResponserService)->successResponse($data);
    }
}
