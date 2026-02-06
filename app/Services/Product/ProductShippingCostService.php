<?php

declare(strict_types=1);

namespace App\Services\Product;

use App\Models\Product\Product;

class ProductShippingCostService
{
    public function calcShippingAmount(Product $product)
    {
        $shippingCost = $this->getShippingCost($product);

        if ($shippingCost) {
            $gstAmount = calculateReverseGstAmount($shippingCost, (float) $product->tax_percent);
            $baseAmount = $shippingCost - $gstAmount;
        } else {
            $gstAmount = 0;
            $baseAmount = 0;
        }

        return [
            'shipping_amount' => $shippingCost,
            'shipping_base_amount' => $baseAmount,
            'shipping_gst_amount' => $gstAmount,
        ];
    }

    private function getShippingCost(Product $product): float
    {
        $productShippingCost = $product->productShippingCost;

        if (! $productShippingCost) {
            return 0;
        }

        if ($productShippingCost->shipping_cost_type === 'flat') {
            return (float) $productShippingCost->flat_shipping_cost_national;
        }

        return (float) $productShippingCost->shipping_rate_national;
    }
}
