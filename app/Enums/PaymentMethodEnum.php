<?php
declare(strict_types=1);

namespace App\Enums;

enum PaymentMethodEnum: string
{
    case PaymentMethod1 = 'payment1';
    case PaymentMethod2 = 'payment2'; // Paypal
    case PaymentMethod3 = 'payment3'; // Offline / QR Code
}
