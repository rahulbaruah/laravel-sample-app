<?php
declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaUploadResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'filename' => $this->filename,
            'path' => $this->path,
            'alt' => $this->alt,
            'width' => $this->width,
            'height' => $this->height,
            'mime_type' => $this->mime_type,
            'screen_size' => $this->screen_size, // @return ScreenSizeEnum
            'type' => $this->type ?? '',
            'video_poster' => $this->video_poster ?? '',
            'video_poster_width' => $this->video_poster_width ?? '',
            'video_poster_height' => $this->video_poster_height ?? '',
        ];
    }
}
