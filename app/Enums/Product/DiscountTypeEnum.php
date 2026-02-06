<?php
declare(strict_types=1);

namespace App\Enums\Product;

enum DiscountTypeEnum: string
{
    case NONE = 'none';
    case FLAT_DISCOUNT = 'flat_discount';
    case PERCENTAGE_DISCOUNT = 'percentage_discount';
}
