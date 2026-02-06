<?php
declare(strict_types=1);

namespace App\Events\Product;

// use Illuminate\Broadcasting\Channel;

use App\Models\Product\ProductMedia;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
// use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductVideoProcessed implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public ProductMedia $productMedia
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('product-media.'.$this->productMedia->id),
        ];
    }

    public function broadcastAs()
    {
        return 'video-processed';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->productMedia->id,
            'path' => $this->productMedia->path,
            'video_poster' => $this->productMedia->video_poster,
        ];
    }
}
