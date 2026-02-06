<?php

declare(strict_types=1);

namespace App\Services\Product;

use App\Actions\MediaUploadAction;
use App\Actions\Product\ProductMediaDeleteAction;
use App\Contracts\Product\ProductMediaInterface;
use App\Enums\Product\MediaTypeEnum;
use App\Exceptions\CustomException;
use Exception;

/**
 * Class ProductMediaUploadService
 *
 * Service to handle product media upload and processing (Currently used for image upload only):
 * 1. Convert & upload media to storage
 * 2. Remove previous media from storage (if any)
 * 3. Add/Update media details in database
 */
class ProductMediaUploadService
{
    public function __construct(
        public string $image,
        public string $screenSize,
        public array $validatedRequest,
        public ?int $mediaId, // Media Id
        public ?int $resizeImgWidth, // Resize width
    ) {
    }

    public function mediaUploadProcess()
    {
        if (! $this->image) {
            throw new CustomException('Image is required.');
        }

        $type = MediaTypeEnum::IMAGE->value;
        $productId = $this->validatedRequest['product_id'];

        $productMediaRepository = app(ProductMediaInterface::class);

        // 1. Convert Image & Upload to Storage
        $uploadResult = (new MediaUploadAction('public/products'))->execute(
            $this->image,
            $type,
            $productId,
            $this->screenSize,
            $this->resizeImgWidth
        );
        // $uploadResult: ['path', 'screenSize', 'width', 'height', 'mimeType']

        // 2. Remove previous image from storage
        if ($this->mediaId) {
            $previousMedia = $productMediaRepository->find($this->mediaId);
            if ($previousMedia->path) {
                (new ProductMediaDeleteAction)->execute(removeDomainFromUrl($previousMedia->path));
            }
        }

        // 3. Add/Update to Database
        try {
            $productMedia = $productMediaRepository
                    ->updateOrCreate(
                        $this->validatedRequest,
                        $uploadResult,
                        $this->mediaId
                    );
        } catch (Exception $e) {
            return new CustomException($e->getMessage());
        }

        return $productMedia;
    }
}
