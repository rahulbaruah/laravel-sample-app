<?php

declare(strict_types=1);

namespace App\Repositories\Tag;

use App\Contracts\Tag\TagRepositoryInterface;
use App\Models\Tag;

class TagRepository implements TagRepositoryInterface
{
    private $model;

    public function __construct(Tag $model)
    {
        $this->model = $model;
    }

    public function getTagNames(array $tagNames): array
    {
        $tagIds = [];
        foreach ($tagNames as $tagName) {
            $tag = $this->model::firstOrCreate([
                'name' => $tagName,
            ]);
            $tagIds[] = $tag->id;
        }

        return $tagIds;
    }
}
