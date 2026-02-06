<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\ProductCategory;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResources\Product\ApiProductPaginationResource;
use App\Http\Resources\ApiResources\ProductCategory\ApiProductCategoryResource;
use App\Repositories\ApiRepositories\Product\ApiProductRepository;
use App\Repositories\ApiRepositories\ProductCategory\ApiProductCategoryRepository;
use App\Services\ApiResponserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ApiProductCategoryController extends Controller
{
    public function __construct(
        private ApiProductCategoryRepository $productCategoryRepository,
        private ApiProductRepository $productRepository
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $page = (int) request('page');

        $allParentProductCategories = Cache::rememberForever('getAllProductCategories:'.$page, function () {
            return $this->productCategoryRepository->getAllProductCategories();
        });

        return ApiProductCategoryResource::collection(
            $allParentProductCategories
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug, int $id)
    {
        $page = (int) request('page');

        $productCategoryDetails = Cache::rememberForever('productCategory:'.$id, function () use ($id) {
            return $this->productCategoryRepository->show($id);
        });

        if (! $productCategoryDetails) {
            return (new ApiResponserService)->errorResponse(__('Category not found.'), 404);
        }

        $productCategoryProducts = Cache::rememberForever('productCategoryProducts:'.$id.':'.$page, function () use ($productCategoryDetails) {
            return $this->productRepository->viewByCategory($productCategoryDetails->id);
        });

        $data = [
            'product_category_details' => new ApiProductCategoryResource(
                $productCategoryDetails
            ),
            'products' => new ApiProductPaginationResource(
                $productCategoryProducts
            ),
            'user_wishlist_items' => auth('sanctum')->check() ?
                auth('sanctum')->user()->wishlistItems->pluck('product_id')->toArray()
                : [],
            // 'child_categories' => ApiProductCategoryResource::collection(
            //     $this->productCategoryRepository->getAllChildProductCategories($id)
            // ),
        ];

        return (new ApiResponserService)->successResponse($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
