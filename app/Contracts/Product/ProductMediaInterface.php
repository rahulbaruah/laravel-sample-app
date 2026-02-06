<?php

declare(strict_types=1);

namespace App\Contracts\Product;

use App\Models\Product\ProductMedia;

interface ProductMediaInterface
{
    public function findByAlt(string $alt): ProductMedia;

    public function findByScreenSizeAndFilename(int $productId, string $screenSize, string $prevFilename): ?ProductMedia;

    // public function getActualMediaId(int $productId, string $type, string $screenSize, string $prevFilename): int | null;

    /**
     * Groups product media by their 'filename' (key) attribute for the given media ID.
     *
     * @param  int  $mediaId  The ID of the media to group.
     * @return \Illuminate\Database\Eloquent\Collection<\App\Models\Product\ProductMedia>
     */
    public function getAllMedia(int $mediaId);

    public function find(int $mediaId): ProductMedia;

    public function view(int $productId);

    public function updateOrCreate(
        array $validatedRequest,
        array $uploadResult,
        ?int $mediaId = null
    ): ProductMedia;

    public function updateVideoPoster(
        array $validatedRequest,
        array $uploadResult,
        int $mediaId
    ): ProductMedia;

    public function updateMediaAlt(
        array $validatedRequest,
        int $mediaId
    ): ProductMedia;

    public function destroy(int $mediaId): bool;
}
