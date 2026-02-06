<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\Contracts\Product\ProductMediaInterface;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Services\ApiResponserService;
use Illuminate\Support\Facades\Log;

class ProductVideoDeleteController extends Controller
{
    public function __construct(
        private ProductMediaInterface $productMediaRepository
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $mediaId)
    {
        $allMedia = $this->productMediaRepository->getAllMedia($mediaId);

        foreach ($allMedia as $singleMedia) {
            try {
                dispatch(new \App\Jobs\Product\ProductMediaDeleteJob(
                    removeDomainFromUrl($singleMedia->path),
                    $singleMedia->video_poster ? removeDomainFromUrl($singleMedia->video_poster) : ''
                ));
            } catch (CustomException $e) {
                Log::error($e->getMessage());
            }
        }

        if ($this->productMediaRepository->destroy($mediaId)) {
            return (new ApiResponserService)->successResponse(message: __('Product media deleted successfully.'));
        }

        return (new ApiResponserService)->errorResponse(message: __('Product media cannot be deleted.'));
    }
}
