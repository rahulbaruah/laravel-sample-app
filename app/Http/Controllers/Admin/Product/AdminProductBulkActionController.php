<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\DTO\Product\ProductBulkActionDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductBulkActionRequest;
use App\Repositories\Product\ProductBulkActionRepository;
use App\Services\ApiResponserService;

class AdminProductBulkActionController extends Controller
{
    public function __construct(private ProductBulkActionRepository $productBulkActionRepository) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(ProductBulkActionRequest $request)
    {
        $validatedRequest = new ProductBulkActionDTO($request->validated());

        $this->productBulkActionRepository->bulkUpdate($validatedRequest);

        // if($validatedRequest['action'] === BulkActionTypeEnum::Deactivate->value) {
        //     $this->productBulkActionRepository->deactivate($validatedRequest['product_ids']);
        //     return (new ApiResponserService)->successResponse(message: __('Products deactivated successfully.'));
        // }
        // elseif($validatedRequest['action'] === BulkActionTypeEnum::Activate->value) {
        //     $this->productBulkActionRepository->activate($validatedRequest['product_ids']);
        //     return (new ApiResponserService)->successResponse(message: __('Products activated successfully.'));
        // }

        // return (new ApiResponserService)->errorResponse(
        //     message: __('Invalid action provided.'),
        //     code: 400
        // );

        return (new ApiResponserService)->successResponse(message: __('Products bulk action processed successfully.'));
    }
}
