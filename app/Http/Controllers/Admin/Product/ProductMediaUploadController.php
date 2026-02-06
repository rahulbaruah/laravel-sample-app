<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\Contracts\Product\ProductMediaInterface;
use App\DTO\Product\ProductMediaDTO;
use App\Enums\ScreenSizeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductMediaRequest;
use App\Http\Resources\MediaUploadResource;
use App\Services\Product\ProductMediaUploadService;
use Illuminate\Http\UploadedFile;
use function is_string;

class ProductMediaUploadController extends Controller
{
    const TEMP_FOLDER = 'tmp/images/products';

    public function __construct(
        private ProductMediaInterface $productMediaRepository
    ) {
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(ProductMediaRequest $request, ?int $mediaId = null)
    {
        $validatedRequest = (new ProductMediaDTO($request->validated()))->toArray();

        // No image only update the Alt field
        if (! (array_key_exists('image', $validatedRequest) && $validatedRequest['image'] !== null)) {
            $productMedia = $this->productMediaRepository
                ->updateMediaAlt(
                    $validatedRequest,
                    $mediaId
                );

            return new MediaUploadResource($productMedia);
        }

        $screenSizes = config('settings.screenSizes_1');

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

        $productMedia = $mediaId ? $this->productMediaRepository->find($mediaId) : null;
        $prevFilename = $productMedia->filename ?? '';

        // For Async witl filler
        // $initMediaId = $mediaId;
        // $fillerProductMedia = null;

        foreach ($screenSizes as $screenSize => $imgWidth) {
            // Get correct mediaId for other screen sizes
            if ($mediaId) {
                $existingMedia = $this->productMediaRepository->findByScreenSizeAndFilename(
                    $validatedRequest['product_id'],
                    $screenSize,
                    $prevFilename
                );
                $mediaId = $existingMedia->id ?? $mediaId;
            }

            if ($screenSize === ScreenSizeEnum::Xxl->value) {
                $result = (new ProductMediaUploadService(
                    $imagePath,
                    $screenSize,
                    $validatedRequest,
                    $mediaId,
                    $imgWidth
                ))->mediaUploadProcess();

                $productMedia = $result;

            // For Async with filler
                /* if (! $mediaId) {
                    $tempUploadResult = [
                        'path' => '',
                        'screenSize' => $screenSize,
                        'width' => 0,
                        'height' => 0,
                        'mimeType' => '',
                    ];
                    $fillerProductMedia = $this->productMediaRepository->updateOrCreate(
                        $validatedRequest,
                        $tempUploadResult,
                    );

                    $productMedia = $fillerProductMedia;

                    $mediaId = $productMedia->id;
                }

                dispatch(new \App\Jobs\Product\ProductMediaProcessJob($imagePath, $screenSize, $validatedRequest, $mediaId, $imgWidth));

                $mediaId = $initMediaId; */
            } else {
                dispatch(new \App\Jobs\Product\ProductMediaProcessJob($imagePath, $screenSize, $validatedRequest, $mediaId, $imgWidth));
            }
        }

        if ($productMedia) {
            // xxl size media resource
            return new MediaUploadResource($productMedia);
        }
    }
}
