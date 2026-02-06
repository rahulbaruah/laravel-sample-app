<?php

declare(strict_types=1);

namespace App\Repositories\ProductCategory;

use App\Contracts\ProductCategory\ProductCategoryImageUploadRepositoryInterface;
use App\Models\ProductCategory\ProductCategoryImage;

class ProductCategoryImageUploadRepository implements ProductCategoryImageUploadRepositoryInterface
{
    private $model;

    public function __construct(ProductCategoryImage $model)
    {
        $this->model = $model;
    }

    public function getMediaByTypeAndScreenSize(
        int $productCategoryId,
        string $type,
        string $screenSize
    ): ?ProductCategoryImage {
        $media = $this->model::where('product_category_id', $productCategoryId)
            ->where('type', 'LIKE', $type)
            ->where('screen_size', 'LIKE', $screenSize)
            ->first();

        return $media;
    }

    public function updateOrCreate(
        array $validatedRequest,
        array $uploadResult,
        int $productCategoryId
    ): ProductCategoryImage {
        $type = $validatedRequest['type'];
        $alt = $validatedRequest['alt'];

        $destinationPath = $uploadResult['path'];
        $screenSize = $uploadResult['screenSize'];
        $width = $uploadResult['width'];
        $height = $uploadResult['height'];
        $mimeType = $uploadResult['mimeType'];

        return $this->model::updateOrCreate(
            [
                'product_category_id' => $productCategoryId,
                'screen_size' => $screenSize,
                'type' => $type,
            ],
            [
                'filename' => pathinfo($destinationPath, PATHINFO_FILENAME),
                'path' => $destinationPath,
                'alt' => $alt,
                'width' => $width,
                'height' => $height,
                'mime_type' => $mimeType,
            ]
        );
    }

    public function updateMediaAlt(
        array $validatedRequest,
        int $productCategoryId
    ): ProductCategoryImage {
        $alt = $validatedRequest['alt'];
        $type = $validatedRequest['type'];

        $this->model::where('product_category_id', $productCategoryId)
            ->where('type', 'LIKE', $type)
            ->update(
                [
                    'alt' => $alt,
                ]
            );

        return $this->model::where('product_category_id', $productCategoryId)
            ->where('type', 'LIKE', $type)
            ->first();
    }
}
