<?php

declare(strict_types=1);

namespace App\Search\ContactUs\Filters;

use Illuminate\Database\Eloquent\Builder;

class Attachments
{
    /**
     * Apply a given search value to the builder instance.
     *
     * @param  mixed  $value
     * @return Builder $builder
     */
    public static function apply(Builder $builder, $value)
    {
        if ($value === null || trim($value) === '') {
            return $builder;
        }

        return $builder->whereNotNull('attachments');
    }
}
