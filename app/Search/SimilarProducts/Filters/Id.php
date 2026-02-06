<?php
declare(strict_types=1);

namespace App\Search\SimilarProducts\Filters;

use Illuminate\Database\Eloquent\Builder;

class Id
{
    public static function apply(Builder $builder, $value)
    {
        return $builder->where('product_id', $value);
    }
}
