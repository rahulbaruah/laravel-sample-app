<?php

declare(strict_types=1);

namespace App\Services\ProductCategory;

use App\Actions\MediaUploadAction;
use App\Actions\ProductCategory\ProductCategoryMediaDeleteAction;
use App\Contracts\ProductCategory\ProductCategoryImageUploadRepositoryInterface;
use App\Exceptions\CustomException;
use Exception;

class ProductCategoryMediaUploadService
{
    public function __construct(
        public string $image,
        public string $screenSize,
        public array $validatedRequest,
        public int $productCategoryId, // productCategoryId
        public ?int $imgWidth, // Resize width
    ) {
    }

    public function mediaUploadProcess()
    {
        if (! $this->image) {
            throw new CustomException('Image is required.');
        }

        $type = $this->validatedRequest['type']; // main, banner, menu

        // 1. Convert Image & Upload to Storage
        $uploadResult = (new MediaUploadAction('public/product_categories'))->execute(
            $this->image,
            $type,
            $this->productCategoryId,
            $this->screenSize,
            $this->imgWidth
        );

        $productCategoryImageUploadRepository = app(ProductCategoryImageUploadRepositoryInterface::class);

        // 2. Remove previous image from storage
        (new ProductCategoryMediaDeleteAction(
            $this->productCategoryId,
            $type,
            $this->screenSize,
            $productCategoryImageUploadRepository
        ))->execute();

        // 3. Add/Update to Database
        try {
            $productCategoryMedia = $productCategoryImageUploadRepository
                ->updateOrCreate(
                    $this->validatedRequest,
                    $uploadResult,
                    $this->productCategoryId
                );
        } catch (Exception $e) {
            return new CustomException($e->getMessage());
        }

        return $productCategoryMedia;
    }
}
