<?php
declare(strict_types=1);

namespace App\Jobs\Product;

use App\Actions\Product\ProductMediaDeleteAction;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProductMediaDeleteJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public string $path, public ?string $videoPoster = null)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(ProductMediaDeleteAction $productMediaDeleteAction): void
    {
        $productMediaDeleteAction->execute($this->path);
        if ($this->videoPoster) {
            $productMediaDeleteAction->execute($this->videoPoster);
        }
    }
}
