<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Cart;

use App\Http\Controllers\Controller;
use App\Repositories\ApiRepositories\Cart\ApiCartRepository;
use App\Services\ApiResponserService;
use Illuminate\Http\Request;

class ApiCartCountController extends Controller
{
    public function __construct(
        private ApiCartRepository $apiCartRepository,
    ) {
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $cart = $this->apiCartRepository->getUserCart($request->user()->id);

        $data = [
            'count' => $cart->cartItems->count(),
        ];

        return (new ApiResponserService)->successResponse($data);
    }
}
