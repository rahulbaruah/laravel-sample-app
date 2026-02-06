<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\DTO\Product\ProductSpecificationArrayDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductSpecificationRequest;
use App\Http\Resources\Product\ProductSpecificationResource;
use App\Repositories\Product\ProductSpecificationRepository;
use App\Services\ApiResponserService;

class AdminProductSpecificationController extends Controller
{
    public function __construct(private ProductSpecificationRepository $productSpecificationRepository) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(ProductSpecificationRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $productSpecification = $this->productSpecificationRepository->view($id);

        $data = [
            'productSpecifications' => $productSpecification
             ? ProductSpecificationResource::collection($productSpecification)
             : [],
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
    public function update(ProductSpecificationRequest $request, int $id)
    {
        $this->productSpecificationRepository->update(new ProductSpecificationArrayDTO($request->validated()), $id);

        return (new ApiResponserService)->successResponse(message: __('Updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        //
    }
}
