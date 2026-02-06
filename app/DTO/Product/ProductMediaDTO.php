<?php

declare(strict_types=1);

namespace App\DTO\Product;

use Illuminate\Http\UploadedFile;

class ProductMediaDTO
{
    public readonly ?int $id;

    public readonly int $product_id;

    public readonly ?UploadedFile $image;

    public readonly ?UploadedFile $video;

    public readonly ?string $alt;

    // public readonly ?string $screen_size;

    public readonly ?string $type;

    public readonly ?bool $is_primary;

    public readonly ?bool $is_active;

    // public readonly ?int $position;

    public readonly ?UploadedFile $video_poster;

    // public readonly ?int $video_poster_width;

    // public readonly ?int $video_poster_height;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->product_id = isset($data['product_id']) ? (int) $data['product_id'] : null;
        $this->image = $data['image'] ?? null;
        $this->video = $data['video'] ?? null;
        $this->alt = $data['alt'] ?? null;
        // $this->screen_size = $data['screen_size'] ?? null;
        $this->type = $data['type'] ?? null;
        $this->is_primary = isset($data['is_primary']) ? (bool) $data['is_primary'] : false;
        $this->is_active = isset($data['is_active']) ? (bool) $data['is_active'] : true;
        // $this->position = isset($data['position']) ? (int) $data['position'] : null;
        $this->video_poster = $data['video_poster'] ?? null;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'alt' => $this->alt,
            // 'screen_size' => $this->screen_size,
            'type' => $this->type,
            'is_primary' => $this->is_primary,
            'is_active' => $this->is_active,
            // 'position' => $this->position,
        ];

        if ($this->image) {
            $data['image'] = $this->image;
        }
        if ($this->video) {
            $data['video'] = $this->video;
        }
        if ($this->video_poster) {
            $data['video_poster'] = $this->video_poster;
        }

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
