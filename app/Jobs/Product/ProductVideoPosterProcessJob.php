<?php
declare(strict_types=1);

namespace App\Jobs\Product;

use App\Services\Product\ProductVideoPosterUploadService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProductVideoPosterProcessJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $videoPoster,
        public string $screenSize,
        public array $validatedRequest,
        public ?int $mediaId,
        public ?int $imgWidth
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        (new ProductVideoPosterUploadService(
            $this->videoPoster,
            $this->screenSize,
            $this->validatedRequest,
            $this->mediaId,
            $this->imgWidth
        ))->mediaUploadProcess();
    }
}
