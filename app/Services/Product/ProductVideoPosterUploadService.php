<?php

declare(strict_types=1);

namespace App\Services\Product;

use App\Actions\Product\ProductMediaDeleteAction;
use App\Actions\VideoPosterUploadAction;
use App\Contracts\Product\ProductMediaInterface;
use App\Enums\Product\MediaTypeEnum;
use App\Exceptions\CustomException;
use Exception;

/**
 * Class ProductVideoPosterUploadService
 *
 * Service to handle product video poster upload and processing:
 * 1. Preprocess & upload video poster to storage
 * 2. Remove previous video poster from storage (if any)
 * 3. Add/Update video poster details in database
 */
class ProductVideoPosterUploadService
{
    public function __construct(
        public string $videoPoster,
        public string $screenSize,
        public array $validatedRequest,
        public int $mediaId,
        public ?int $resizeImgWidth, // Resize width
    ) {
    }

    public function mediaUploadProcess()
    {
        if (! $this->videoPoster) {
            throw new CustomException('Video Poster is required.');
        }

        $type = MediaTypeEnum::VIDEO->value;
        $productId = $this->validatedRequest['product_id'];

        $productMediaRepository = app(ProductMediaInterface::class);

        // 1. Preprocess (if required) & Upload to Storage
        $uploadResult = (new VideoPosterUploadAction('public/products'))->execute(
            $this->videoPoster,
            $type,
            $productId,
            $this->screenSize,
            $this->resizeImgWidth
        );

        // 2. Remove previous image from storage
        if ($uploadResult && $this->mediaId) {
            $prevVideoPosterMedia = $productMediaRepository->find($this->mediaId);
            if ($prevVideoPosterMedia->video_poster) {
                (new ProductMediaDeleteAction)->execute(removeDomainFromUrl($prevVideoPosterMedia->video_poster));
            }
        }

        // 2. Add/Update to Database
        try {
            if ($uploadResult) {
                $productMedia = $productMediaRepository
                    ->updateVideoPoster(
                        $this->validatedRequest,
                        $uploadResult,
                        $this->mediaId
                    );
            }
        } catch (Exception $e) {
            return new CustomException($e->getMessage());
        }

        return $productMedia ?? null;
    }
}
