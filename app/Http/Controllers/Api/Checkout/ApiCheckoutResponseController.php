<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Checkout;

use App\Contracts\PaymentGateway\PaymentGatewayInterface;
use App\Enums\PaymentMethodEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Checkout\CheckoutResponseRequest;
use App\Services\ApiResponserService;

class ApiCheckoutResponseController extends Controller
{
    public function __construct(
        protected PaymentGatewayInterface $paymentGatewayService
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(CheckoutResponseRequest $request)
    {
        $validated = $request->validated();

        if (
            (PaymentMethodEnum::from($validated['payment_method']) === PaymentMethodEnum::PaymentMethod1)
            && ($this->paymentGatewayService->processPaymentGatewayResponse($validated['encResp']) === 'success')
        ) {
            return (new ApiResponserService)->successResponse([
                'order_status' => 'success',
            ]);
        }

        return (new ApiResponserService)->errorResponse(data: ['order_status' => 'failed']);
    }
}
