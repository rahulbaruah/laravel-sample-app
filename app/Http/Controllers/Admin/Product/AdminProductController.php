<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\Contracts\Product\ProductRepositoryInterface;
use App\DTO\Product\ProductDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductRequest;
use App\Http\Resources\Product\ProductPaginationResource;
use App\Http\Resources\Product\ProductResource;
use App\Http\Resources\ProductCategory\ProductCategoryResource;
use App\Http\Resources\ShopResource;
use App\Services\ApiResponserService;

class AdminProductController extends Controller
{
    public function __construct(private ProductRepositoryInterface $productRepository) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'products' => new ProductPaginationResource($this->productRepository->index()),
            'categories' => ProductCategoryResource::collection($this->productRepository->getAllCategories()),
            'all_tags' => $this->productRepository->getAllTags(),
        ];

        return (new ApiResponserService)->successResponse($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'shops' => ShopResource::collection($this->productRepository->getAllShops()),
            'categories' => ProductCategoryResource::collection($this->productRepository->getAllCategories()),
            'all_tags' => $this->productRepository->getAllTags(),
        ];

        return (new ApiResponserService)->successResponse($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $this->productRepository->store(new ProductDTO($request->validated()));

        return (new ApiResponserService)->successResponse(message: __('Product created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $product = new ProductResource($this->productRepository->view($id), 'show');

        $data = [
            'product' => $product,
            'shops' => ShopResource::collection($this->productRepository->getAllShops()),
            'categories' => ProductCategoryResource::collection($this->productRepository->getAllCategories()),
            'all_tags' => $this->productRepository->getAllTags(),
        ];

        return (new ApiResponserService)->successResponse($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        return $this->show($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, int $id)
    {
        $this->productRepository->update(new ProductDTO($request->validated()), $id);

        return (new ApiResponserService)->successResponse(message: __('Product updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        if ($this->productRepository->destroy($id)) {
            return (new ApiResponserService)->successResponse(message: __('Product deleted successfully.'));
        }

        return (new ApiResponserService)->errorResponse(message: __('Product cannot be deleted.'));
    }
}
