<?php

declare(strict_types=1);

namespace App\Repositories\ApiRepositories\ProductCategory;

use App\Models\ProductCategory\ProductCategory;

class ApiProductCategoryRepository
{
    const PER_PAGE = 10;

    const AUTOCOMPLETE_PER_PAGE = 7;

    private $model;

    public function __construct(ProductCategory $model)
    {
        $this->model = $model;
    }

    public function getAllProductCategories()
    {
        // TODO - Order by popularity or position
        return $this->model::query()
            ->select('id', 'name', 'slug', 'description', 'parent_id', 'google_product_category_text')
            // ->whereNull('parent_id')
            ->active()
            ->orderby('name', 'asc')
            ->paginate(perPage: self::PER_PAGE, page: (int) request('page'));
    }

    public function getAllChildProductCategories(string $id)
    {
        // TODO - Order by popularity or position
        return $this->model::query()
            ->select('id', 'name', 'slug', 'description', 'parent_id')
            ->where('parent_id', $id)
            ->active()
            ->orderby('name', 'asc')
            ->paginate(perPage: self::PER_PAGE, page: (int) request('page'));
    }

    public function show(int $id)
    {
        // TODO - Order by popularity or position
        return $this->model::query()
                // ->where('slug', 'LIKE', $slug)
            ->whereId($id)
            ->select('id', 'name', 'slug', 'description', 'parent_id')
            ->active()
            ->first();
    }

    /* public function getCategoryProducts(string $slug)
    {
        $category = $this->show($slug);

        if (! $category) {
            return null;
        }

        return $category->products;
    } */

    public function autocomplete(string $searchStr)
    {
        return $this->model::search($searchStr)
            ->take(self::AUTOCOMPLETE_PER_PAGE)
            ->get();
    }
}
