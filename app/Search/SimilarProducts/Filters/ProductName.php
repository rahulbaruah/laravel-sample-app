<?php
declare(strict_types=1);

namespace App\Search\SimilarProducts\Filters;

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
        return $builder->whereHas('product', function (Builder $query) use ($value) {
            $query->where('product_name', 'LIKE', '%'.$value.'%');
        });
    }
}
