<?php
declare(strict_types=1);

namespace App\Jobs\Product;

use App\Actions\Product\ProductVideoPosterIntermediary;
use App\Contracts\Product\ProductMediaInterface;
use App\Enums\ScreenSizeEnum;
use App\Events\Product\ProductVideoProcessed;
use App\Exceptions\CustomException;
use App\Services\Product\ProductVideoUploadService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProductVideoUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private ProductMediaInterface $productMediaRepository,
        public array $validatedRequest,
        public string $videoPath,
        // public ?string $videoPosterPath,
        public ?int $mediaId
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $validatedRequest = $this->validatedRequest;
        $mediaId = $this->mediaId;
        $videoPath = $this->videoPath;

        $screenSizes = config('settings.screenSizes_video');

        // $productMedia = [];

        // Upload for 'full' screen size first to get mediaId

        $prevFilename = $mediaId ? $this->productMediaRepository->find($mediaId)->filename : '';

        if ($mediaId) {
            $existingMediaXl = $this->productMediaRepository->findByScreenSizeAndFilename(
                $validatedRequest['product_id'],
                ScreenSizeEnum::Xl->value,
                $prevFilename
            );
            $mediaId = $existingMediaXl->id ?? $mediaId;
        }

        $resultArr = (new ProductVideoUploadService(
            $videoPath,
            ScreenSizeEnum::Xl->value,
            $validatedRequest,
            $mediaId
        ))->mediaUploadProcess();

        $productMediaXl = $resultArr['productMedia'];
        $uploadResultXl = $resultArr['uploadResult'];

        $productMediaXlPath = removeDomainFromUrl($productMediaXl->path);

        // Create/Update the productMedia repository with 'full' screen size 'path'
        foreach ($screenSizes as $screenSize => $imgWidth) {
            // Get correct mediaId for other screen sizes

            if ($screenSize === ScreenSizeEnum::Xl->value) {
                continue;
            } else {
                if ($mediaId) {
                    $existingMedia = $this->productMediaRepository->findByScreenSizeAndFilename(
                        $validatedRequest['product_id'],
                        $screenSize,
                        $prevFilename
                    );
                    $mediaId = $existingMedia->id ?? $mediaId;
                }

                // Add/Update to Database
                try {
                    $uploadResult = [
                        'path' => $productMediaXlPath,
                        'screenSize' => $screenSize,
                        'width' => $productMediaXl->width,
                        'height' => $productMediaXl->height,
                        'mimeType' => $productMediaXl->mime_type,
                    ];

                    $this->productMediaRepository
                        ->updateOrCreate(
                            $validatedRequest,
                            $uploadResult,
                            $mediaId
                        );
                } catch (Exception $e) {
                    throw new CustomException($e->getMessage());
                }
            }
        }

        $productMediaXLWithPoster = (new ProductVideoPosterIntermediary(
            $this->productMediaRepository,
            $validatedRequest,
            $uploadResultXl['screenshotPath'],
            $productMediaXl->id
        ))->execute();

        // Broadcast event to subscribers
        ProductVideoProcessed::dispatch($productMediaXLWithPoster);
    }
}
