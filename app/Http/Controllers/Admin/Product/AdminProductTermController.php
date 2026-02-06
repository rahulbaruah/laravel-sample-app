<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\DTO\Product\ProductTermDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductTermRequest;
use App\Http\Resources\Product\ProductTermResource;
use App\Repositories\Product\ProductTermRepository;
use App\Services\ApiResponserService;

class AdminProductTermController extends Controller
{
    public function __construct(private ProductTermRepository $productTermRepository) {}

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
    public function store(ProductTermRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $productTerm = $this->productTermRepository->view($id);

        $data = [
            'productTerm' => $productTerm ? new ProductTermResource($productTerm) : [],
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
    public function update(ProductTermRequest $request, int $id)
    {
        $this->productTermRepository->update(new ProductTermDTO($request->validated()), $id);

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
