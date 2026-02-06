<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Cart;

use App\Http\Controllers\Controller;
use App\Repositories\ApiRepositories\Cart\ApiCartRepository;
use App\Services\ApiResponserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiCartAddShippingAddressController extends Controller
{
    public function __construct(
        private ApiCartRepository $apiCartRepository
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $request->validate(
            [
                'user_shipping_address_id' => ['exists:App\Models\UserShippingAddress,id'],
            ],
            [
                'user_shipping_address_id.exists' => 'Shipping Address not available',
            ]
        );

        $userShippingAddressId = $request->input('user_shipping_address_id');

        if ($userShippingAddressId) {
            $this->apiCartRepository->addUserAddressToCart(Auth::user()->id, (int) $userShippingAddressId);

            return (new ApiResponserService)->successResponse(message: __('Shipping address added successfully.'));
        }

        return (new ApiResponserService)->errorResponse(message: __('Unable to add shipping address.'));
    }
}
