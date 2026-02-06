<?php
declare(strict_types=1);

namespace App\Providers\RepositoryProviders;

use App\Contracts\ContactUs\ContactUsRepositoryInterface;
use App\Repositories\ContactUs\ContactUsRepository;
use Illuminate\Support\ServiceProvider;

class ContactUsRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     * Add to config/app.php in the providers array:
     */
    public function register(): void
    {
        $this->app->bind(ContactUsRepositoryInterface::class, ContactUsRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
