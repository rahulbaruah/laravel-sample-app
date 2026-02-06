<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Support\Str;

trait AddSlug
{
    public function createSlug(string $slugString, $model, ?string $colName = 'name'): string
    {
        $slug = Str::slug($slugString);

        return $this->recursiveCreateSlug($model, $colName, $slugString, $slug);
    }

    public function recursiveCreateSlug($model, string $colName, string $slugString, string $slug)
    {
        if ($model::whereSlug($slug)->exists()) {
            $dbSlug = $model::where($colName, 'LIKE', $slugString)->latest('id')->first()?->slug;

            if (! $dbSlug) {
                $dbSlug = $model::where('slug', 'LIKE', $slug.'%')->latest('id')->first()?->slug;
            }

            if (is_numeric($dbSlug[-1])) {
                return preg_replace_callback('/(\d+)$/', function ($matches) {
                    $int = (int) $matches[1] + 1;

                    return (string) $int;
                }, $dbSlug);
            }

            $max = 1;
            $generatedSlug = "{$slug}-{$max}";

            return $this->recursiveCreateSlug($model, $colName, $slugString, $generatedSlug);
        }

        return $slug;
    }

    public function updateSlug(string $slugString, int $id, $model, string $colName = 'name'): string
    {
        $slug = Str::slug($slugString);

        return $this->recursiveUpdateSlug($model, $colName, $slugString, $slug, $id);
    }

    public function recursiveUpdateSlug($model, string $colName, string $slugString, string $slug, int $id)
    {
        if ($model::where('id', '<>', $id)->whereSlug($slug)->exists()) {
            $dbSlug = $model::where($colName, 'LIKE', $slugString)->latest('id')->first()?->slug;

            if (! $dbSlug) {
                $dbSlug = $model::where('id', '<>', $id)
                    ->where('slug', 'LIKE', $slug.'%')
                    ->latest('id')
                    ->first()?->slug;
            }

            $max = 1;
            if (is_numeric($dbSlug[-1])) {
                return preg_replace_callback('/(\d+)$/', function ($matches) {
                    $int = (int) $matches[1] + 1;

                    return (string) $int;
                }, $dbSlug);
            }

            $generatedSlug = "{$slug}-{$max}";

            return $this->recursiveUpdateSlug($model, $colName, $slugString, $generatedSlug, $id);
        }

        return $slug;
    }
}
