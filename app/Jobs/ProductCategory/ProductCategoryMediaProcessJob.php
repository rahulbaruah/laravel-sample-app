<?php

declare(strict_types=1);

namespace App\Jobs\ProductCategory;

use App\Services\ProductCategory\ProductCategoryMediaUploadService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProductCategoryMediaProcessJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $image,
        public string $screenSize,
        public array $validatedRequest,
        public ?int $id,
        public ?int $imgWidth,
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        (new ProductCategoryMediaUploadService(
            $this->image,
            $this->screenSize,
            $this->validatedRequest,
            $this->id,
            $this->imgWidth,
        ))->mediaUploadProcess();
    }
}
