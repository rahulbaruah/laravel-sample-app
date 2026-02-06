<?php

declare(strict_types=1);

namespace App\Repositories\ApiRepositories;

use App\Enums\FeaturedListPageTypeEnum;
use App\Models\FeaturedList;
use Illuminate\Database\Eloquent\Collection;

class ApiFeaturedListRepository
{
    private $model;

    public function __construct(FeaturedList $model)
    {
        $this->model = $model;
    }

    public function view(int $id)
    {
        return $this->model::query()
            ->select('id', 'title', 'product_ids', 'view_more_link')
            ->whereId($id)
                // ->active()
            ->first();
    }

    public function get_home_featured_lists(int $offset = 0, int $limit = 10): Collection
    {
        return $this->model::query()
            ->select('id', 'title', 'product_ids', 'view_more_link')
            ->where('page_type', FeaturedListPageTypeEnum::HomePage->value)
            ->offset($offset)
            ->limit($limit)
            ->active()
            ->get();
    }

    public function get_home_featured_list_ids(int $offset = 0, int $limit = 10): array
    {
        return $this->get_home_featured_lists($offset, $limit)
            ->pluck('id')
            ->toArray();
    }
}
