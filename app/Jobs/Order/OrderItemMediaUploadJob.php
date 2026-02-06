<?php

declare(strict_types=1);

namespace App\Jobs\Order;

use App\Http\Resources\Product\ProductMediaResource;
use App\Services\Order\OrderMediaUploadService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class OrderItemMediaUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $basePath,
        public int $orderId,
        public int $orderItemId,
        public ProductMediaResource $productMedia
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        (new OrderMediaUploadService(
            $this->basePath,
            $this->orderId,
            $this->orderItemId,
            $this->productMedia
        ))->execute();
    }
}
