<?php
declare(strict_types=1);

namespace App\Enums\Product;

enum ShippingCostTypeEnum: string
{
    case FLAT = 'flat';
    case CALCULATED = 'calculated';
}
