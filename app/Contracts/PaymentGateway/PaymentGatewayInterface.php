<?php
declare(strict_types=1);

namespace App\Contracts\PaymentGateway;

interface PaymentGatewayInterface
{
    public function preparePaymentGatewayParams(int $userId, array $checkoutData, string $metaData);

    public function generatePaymentGatewayUrl(int $userId, array $checkoutData, string $metaData): string;

    public function processPaymentGatewayResponse(string $encResp);
}
