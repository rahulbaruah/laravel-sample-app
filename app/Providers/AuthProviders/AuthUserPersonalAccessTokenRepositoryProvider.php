<?php
declare(strict_types=1);

namespace App\Providers\AuthProviders;

use App\Contracts\ApiAuth\AuthUserPersonalAccessTokenInterface;
use App\Repositories\ApiAuth\AuthUserPersonalAccessTokenRepository;
use Illuminate\Support\ServiceProvider;

class AuthUserPersonalAccessTokenRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(AuthUserPersonalAccessTokenInterface::class, AuthUserPersonalAccessTokenRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
