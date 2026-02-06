<?php
declare(strict_types=1);

namespace App\Providers\RepositoryProviders;

use App\Contracts\Role\RoleRepositoryInterface;
use App\Repositories\Role\RoleRepository;
use Illuminate\Support\ServiceProvider;

class RoleRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
