<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Cart;

use App\DTO\Cart\CartItemDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Cart\CartDecrementRequest;
use App\Repositories\ApiRepositories\Cart\ApiCartRepository;
use App\Services\ApiResponserService;
use App\Services\Cart\CartService;
use Exception;

class ApiCartDecrementController extends Controller
{
    public function __construct(
        private ApiCartRepository $apiCartRepository,
        private CartService $cartService
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(CartDecrementRequest $request)
    {
        $validated = $request->validated();

        $cart = $this->apiCartRepository->getUserCart($request->user()->id);

        $validated['cart_id'] = $cart->id;

        if (! isset($validated['quantity'])) {
            $validated['quantity'] = 1;
        }

        try {
            $this->cartService->decrementCartItem(new CartItemDTO($validated));

            return (new ApiResponserService)->successResponse(message: __('Item quantity decreased.'));
        } catch (Exception $e) {
            return (new ApiResponserService)->errorResponse(message: $e->getMessage());
        }
    }
}
