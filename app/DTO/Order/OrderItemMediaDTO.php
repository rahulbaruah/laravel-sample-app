<?php
declare(strict_types=1);

namespace App\DTO\Order;

class OrderItemMediaDTO
{
    public readonly ?int $id;

    public readonly int $order_item_id;

    public readonly string $filename;

    public readonly string $path;

    public readonly string $alt;

    public readonly float $width;

    public readonly float $height;

    public readonly string $mime_type;

    public readonly string $screen_size;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->order_item_id = (int) $data['order_item_id'];
        $this->filename = $data['filename'];
        $this->path = $data['path'];
        $this->alt = $data['alt'];
        $this->width = (float) $data['width'];
        $this->height = (float) $data['height'];
        $this->mime_type = $data['mime_type'];
        $this->screen_size = $data['screen_size'];
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'order_item_id' => $this->order_item_id,
            'filename' => $this->filename,
            'path' => $this->path,
            'alt' => $this->alt,
            'width' => $this->width,
            'height' => $this->height,
            'mime_type' => $this->mime_type,
            'screen_size' => $this->screen_size,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
