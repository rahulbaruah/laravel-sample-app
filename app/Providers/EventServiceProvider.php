<?php
declare(strict_types=1);

namespace App\Providers;

use App\Events\UserRegistered;
use App\Listeners\SendVerificationEmail;
use App\Models\FeaturedList;
use App\Models\Product\Product;
use App\Models\ProductCategory\ProductCategory;
use App\Models\Setting;
use App\Models\Shop\Shop;
use App\Models\Tag;
use App\Observers\FeaturedList\FeaturedListObserver;
use App\Observers\Product\ProductObserver;
use App\Observers\ProductCategoryObserver;
use App\Observers\SettingObserver;
use App\Observers\ShopObserver;
use App\Observers\TagObserver;
// use Illuminate\Auth\Events\Registered;
// use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        // Registered::class => [
        //     SendEmailVerificationNotification::class,
        // ],

        UserRegistered::class => [
            SendVerificationEmail::class,
        ],
    ];

    /**
     * The model observers for your application.
     *
     * @var array
     * @phpstan-ignore-next-line
     */
    protected $observers = [
        ProductCategory::class => [ProductCategoryObserver::class],
        Tag::class => [TagObserver::class],
        Setting::class => [SettingObserver::class],
        Shop::class => [ShopObserver::class],
        Product::class => [ProductObserver::class],
        FeaturedList::class => [FeaturedListObserver::class],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
