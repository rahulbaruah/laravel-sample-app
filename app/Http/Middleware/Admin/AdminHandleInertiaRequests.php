<?php
declare(strict_types=1);

namespace App\Http\Middleware\Admin;

use App\Contracts\AdminInertiaMiddlewareInterface;
use Illuminate\Http\Request;
use Inertia\Middleware;

class AdminHandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'admin_app';

    public function __construct(private AdminInertiaMiddlewareInterface $adminInertiaMiddlewareService) {}

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Defines the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     */
    public function share(Request $request): array
    {
        // $authClient = app('App\Services\Contracts\AuthClientInterface');

        return array_merge(parent::share($request), [
            'auth.user' => fn () => $request->user()
                ? $request->user()->only('id', 'name', 'email')
                : null,
            'toast' => $this->adminInertiaMiddlewareService->getToasts(),
            'can' => $this->adminInertiaMiddlewareService->getAuthorizations(),
            // 'locale' => function () {
            //     return app()->getLocale();
            // },
            // 'language' => function () {
            //     return translations(
            //         resource_path('lang/'. app()->getLocale() .'.json')
            //     );
            // },
            // 'csrf_token' => csrf_token(),
        ]);
    }
}
