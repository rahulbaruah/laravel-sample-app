<?php

declare(strict_types=1);

namespace App\Services\Product;

use App\Actions\Product\ProductMediaDeleteAction;
use App\Actions\VideoUploadAction;
use App\Contracts\Product\ProductMediaInterface;
use App\Enums\Product\MediaTypeEnum;
use App\Enums\ScreenSizeEnum;
use App\Exceptions\CustomException;
use Exception;
use InvalidArgumentException;

/**
 * Class ProductVideoUploadService
 *
 * Service to handle product video upload and processing:
 * 1. Preprocess & upload video to storage
 * 2. Remove previous video from storage (if any)
 * 3. Add/Update video details in database
 */
class ProductVideoUploadService
{
    public function __construct(
        public string $video,
        public string $screenSize,
        public array $validatedRequest,
        public ?int $mediaId, // Media Id
        // public ?int $resizeVideoWidth, // Resize width
    ) {
    }

    public function mediaUploadProcess()
    {
        if (! $this->video) {
            throw new InvalidArgumentException('Video is required.');
        }

        if ($this->screenSize !== ScreenSizeEnum::Xl->value) {
            throw new InvalidArgumentException('Video processing only available for Screen size xl.');
        }

        // $type = $this->validatedRequest['type'];
        $type = MediaTypeEnum::VIDEO->value;
        $productId = $this->validatedRequest['product_id'];

        $productMediaRepository = app(ProductMediaInterface::class);

        // 1. Preprocess (if required) & Upload to Storage
        $uploadResult = (new VideoUploadAction(
            'public/products',
            $this->video
        ))->execute(
            $type,
            $productId,
            $this->screenSize
        );

        // 2. Remove previous video from storage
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

        return [
            'productMedia' => $productMedia,
            'uploadResult' => $uploadResult,
        ];
    }
}
