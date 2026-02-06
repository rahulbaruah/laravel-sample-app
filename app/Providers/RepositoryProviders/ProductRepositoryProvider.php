<?php
declare(strict_types=1);

namespace App\Providers\RepositoryProviders;

use App\Contracts\Product\ProductMediaInterface;
use App\Contracts\Product\ProductRepositoryInterface;
use App\Repositories\Product\ProductMediaRepository;
use App\Repositories\Product\ProductRepository;
use Illuminate\Support\ServiceProvider;

class ProductRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(ProductMediaInterface::class, ProductMediaRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
