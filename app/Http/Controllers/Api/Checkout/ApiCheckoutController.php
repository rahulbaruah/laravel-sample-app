<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Checkout;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResources\UserShippingAddress\ApiUserShippingAddressResource;
use App\Repositories\ApiRepositories\UserShippingAddress\ApiUserShippingAddressRepository;
use App\Services\ApiResponserService;
use App\Services\Cart\CartService;
use App\Services\Order\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiCheckoutController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private ApiUserShippingAddressRepository $apiUserShippingAddressRepository,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cartArr = $this->cartService->showCart(Auth::user()->id);

        if ($cartArr['cartItems']->count() === 0) {
            return (new ApiResponserService)->successResponse(message: __('Cart empty.'));
        }

        if ($cartArr) {
            $selectedShippingAddress = $cartArr['user_shipping_address_id'] ?
                                            $this->apiUserShippingAddressRepository
                                                ->view($cartArr['user_shipping_address_id'])
                                            : '';

            $data = [
                'cart' => [
                    'cartBaseAmount' => $cartArr['cartBaseAmount'],
                    'cartDiscountAmount' => $cartArr['cartDiscountAmount'],
                    'cartGstAmount' => $cartArr['cartGstAmount'],
                    'cartSubTotal' => $cartArr['cartSubTotal'],
                    'cartShippingTotal' => $cartArr['cartShippingTotal'],
                    'cartTotal' => $cartArr['cartTotal'],
                    'delivery_notes' => $cartArr['delivery_notes'],
                ],
                'user_shipping_addresses' => ApiUserShippingAddressResource::collection($this->apiUserShippingAddressRepository->index()),
                'selected_user_shipping_address' => ($cartArr['user_shipping_address_id'] && $selectedShippingAddress)
                                                    ? new ApiUserShippingAddressResource($selectedShippingAddress)
                                                    : '',
            ];

            return (new ApiResponserService)->successResponse($data);
        }

        return (new ApiResponserService)->errorResponse();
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
        // 7. Generate invoice

        // $result = (new InvoiceService)->generateInvoicePdf($orderId);

        // return view('pdf.invoice.invoice-layout', $result);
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
    public function destroy(string $id)
    {
        //
    }

    public function testViewInvoice()
    {
        $result = (new InvoiceService)->generateInvoicePdf(1);

        return view('pdf.invoice.invoice-main', $result);
    }
}
