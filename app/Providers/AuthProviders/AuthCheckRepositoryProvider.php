<?php
declare(strict_types=1);

namespace App\Providers\AuthProviders;

use App\Contracts\ApiAuth\AuthCheckRepositoryInterface;
use App\Repositories\ApiAuth\AuthCheckRepository;
use Illuminate\Support\ServiceProvider;

class AuthCheckRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(AuthCheckRepositoryInterface::class, AuthCheckRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
