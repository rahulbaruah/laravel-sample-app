<?php
declare(strict_types=1);

namespace App\Http\Resources\ProductCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductCategoryImageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_category_id' => $this->product_category_id,
            'screen_size' => $this->screen_size, // @return ScreenSizeEnum
            'type' => $this->type, // @return CategoryImageTypeEnum
            'path' => $this->path,
            'alt' => $this->alt,
            'width' => $this->width,
            'height' => $this->height,
            'mime_type' => $this->mime_type,
        ];
    }
}
