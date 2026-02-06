<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\DTO\Product\ProductShippingCostDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductShippingCostRequest;
use App\Http\Resources\Product\ProductShippingCostResource;
use App\Repositories\Product\ProductShippingCostRepository;
use App\Services\ApiResponserService;

class AdminProductShippingCostController extends Controller
{
    public function __construct(private ProductShippingCostRepository $productShippingCostRepository) {}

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
    public function store(ProductShippingCostRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $productShippingCost = $this->productShippingCostRepository->view($id);

        $data = [
            'productShippingCost' => $productShippingCost ? new ProductShippingCostResource($productShippingCost) : [],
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
    public function update(ProductShippingCostRequest $request, int $id)
    {
        $this->productShippingCostRepository->update(new ProductShippingCostDTO($request->validated()), $id);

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
