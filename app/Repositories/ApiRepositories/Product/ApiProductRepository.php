<?php

declare(strict_types=1);

namespace App\Repositories\ApiRepositories\Product;

use App\Models\Product\Product;
use App\Search\SearchFilterClass;

class ApiProductRepository
{
    const PER_PAGE = 10;

    const AUTOCOMPLETE_PER_PAGE = 7;

    private $model;

    public function __construct(Product $model)
    {
        $this->model = $model;
    }

    public function viewByCategory(int $categoryId)
    {
        $query = $this->model::query()
            ->whereHas('productCategories', function ($query) use ($categoryId) {
                $query->where('product_category_id', $categoryId);
            })
            ->select('id', 'product_name', 'slug', 'details', 'is_active')
            ->with(
                'productMedia',
                'productB2bPrice',
                'productB2cOffer',
                'activeProductMedia',
                'activeProductB2cOffer'
            )
            ->active();

        return SearchFilterClass::apply('Product', $query, self::PER_PAGE);
    }

    public function view(int $id)
    {
        return $this->model::query()
            ->select('id', 'product_name', 'slug', 'details', 'is_b2c_available', 'is_b2b_available')
                // ->where('slug', 'LIKE', $slug)
            ->whereId($id)
            ->active()
            ->with([
                'productStock',
                'productB2bPrice',
            ])
            ->first();
    }

    public function search(string $searchStr)
    {
        // https://laracasts.com/discuss/channels/laravel/laravel-scout-eager-loading-relationships
        // Product::search($query)->query(function (Builder $builder) {
        //     $builder->with(['category', 'brand']);
        // })->simplePaginate()

        return $this->model::search($searchStr)
                // ->with(
                //     'productMedia',
                //     'productB2bPrice',
                //     'productB2cOffer',
                //     'activeProductMedia',
                //     'activeProductB2cOffer'
                // )
            ->paginate(perPage: self::PER_PAGE, page: (int) request('page'));
    }

    public function autocomplete(string $searchStr)
    {
        return $this->model::search($searchStr)
            ->query(function ($builder) {
                $builder->with('activeProductMedia');
            })
            ->take(self::AUTOCOMPLETE_PER_PAGE)
            ->get();
    }

    public function viewByProductIds(mixed $productIds)
    {
        return $this->model::query()
            ->select('id', 'product_name', 'slug', 'details', 'is_active')
            ->whereIn('id', (array) $productIds)
            ->with(
                'productMedia',
                'productB2bPrice',
                'productB2cOffer',
                'activeProductMedia',
                'activeProductB2cOffer'
            )
            ->active()
            ->get();
    }
}
