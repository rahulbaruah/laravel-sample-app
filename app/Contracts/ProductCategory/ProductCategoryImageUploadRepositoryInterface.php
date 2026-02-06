<?php

declare(strict_types=1);

namespace App\Contracts\ProductCategory;

use App\Models\ProductCategory\ProductCategoryImage;

interface ProductCategoryImageUploadRepositoryInterface
{
    public function getMediaByTypeAndScreenSize(
        int $productCategoryId,
        string $type,
        string $screenSize
    ): ?ProductCategoryImage;

    public function updateOrCreate(
        array $validatedRequest,
        array $uploadResult,
        int $productCategoryId
    ): ProductCategoryImage;

    public function updateMediaAlt(
        array $validatedRequest,
        int $productCategoryId
    ): ProductCategoryImage;
}
