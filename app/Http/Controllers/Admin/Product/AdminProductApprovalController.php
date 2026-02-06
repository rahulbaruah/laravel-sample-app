<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\DTO\Product\ProductApprovalDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductApprovalRequest;
use App\Http\Resources\Product\ProductApprovalResource;
use App\Repositories\Product\ProductApprovalRepository;
use App\Services\ApiResponserService;

class AdminProductApprovalController extends Controller
{
    public function __construct(private ProductApprovalRepository $productApprovalRepository) {}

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
    public function store(ProductApprovalRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $productApproval = $this->productApprovalRepository->view($id);

        $data = [
            'productApproval' => $productApproval ? new ProductApprovalResource($productApproval) : [],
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
    public function update(ProductApprovalRequest $request, int $id)
    {
        $this->productApprovalRepository->update(new ProductApprovalDTO($request->validated()), $id);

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
