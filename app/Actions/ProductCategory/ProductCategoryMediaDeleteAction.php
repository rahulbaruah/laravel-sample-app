<?php
declare(strict_types=1);

namespace App\Actions\ProductCategory;

use App\Contracts\ProductCategory\ProductCategoryImageUploadRepositoryInterface;
use App\Exceptions\CustomException;
use Exception;
use Illuminate\Support\Facades\Storage;

class ProductCategoryMediaDeleteAction
{
    public function __construct(
        public int $productCategoryId,
        public string $type,
        public string $screenSize,
        public ProductCategoryImageUploadRepositoryInterface $productCategoryImageUploadRepository
    ) {
    }

    public function execute(): void
    {
        $media = $this->productCategoryImageUploadRepository->getMediaByTypeAndScreenSize(
            $this->productCategoryId,
            $this->type,
            $this->screenSize
        );
        if (! $media) {
            return;
        }

        try {
            if ($media->path) {
                Storage::cloud()->delete(removeDomainFromUrl($media->path));
            }
        } catch (Exception $e) {
            throw new CustomException($e->getMessage());
        }
    }
}
