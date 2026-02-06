<?php

declare(strict_types=1);

namespace App\Jobs\ProductCategory;

use App\DTO\ProductCategoryDTO;
use App\Repositories\ProductCategory\ProductCategoryRepository;
use function count;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProductCategorySeedingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public array $chunk
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->chunk as $googleCatId => $categoryStr) {
            $this->processCategory($categoryStr, $googleCatId);
            Log::channel('custom')->info('Seeded category: '.$categoryStr.' with Google Category ID: '.$googleCatId);
        }
    }

    public function processCategory(string $categoryStr, int $googleCatId)
    {
        $productCategoryRepository = app(ProductCategoryRepository::class);

        $catArr = explode(' > ', $categoryStr);

        $parentId = null;

        foreach ($catArr as $key => $cat) {
            $productCatDto = new ProductCategoryDTO([
                'name' => $cat,
                'google_product_category_id' => $googleCatId,
                'google_product_category_text' => $categoryStr,
                'parent_id' => $parentId,
                'description' => 'Description for '.$cat,
            ]);

            // Last category
            if (($key + 1) === count($catArr)) {
                if ($productCategoryRepository->existsByName($cat)) {
                    $productCategory = $productCategoryRepository->findByName($cat);
                } else {
                    // Only insert last category
                    $productCategory = $productCategoryRepository->storeWithoutSearchSync($productCatDto);
                }
            } else {
                $productCategory = $productCategoryRepository->findByName($cat);
            }

            // Get product category id for parent_id - from database
            $parentId = $productCategory->id ?? null;

            // Log::channel('custom')->info('Processed category: '.$cat);
        }
    }
}
