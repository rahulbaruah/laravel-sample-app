<?php
declare(strict_types=1);

namespace App\Http\Resources\ProductCategory;

use App\Enums\CategoryImageTypeEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductCategoryResource extends JsonResource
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
            'name' => $this->name,
            // 'path' => $this->path ?? null,
            'description' => $this->description ?? null,
            'parent_id' => $this->parent_id ?? null,
            'google_product_category_id' => $this->google_product_category_id ?? null,
            'google_product_category_text' => $this->google_product_category_text ?? null,
            'google_category' => $this->google_category ?? null,
            'google_feeds_available' => $this->google_feeds_available ?? null,
            'homepage_automation_flag' => $this->homepage_automation_flag ?? null,
            'is_active' => $this->is_active ?? null,
            'images' => [
                'main' => new ProductCategoryImageResource($this->getImage(CategoryImageTypeEnum::Main)),
                'banner' => new ProductCategoryImageResource($this->getImage(CategoryImageTypeEnum::Banner)),
                'menu' => new ProductCategoryImageResource($this->getImage(CategoryImageTypeEnum::Menu)),
            ],
            'tag_names' => $this->getTagNames(),
        ];
    }
}
