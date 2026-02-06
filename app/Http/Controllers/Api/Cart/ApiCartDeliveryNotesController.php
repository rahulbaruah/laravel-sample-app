<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Cart;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Cart\CartDeliveryNotesRequest;
use App\Repositories\ApiRepositories\Cart\ApiCartRepository;
use App\Services\ApiResponserService;

class ApiCartDeliveryNotesController extends Controller
{
    public function __construct(
        private ApiCartRepository $apiCartRepository
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(CartDeliveryNotesRequest $request)
    {
        $validated = $request->validated();

        if ($this->apiCartRepository->updateDeliveryNotesCart($request->user()->id, $validated['delivery_notes'])) {
            return (new ApiResponserService)->successResponse(message: __('Delivery notes added successfully.'));
        }
    }
}
