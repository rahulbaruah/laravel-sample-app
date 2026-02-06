<?php
declare(strict_types=1);

namespace App\Providers;

use App\Contracts\AdminInertiaMiddlewareInterface;
use App\Services\AdminInertiaMiddlewareService;
use Illuminate\Support\ServiceProvider;

class AdminInertiaMiddlewareServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(AdminInertiaMiddlewareInterface::class, AdminInertiaMiddlewareService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
