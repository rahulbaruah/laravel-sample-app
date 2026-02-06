<?php

declare(strict_types=1);

namespace App\Http\Resources\ApiResources\ProductCategory;

use App\Enums\CategoryImageTypeEnum;
use App\Http\Resources\ProductCategory\ProductCategoryImageResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiProductCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $this->load('images');

        return [
            'id' => $this->id,
            'name' => $this->name,
            'path' => $this->path,
            'description' => $this->description,
            'parent_id' => $this->parent_id,
            'images' => [
                'main' => $this->imageGroup(CategoryImageTypeEnum::Main),
            ],
        ];
    }

    public function imageGroup(CategoryImageTypeEnum $type)
    {
        return $this->images
            ->where('type', $type)
            ->groupBy('screen_size')
            ->map(function ($item, $key) {
                return new ProductCategoryImageResource($item[0]);
            });
    }
}
