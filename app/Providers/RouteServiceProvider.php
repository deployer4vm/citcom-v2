<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/admin/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->configureLocalization();

        $this->registerApiRoutes();

        $this->registerWebRoutes();
    }

    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }

    protected function configureLocalization(): void
    {
        $locales = collect(config('cmsConfig.system.language.list'))->pluck('name', 'fallback_locale');

        config(['cmsConfig.system.language.listLocale' => $locales->toArray()]);

        $currentLocale = request()->segment(1);
        $needLocale = $locales->has($currentLocale);

        config(['cmsConfig.system.language.needLocale' => $needLocale]);
    }

    protected function registerApiRoutes(): void
    {
        // Route API
        Route::group([
            'middleware' => 'api',
            'namespace' => $this->namespace,
            'prefix' => 'api',
        ], function ($router) {
            require base_path('routes/api.php');

            $defaultApiFiles = File::allFiles(base_path('routes/api'));
            foreach ($defaultApiFiles as $key => $value) {
                require base_path('routes/api/' . pathinfo($value)['basename']);
            }

            $mainCmsApiFiles = File::allFiles(base_path('app/MainCms/routes/api'));
            foreach ($mainCmsApiFiles as $key => $value) {
                require base_path('app/MainCms/routes/api/' . pathinfo($value)['basename']);
            }
        });
    }

    protected function registerWebRoutes(): void
    {
        // Route WEB
        Route::group([
            'middleware' => ['web', 'maintenance'],
            'namespace' => $this->namespace,
        ], function ($router) {
            require base_path('routes/web.php');

            $defaultWebFiles = File::allFiles(base_path('routes/web'));
            foreach ($defaultWebFiles as $key => $value) {
                require base_path('routes/web/' . pathinfo($value)['basename']);
            }

            $mainCmsWebFiles = File::allFiles(base_path('app/MainCms/routes/web'));
            foreach ($mainCmsWebFiles as $key => $value) {
                require base_path('app/MainCms/routes/web/' . pathinfo($value)['basename']);
            }
        });
    }
}
