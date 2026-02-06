<?php
declare(strict_types=1);

namespace App\Providers\RepositoryProviders;

use App\Contracts\Permission\PermissionRepositoryInterface;
use App\Repositories\Permission\PermissionRepository;
use Illuminate\Support\ServiceProvider;

class PermissionRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(PermissionRepositoryInterface::class, PermissionRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
