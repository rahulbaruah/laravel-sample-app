<?php
declare(strict_types=1);

namespace App\Providers\RepositoryProviders;

use App\Contracts\Tag\TagRepositoryInterface;
use App\Repositories\Tag\TagRepository;
use Illuminate\Support\ServiceProvider;

class TagRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(TagRepositoryInterface::class, TagRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}
}
