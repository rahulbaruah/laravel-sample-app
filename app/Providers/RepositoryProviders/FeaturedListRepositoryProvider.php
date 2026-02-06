<?php
declare(strict_types=1);

namespace App\Providers\RepositoryProviders;

use App\Contracts\FeaturedListRepositoryInterface;
use App\Repositories\Admin\FeaturedListRepository;
use Illuminate\Support\ServiceProvider;

class FeaturedListRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     * Add to config/app.php in the providers array:
     */
    public function register(): void
    {
        $this->app->bind(FeaturedListRepositoryInterface::class, FeaturedListRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
