<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Repositories\Product\ProductSpecificationRepository;
use App\Services\ApiResponserService;
use Illuminate\Http\Request;

class AdminDeleteAllProductSpecificationController extends Controller
{
    public function __construct(private ProductSpecificationRepository $productSpecificationRepository) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $productId)
    {
        $this->productSpecificationRepository->deleteAll($productId);

        return (new ApiResponserService)->successResponse(message: __('Deleted successfully.'));
    }
}
