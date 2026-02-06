<?php

declare(strict_types=1);

namespace App\Contracts\Tag;

interface TagRepositoryInterface
{
    public function getTagNames(array $tagNames): array;
}
