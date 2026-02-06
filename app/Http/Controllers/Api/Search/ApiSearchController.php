<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Search;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResources\Search\ApiSearchPaginationResource;
use App\Repositories\ApiRepositories\Product\ApiProductRepository;
use App\Services\ApiResponserService;
use Illuminate\Http\Request;

class ApiSearchController extends Controller
{
    public function __construct(
        private ApiProductRepository $productRepository,
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $searchStr = trim($request->input('q'));

        $data = [
            'products' => new ApiSearchPaginationResource(
                $this->productRepository->search($searchStr)
            ),
            'user_wishlist_items' => auth('sanctum')->check() ?
                auth('sanctum')->user()->wishlistItems->pluck('product_id')->toArray()
                : [],
        ];

        return (new ApiResponserService)->successResponse($data);
    }
}
