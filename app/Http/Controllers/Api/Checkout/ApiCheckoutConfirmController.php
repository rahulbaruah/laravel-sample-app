<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Checkout;

use App\Contracts\PaymentGateway\PaymentGatewayInterface;
use App\Enums\PaymentMethodEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Checkout\CheckoutConfirmRequest;
use App\Services\ApiResponserService;
use App\Services\Checkout\CheckoutService;
use Illuminate\Support\Facades\Auth;

class ApiCheckoutConfirmController extends Controller
{
    public function __construct(
        protected PaymentGatewayInterface $paymentGatewayService,
        protected CheckoutService $checkoutService,
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(CheckoutConfirmRequest $request)
    {
        $validated = $request->validated();

        $validated['ip_address'] = getIpAddress();

        $userId = Auth::user()->id;
        $metaData = json_encode($validated);

        if (PaymentMethodEnum::from($validated['payment_method']) === PaymentMethodEnum::PaymentMethod1) {
            $checkoutData = $this->checkoutService->pushCartToOrders($userId, $metaData);

            $payment_url = $this->paymentGatewayService
                ->generatePaymentGatewayUrl(
                    $userId,
                    $checkoutData,
                    $metaData,
                );

            $data = [
                'payment_url' => $payment_url,
            ];

            return (new ApiResponserService)->successResponse($data);
        }
    }
}
