<?php

declare(strict_types=1);

namespace App\Services\Product;

use App\Enums\Product\DiscountTypeEnum;

class ProductB2cPriceService
{
    public float $discountAmount;

    // public float $basePrice;

    public float $finalPrice;

    // public float $gstAmount;

    public function __construct(
        public float $price,
        public float $taxPercent,
        public ?array $discountArr = [],
    ) {
        $this->discountAmount = $this->calcDiscountAmount();

        $this->finalPrice = $this->calcFinalPrice();

        // $this->gstAmount = $this->calcGstAmount();

        // $this->basePrice = ($this->finalPrice - $this->gstAmount);
    }

    public function calcDiscountAmount(): float
    {
        if ($this->discountArr && $this->discountArr['is_active']) {
            $start = \Illuminate\Support\Facades\Date::parse($this->discountArr['offer_valid_from']);
            $end = \Illuminate\Support\Facades\Date::parse($this->discountArr['offer_valid_to']);
            $now = now();

            if (
                $now->between($start, $end)
                || $this->discountArr['has_no_expiry']
            ) {
                if ($this->discountArr['discount_type'] === DiscountTypeEnum::FLAT_DISCOUNT->value) {
                    return $this->discountArr['discount_flat'];
                } elseif ($this->discountArr['discount_type'] === DiscountTypeEnum::PERCENTAGE_DISCOUNT->value) {
                    return ($this->discountArr['discount_percent'] > 0)
                            ? round($this->price * ($this->discountArr['discount_percent'] / 100), 2)
                            : 0;
                }
            }
        }

        return 0;
    }

    /* public function calcGstAmount(): float
    {
        return calculateReverseGstAmount($this->finalPrice, $this->taxPercent);
    } */

    /* public function getBasePrice(): float
    {
        return $this->basePrice;
    } */

    public function calcFinalPrice(): float
    {
        return $this->price - $this->discountAmount;
    }
}
