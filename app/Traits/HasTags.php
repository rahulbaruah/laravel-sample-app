<?php

declare(strict_types=1);

namespace App\Traits;

use App\Contracts\Tag\TagRepositoryInterface;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasTags
{
    public function syncTags(array $tagNames): static
    {
        $tagIds = self::findOrCreate($tagNames);

        $this->tags()->sync($tagIds);

        return $this;
    }

    public static function findOrCreate(array $tagNames): array
    {
        return app(TagRepositoryInterface::class)->getTagNames($tagNames);
    }

    /**
     * Get all of the tags for the model.
     */
    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function getTagNames(): array
    {
        return $this->tags->pluck('name')->toArray();
    }
}
