<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\SimilarProducts;

use App\Contracts\SimilarProducts\SimilarProductsRepositoryInterface;
use App\DTO\SimilarProducts\SimilarProductsDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SimilarProductsRequest;
use App\Http\Resources\Admin\SimilarProductsResource;
use App\Services\ApiResponserService;

class AdminSimilarProductsController extends Controller
{
    public function __construct(private SimilarProductsRepositoryInterface $repository) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return SimilarProductsResource::collection($this->repository->index());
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
    public function store(SimilarProductsRequest $request)
    {
        $this->repository->store(new SimilarProductsDTO($request->validated()));

        return (new ApiResponserService)->successResponse(message: __('Similar products created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $data = [
            'similar_product_data' => new SimilarProductsResource($this->repository->view($id)),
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
    public function update(SimilarProductsRequest $request, int $id)
    {
        $this->repository->update(new SimilarProductsDTO($request->validated()), $id);

        return (new ApiResponserService)->successResponse(message: __('Similar products updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        if ($this->repository->destroy($id)) {
            return (new ApiResponserService)->successResponse(message: __('Similar products deleted successfully.'));
        }

        return (new ApiResponserService)->errorResponse(message: __('Similar products cannot be deleted.'));
    }
}
