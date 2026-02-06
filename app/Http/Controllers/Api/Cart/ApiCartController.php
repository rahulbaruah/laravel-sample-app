<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Cart;

use App\DTO\Cart\CartItemDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Cart\CartStoreRequest;
use App\Http\Resources\ApiResources\Cart\ApiCartItemResource;
use App\Repositories\ApiRepositories\Cart\ApiCartRepository;
use App\Services\ApiResponserService;
use App\Services\Cart\CartService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiCartController extends Controller
{
    public function __construct(
        private ApiCartRepository $apiCartRepository,
        private CartService $cartService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cartArr = $this->cartService->showCart(Auth::user()->id, false);

        if ($cartArr) {
            $data = [
                'discount_code' => $cartArr['discount_code'],
                'cart_total' => $cartArr['cartTotal'],
                'cart_items' => ApiCartItemResource::collection($cartArr['cartItems']),
            ];

            return (new ApiResponserService)->successResponse($data);
        }

        return (new ApiResponserService)->successResponse(message: __('Cart empty.'));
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
    public function store(CartStoreRequest $request)
    {
        $validated = $request->validated();

        $cart = $this->apiCartRepository->getUserCart($request->user()->id);

        $validated['cart_id'] = $cart->id;

        if (! isset($validated['quantity'])) {
            $validated['quantity'] = 1;
        }

        try {
            $this->cartService->addCartItem(new CartItemDTO($validated));

            return (new ApiResponserService)->successResponse(message: __('Item added to Cart successfully.'));
        } catch (Exception $e) {
            // 409 Conflict: This code is suitable when the request conflicts with the current state of the server. For example, if an item cannot be added because it's already in the cart and only one instance is allowed, or if the requested quantity exceeds available stock, a 409 would be an appropriate response.
            return (new ApiResponserService)->errorResponse(message: $e->getMessage(), code: 409);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        try {
            $this->cartService->deleteCartItem($id);

            return (new ApiResponserService)->successResponse(message: __('Item removed successfully.'));
        } catch (Exception $e) {
            return (new ApiResponserService)->errorResponse(message: __('Unable to remove item from cart. Please try later.'));
        }
    }
}
