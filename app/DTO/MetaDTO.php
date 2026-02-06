<?php

declare(strict_types=1);

namespace App\DTO;

class MetaDTO
{
    public readonly string $title;

    public readonly string $description;

    public readonly string $keywords;

    public readonly ?string $image;

    public function __construct(array $data)
    {
        $this->title = $data['title'];
        $this->description = $data['description'];
        $this->keywords = $data['keywords'];
        $this->image = $data['image'] ?? '';
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'keywords' => $this->keywords,
            'image' => $this->image,
        ];
    }
}
