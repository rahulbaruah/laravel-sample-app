<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\ProductCategory;

use App\Contracts\ProductCategory\ProductCategoryImageUploadRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductCategory\ProductCategoryImageUploadRequest;
use App\Http\Resources\MediaUploadResource;
use App\Services\ProductCategory\ProductCategoryMediaUploadService;
use Illuminate\Http\UploadedFile;

use function is_string;

class ProductCategoryImageUploadController extends Controller
{
    const TEMP_FOLDER = 'tmp/images/product_category';

    public function __construct(
        private ProductCategoryImageUploadRepositoryInterface $productCategoryImageUploadRepository
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(ProductCategoryImageUploadRequest $request, int $productCategoryId)
    {
        $validatedRequest = $request->validated();

        $productCategoryMedia = null;

        // No image only update the Alt field
        if (! (array_key_exists('image', $validatedRequest) && $validatedRequest['image'] !== null)) {
            $productCategoryMedia = $this->productCategoryImageUploadRepository
                ->updateMediaAlt(
                    $validatedRequest,
                    $productCategoryId
                );

            return new MediaUploadResource($productCategoryMedia);
        }

        $screenSizes = config('settings.screenSizes_prodcut_category');

        $image = $validatedRequest['image'];

        // Serialization of 'Illuminate\\Http\\UploadedFile' is not allowed
        unset($validatedRequest['image']);

        $imagePath = '';

        if ($image instanceof UploadedFile || (is_string($image) && is_uploaded_file($image))) {
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $imageNameWthOriginalExt = clean($originalName).'-'.uniqid().'.'.$image->extension();
            $image->move(storage_path(self::TEMP_FOLDER), $imageNameWthOriginalExt);
            $imagePath = storage_path(self::TEMP_FOLDER.'/'.$imageNameWthOriginalExt);
        }

        foreach ($screenSizes as $screenSize => $imgWidth) {
            if ($screenSize === 'xxl') {
                $result = (new ProductCategoryMediaUploadService(
                    $imagePath,
                    $screenSize,
                    $validatedRequest,
                    $productCategoryId,
                    $imgWidth,
                ))->mediaUploadProcess();

                $productCategoryMedia = $result;
            } else {
                dispatch(new \App\Jobs\ProductCategory\ProductCategoryMediaProcessJob($imagePath, $screenSize, $validatedRequest, $productCategoryId, $imgWidth));
            }
        }

        return new MediaUploadResource($productCategoryMedia);
    }
}
