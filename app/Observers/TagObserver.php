<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Tag;
use App\Traits\AddSlug;

class TagObserver
{
    use AddSlug;

    public function creating(Tag $tag)
    {
        $tag->slug = $this->createSlug(cleanStr($tag->name), Tag::class);
    }

    public function updating(Tag $tag)
    {
        $tag->slug = $this->updateSlug(cleanStr($tag->name), $tag->id, Tag::class);
    }
}
