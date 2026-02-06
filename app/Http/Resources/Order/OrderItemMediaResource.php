<?php
declare(strict_types=1);

namespace App\Http\Resources\Order;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemMediaResource extends JsonResource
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
            'order_item_id' => $this->order_item_id,
            'path' => $this->path,
            'alt' => $this->alt,
            'width' => $this->width,
            'height' => $this->height,
            'mime_type' => $this->mime_type,
            'screen_size' => $this->screen_size, // @return ScreenSizeEnum
        ];
    }
}
