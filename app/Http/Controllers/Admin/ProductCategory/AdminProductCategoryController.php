<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\ProductCategory;

use App\Contracts\ProductCategory\ProductCategoryRepositoryInterface;
use App\DTO\ProductCategoryDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductCategory\ProductCategoryRequest;
use App\Http\Resources\ProductCategory\ProductCategoryResource;
use App\Services\ApiResponserService;
use Illuminate\Http\JsonResponse;

class AdminProductCategoryController extends Controller
{
    public function __construct(private ProductCategoryRepositoryInterface $productCategoryRepository) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return ProductCategoryResource::collection($this->productCategoryRepository->index());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): JsonResponse
    {
        $data = [
            'product_categories' => ProductCategoryResource::collection(
                $this->productCategoryRepository->getAllProductCategories()
            ),
            'all_tags' => $this->productCategoryRepository->getAllTags(),
        ];

        return (new ApiResponserService)->successResponse($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductCategoryRequest $request): JsonResponse
    {
        $this->productCategoryRepository->store(new ProductCategoryDTO($request->validated()));

        return (new ApiResponserService)->successResponse(message: __('Product Category created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $productCategory = new ProductCategoryResource($this->productCategoryRepository->view($id));

        $data = [
            'product_category' => $productCategory,
            'product_categories' => ProductCategoryResource::collection(
                $this->productCategoryRepository->getExceptProductCategories($id)
            ),
            'all_tags' => $this->productCategoryRepository->getAllTags(),
        ];

        return (new ApiResponserService)->successResponse($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): JsonResponse
    {
        return $this->show($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductCategoryRequest $request, int $id): JsonResponse
    {
        $this->productCategoryRepository->update(new ProductCategoryDTO($request->validated()), $id);

        return (new ApiResponserService)->successResponse(message: __('Product Category updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        if ($this->productCategoryRepository->destroy($id)) {
            return (new ApiResponserService)->successResponse(message: __('Product Category deleted successfully.'));
        }

        return (new ApiResponserService)->errorResponse(message: __('Product Category cannot be deleted.'));
    }
}
