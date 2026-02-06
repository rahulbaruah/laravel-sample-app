<?php
declare(strict_types=1);

namespace App\Providers;

use App\Actions\Product\ProductMediaDeleteAction;
use App\Jobs\Product\ProductMediaDeleteJob;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if ($this->app->environment('local') && class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
        // https://github.com/saas-laravel/laravel-cqrs

        /* $singletons = [
            CommandBus::class => IlluminateCommandBus::class,
            QueryBus::class => IlluminateQueryBus::class,
        ];

        foreach ($singletons as $abstract => $concrete) {
            $this->app->singleton(
                $abstract,
                $concrete,
            );
        } */

        $this->configureModels();

        $this->configureUrl();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->app->bindMethod([ProductMediaDeleteJob::class, 'handle'], function (ProductMediaDeleteJob $job, Application $app) {
            $job->handle($app->make(ProductMediaDeleteAction::class));
        });

        /* $commandBus = app(CommandBus::class);

        $commandBus->register([
            CreateUserCommand::class => CreateUserCommandHandler::class,
        ]);

        $queryBus = app(QueryBus::class);

        $queryBus->register([
            FindUserQuery::class => FindUserQueryHandler::class,
        ]); */
    }

    public function configureModels(): void
    {
        Model::shouldBeStrict(! app()->isProduction());

        Model::unguard();

        Date::use(CarbonImmutable::class);
    }

    public function configureUrl(): void
    {
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
