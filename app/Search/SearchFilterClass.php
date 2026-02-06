<?php

declare(strict_types=1);

namespace App\Search;

use Illuminate\Database\Eloquent\Builder;
use Str;

class SearchFilterClass
{
    public static function apply(string $namespace, Builder $queryBuilder, int $perPage = 10, bool $getAllFlag = false)
    {
        $query = self::applyDecoratorsFromRequest($namespace, $queryBuilder);

        return self::getResults($query, $perPage, $getAllFlag);
    }

    private static function applyDecoratorsFromRequest(string $namespace, Builder $query)
    {
        /* ---Check filters from URL Params--- */
        foreach (request()->all() as $filterName => $value) {
            $decorator = self::createFilterDecorator($namespace, $filterName);

            if ($value && self::isValidDecorator($decorator)) {
                $query = $decorator::apply($query, $value);
            }
        }

        return $query;
    }

    private static function createFilterDecorator(string $namespace, string $name)
    {
        return __NAMESPACE__.'\\'.$namespace.'\\Filters\\'.Str::studly($name);
    }

    private static function isValidDecorator(string $decorator)
    {
        return class_exists($decorator);
    }

    private static function getResults(Builder $query, int $perPage, bool $getAllFlag)
    {
        if ($getAllFlag) {
            return $query->get();
        }

        return $query->paginate(perPage: $perPage, page: (int) request('page'));
    }
}
