<?php

declare(strict_types=1);

namespace App\Repositories\ApiRepositories\Product;

use App\Models\Product\ProductB2bPrice;

class ApiProductB2bPriceRepository
{
    private $model;

    public function __construct(ProductB2bPrice $model)
    {
        $this->model = $model;
    }

    public function view(int $productId)
    {
        return $this->model::query()
            ->where('product_id', $productId)
            ->select('id', 'product_id', 'min_qty_text', 'max_qty_text', 'bulk_rate_text', 'unit')
            ->get();
    }
}
