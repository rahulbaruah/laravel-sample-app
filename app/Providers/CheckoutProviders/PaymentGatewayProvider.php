<?php
declare(strict_types=1);

namespace App\Providers\CheckoutProviders;

use App\Contracts\PaymentGateway\PaymentGatewayInterface;
use App\Services\PaymentGatewayService\CcavenueGatewayService;
use Illuminate\Support\ServiceProvider;

class PaymentGatewayProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(PaymentGatewayInterface::class, function () {
            /* if (request()->gateway() === 'paytm') {
                return new PaytmGatewayService();
            } */

            return app(CcavenueGatewayService::class);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
