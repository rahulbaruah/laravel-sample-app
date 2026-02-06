<?php

declare(strict_types=1);

namespace App\Search\ContactUs\Filters;

use Illuminate\Database\Eloquent\Builder;

class Email
{
    /**
     * Apply a given search value to the builder instance.
     *
     * @param  mixed  $value
     * @return Builder $builder
     */
    public static function apply(Builder $builder, $value)
    {
        return $builder->where('email', 'LIKE', '%'.$value.'%');
    }
}
