<?php
declare(strict_types=1);

namespace App\Providers\RepositoryProviders;

use App\Contracts\SimilarProducts\SimilarProductsRepositoryInterface;
use App\Repositories\Admin\SimilarProductsRepository;
use Illuminate\Support\ServiceProvider;

class SimilarProductsRepositoryProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SimilarProductsRepositoryInterface::class, SimilarProductsRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
