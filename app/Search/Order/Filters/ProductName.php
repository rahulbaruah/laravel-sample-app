<?php

declare(strict_types=1);

namespace App\Search\Order\Filters;

use Illuminate\Database\Eloquent\Builder;

class ProductName
{
    /**
     * Apply a given search value to the builder instance.
     *
     * @param  mixed  $value
     * @return Builder $builder
     */
    public static function apply(Builder $builder, $value)
    {
        return $builder->whereHas('product', function ($query) use ($value) {
            $query->where('product_name', 'LIKE', '%'.$value.'%');
        });
    }
}
