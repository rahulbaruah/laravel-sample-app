<?php
declare(strict_types=1);

namespace App\Providers\RepositoryProviders;

use App\Contracts\ProductCategory\ProductCategoryImageUploadRepositoryInterface;
use App\Repositories\ProductCategory\ProductCategoryImageUploadRepository;
use Illuminate\Support\ServiceProvider;

class ProductCategoryImageUploadRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            ProductCategoryImageUploadRepositoryInterface::class,
            ProductCategoryImageUploadRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
