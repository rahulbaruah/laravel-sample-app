<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Featured;

use App\Actions\FeaturedListProductsAction;
use App\Http\Controllers\Controller;
use App\Repositories\ApiRepositories\ApiFeaturedListRepository;
use App\Repositories\ApiRepositories\Product\ApiProductRepository;
use App\Services\ApiResponserService;

class ApiFeaturedProductsController extends Controller
{
    public function __construct(
        private ApiProductRepository $productRepository,
        private ApiFeaturedListRepository $featuredListRepository
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
        $featuredListProductsAction = new FeaturedListProductsAction(
            $this->productRepository,
            $this->featuredListRepository
        );
        $data = $featuredListProductsAction->execute($id);

        if (! $data) {
            return (new ApiResponserService)->errorResponse(__('Featured list not found.'), 404);
        }

        return (new ApiResponserService)->successResponse($data);
    }
}
