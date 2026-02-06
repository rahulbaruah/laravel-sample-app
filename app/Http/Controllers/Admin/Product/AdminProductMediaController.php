<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\Contracts\Product\ProductMediaInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductMediaRequest;
use App\Http\Resources\Product\ProductMediaResource;
use App\Services\ApiResponserService;

class AdminProductMediaController extends Controller
{
    public function __construct(
        private ProductMediaInterface $productMediaRepository
    ) {}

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
    public function store(ProductMediaRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $productMedia = $this->productMediaRepository->view($id);

        $data = [
            'primary' => $productMedia['primary'] ? new ProductMediaResource($productMedia['primary']) : null,
            'gallery' => $productMedia['gallery'] ? ProductMediaResource::collection($productMedia['gallery']) : [],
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
    public function update(ProductMediaRequest $request, int $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        //
    }
}
