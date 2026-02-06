<?php

declare(strict_types=1);

namespace App\Search\ProductCategory\Filters;

use Illuminate\Database\Eloquent\Builder;

class CategoryTree
{
    /**
     * Apply a given search value to the builder instance.
     *
     * @param  mixed  $value
     * @return Builder $builder
     */
    public static function apply(Builder $builder, $value)
    {
        return $builder->where('google_product_category_text', 'LIKE', '%'.$value.'%');
    }
}
