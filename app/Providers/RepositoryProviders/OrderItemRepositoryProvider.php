<?php
declare(strict_types=1);

namespace App\Providers\RepositoryProviders;

use App\Contracts\Order\OrderItemRepositoryInterface;
use App\Repositories\Order\OrderItemRepository;
use Illuminate\Support\ServiceProvider;

class OrderItemRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(OrderItemRepositoryInterface::class, OrderItemRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
