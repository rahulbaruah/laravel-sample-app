<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Repositories\Product\ProductB2bPriceRepository;
use App\Services\ApiResponserService;
use Illuminate\Http\Request;

class AdminDeleteAllProductB2cPriceController extends Controller
{
    public function __construct(private ProductB2bPriceRepository $productB2bPriceRepository) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $productId)
    {
        $this->productB2bPriceRepository->deleteAll($productId);

        return (new ApiResponserService)->successResponse(message: __('Deleted successfully.'));
    }
}
