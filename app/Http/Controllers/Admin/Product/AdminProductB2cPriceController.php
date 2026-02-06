<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\DTO\Product\ProductB2cPriceDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductB2cPriceRequest;
use App\Http\Resources\Product\ProductB2cPriceResource;
use App\Repositories\Product\ProductB2cPriceRepository;
use App\Services\ApiResponserService;

class AdminProductB2cPriceController extends Controller
{
    public function __construct(private ProductB2cPriceRepository $productB2cPriceRepository) {}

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
    public function store(ProductB2cPriceRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $productB2cPrice = $this->productB2cPriceRepository->view($id);

        $data = [
            'productB2cPrice' => $productB2cPrice ? new ProductB2cPriceResource($productB2cPrice) : [],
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
    public function update(ProductB2cPriceRequest $request, int $id)
    {
        $this->productB2cPriceRepository->update(new ProductB2cPriceDTO($request->validated()), $id);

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
