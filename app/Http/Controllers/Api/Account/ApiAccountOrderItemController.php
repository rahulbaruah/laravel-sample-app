<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Account;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResources\Account\Order\ApiOrderItemDetailsResource;
use App\Http\Resources\ApiResources\Account\Order\ApiOrderItemPaginationResource;
use App\Repositories\ApiRepositories\Order\ApiOrderItemRepository;
use Illuminate\Http\Request;

class ApiAccountOrderItemController extends Controller
{
    public function __construct(
        private ApiOrderItemRepository $apiOrderItemRepository,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return new ApiOrderItemPaginationResource($this->apiOrderItemRepository->index());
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        return new ApiOrderItemDetailsResource($this->apiOrderItemRepository->view($id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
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
