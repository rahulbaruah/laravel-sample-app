<?php
declare(strict_types=1);

namespace App\Providers\RepositoryProviders;

use App\Contracts\ProductCategory\ProductCategoryRepositoryInterface;
use App\Repositories\ProductCategory\ProductCategoryRepository;
use Illuminate\Support\ServiceProvider;

class ProductCategoryRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(ProductCategoryRepositoryInterface::class, ProductCategoryRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
