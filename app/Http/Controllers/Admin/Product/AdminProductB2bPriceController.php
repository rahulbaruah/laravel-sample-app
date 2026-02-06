<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\DTO\Product\ProductB2bPriceArrayDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductB2bPriceRequest;
use App\Http\Resources\Product\ProductB2bPriceResource;
use App\Repositories\Product\ProductB2bPriceRepository;
use App\Services\ApiResponserService;

class AdminProductB2bPriceController extends Controller
{
    public function __construct(private ProductB2bPriceRepository $productB2bPriceRepository) {}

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
    public function store(ProductB2bPriceRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $productB2bPrice = $this->productB2bPriceRepository->view($id);

        $data = [
            'productB2bPrices' => $productB2bPrice ? ProductB2bPriceResource::collection($productB2bPrice) : [],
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
    public function update(ProductB2bPriceRequest $request, int $id)
    {
        $this->productB2bPriceRepository->update(new ProductB2bPriceArrayDTO($request->validated()), $id);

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
