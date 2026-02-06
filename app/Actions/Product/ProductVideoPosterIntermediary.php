<?php
declare(strict_types=1);

namespace App\Actions\Product;

use App\Contracts\Product\ProductMediaInterface;
use App\Enums\ScreenSizeEnum;
use App\Services\Product\ProductVideoPosterUploadService;
use InvalidArgumentException;

class ProductVideoPosterIntermediary
{
    public function __construct(
        private ProductMediaInterface $productMediaRepository,
        public array $validatedRequest,
        public string $videoPosterPath,
        public ?int $mediaId
    ) {
        //
    }

    public function execute()
    {
        $validatedRequest = $this->validatedRequest;
        $mediaId = $this->mediaId;
        $videoPosterPath = $this->videoPosterPath;

        if (! $videoPosterPath) {
            throw new InvalidArgumentException('Video poster is required.');
        }

        $screenSizes = config('settings.screenSizes_video');

        $productMediaXl = [];

        $prevFilenameForVideoPoster = $mediaId ? $this->productMediaRepository->find($mediaId)->filename : '';

        foreach ($screenSizes as $screenSize => $imgWidth) {
            // Get correct mediaId for other screen sizes
            if ($mediaId) {
                $existingMedia = $this->productMediaRepository->findByScreenSizeAndFilename(
                    $validatedRequest['product_id'],
                    $screenSize,
                    $prevFilenameForVideoPoster
                );
                if ($prevFilenameForVideoPoster) {
                    $mediaId = $existingMedia->id ?? null;
                } else {
                    $mediaId = $existingMedia->id ?? $mediaId;
                }
            }

            if ($screenSize === ScreenSizeEnum::Xl->value) {
                $result = (new ProductVideoPosterUploadService(
                    $videoPosterPath,
                    $screenSize,
                    $validatedRequest,
                    $mediaId,
                    $imgWidth
                ))->mediaUploadProcess();

                $productMediaXl = $result;
            } else {
                dispatch(new \App\Jobs\Product\ProductVideoPosterProcessJob($videoPosterPath, $screenSize, $validatedRequest, $mediaId, $imgWidth));
            }
        }

        return $productMediaXl;
    }
}
