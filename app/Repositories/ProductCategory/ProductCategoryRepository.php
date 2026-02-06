<?php

declare(strict_types=1);

namespace App\Repositories\ProductCategory;

use App\Contracts\ProductCategory\ProductCategoryRepositoryInterface;
use App\DTO\ProductCategoryDTO;
use App\Models\ProductCategory\ProductCategory;
use App\Models\Tag;
use App\Search\SearchFilterClass;

class ProductCategoryRepository implements ProductCategoryRepositoryInterface
{
    const PER_PAGE = 10;

    private $model;

    public function __construct(ProductCategory $model)
    {
        $this->model = $model;
    }

    public function getAllProductCategories()
    {
        return $this->model::query()
            ->select('id', 'name', 'parent_id')
            ->with('images', 'tags')
            ->orderby('name', 'asc')
            ->get();
    }

    public function getExceptProductCategories(int $id)
    {
        return $this->model::query()
            ->with('parent', 'images', 'tags')
            ->where('id', '<>', $id)
            ->select('id', 'name', 'parent_id')
            ->orderby('name', 'asc')
            ->get();
    }

    public function getAllTags()
    {
        return Tag::query()
            ->orderby('name', 'asc')
            ->pluck('name')
            ->toArray();
    }

    public function index()
    {
        $query = $this->model::query()
            ->with('parent', 'images', 'tags')
            ->select('id', 'name', 'google_product_category_text', 'slug', 'parent_id', 'is_active')
            ->orderBy('is_active', 'desc')
            ->orderBy('name', 'asc');

        return SearchFilterClass::apply('ProductCategory', $query, self::PER_PAGE);
    }

    public function store($productCategoryDto)
    {
        if ($productCategoryDto instanceof ProductCategoryDTO) {
            $productCategory = $this->model::create($productCategoryDto->toArray());

            $productCategory->syncTags($productCategoryDto->getTags());

            return $productCategory;
        }
    }

    // Used in `ProductCategorySeedingJob` to avoid search syncing overhead
    public function storeWithoutSearchSync($productCategoryDto)
    {
        if ($productCategoryDto instanceof ProductCategoryDTO) {
            $this->model::withoutSyncingToSearch(function () use ($productCategoryDto) {
                $productCategory = $this->model::create($productCategoryDto->toArray());

                $productCategory->syncTags($productCategoryDto->getTags());

                return $productCategory;
            });
        }
    }

    public function view(int $id)
    {
        return $this->model::findOrFail($id);
    }

    public function update($productCategoryDto, int $id)
    {
        if ($productCategoryDto instanceof ProductCategoryDTO) {
            $productCategory = $this->model::findOrFail($id);
            $productCategory->update($productCategoryDto->toArray());

            $productCategory->syncTags($productCategoryDto->getTags());
        }
    }

    public function destroy(int $id): bool
    {
        if ($id) {
            $this->model::whereId($id)->first()?->delete();

            return true;
        }

        return false;
    }

    public function existsByName(string $cat)
    {
        return $this->model::where('name', 'LIKE', $cat)->exists();
    }

    public function findByName(string $cat)
    {
        return $this->model::where('name', 'LIKE', $cat)->first();
    }
}
