<?php

declare(strict_types=1);

namespace App\Search\Product\Filters;

use Illuminate\Database\Eloquent\Builder;

class Category
{
    /**
     * Apply a given search value to the builder instance.
     *
     * @param  mixed  $value
     * @return Builder $builder
     */
    public static function apply(Builder $builder, $value)
    {
        return $builder->whereHas('productCategories', function ($query) use ($value) {
            $query->where('name', 'Like', '%'.$value.'%');
        });
    }
}
