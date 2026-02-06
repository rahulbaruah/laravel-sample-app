<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Order;

use App\Contracts\Order\OrderItemRepositoryInterface;
use App\DTO\Order\Admin\AdminOrderItemDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\OrderItemRequest;
use App\Http\Resources\Order\OrderItemResource;
use App\Services\ApiResponserService;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function __construct(private OrderItemRepositoryInterface $orderItemRepository) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return OrderItemResource::collection($this->orderItemRepository->index());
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
        return new OrderItemResource($this->orderItemRepository->view($id));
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
    public function update(OrderItemRequest $request, int $id)
    {
        $this->orderItemRepository->update(new AdminOrderItemDTO($request->validated()), $id);

        return (new ApiResponserService)->successResponse(message: __('Order updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        //
    }
}
