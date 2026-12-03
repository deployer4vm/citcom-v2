<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // load aliases
        $this->app->booting(function () {
            $loader = \Illuminate\Foundation\AliasLoader::getInstance();
            $classList = config('cmsSystem.binding.alias', []);
            foreach ($classList as $classAliasName => $className) {
                $loader->alias($classAliasName, $className);
            }
        });

        // bind interface
        foreach (config('cmsSystem.binding.interfaces', []) as $contract => $repository) {
            $this->app->bind(
                $contract,
                $repository
            );
        }

        // bind class
        foreach (config('cmsSystem.binding.class', []) as $class => $newClass) {
            $this->app->bind($class, function ($app, $args) use ($newClass) {
                if (empty($args)) return new $newClass();
                return new $newClass(...$args);
            });
        }

        require_once app_path('Helpers/Helper.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            // Flock selects PHP extensions through these variables. Preserve them
            // when Artisan starts its child server with environment reloading.
            \Illuminate\Foundation\Console\ServeCommand::$passthroughVariables = array_values(array_unique([
                ...\Illuminate\Foundation\Console\ServeCommand::$passthroughVariables,
                'PHPRC',
                'PHP_INI_SCAN_DIR',
            ]));
        }

        \Illuminate\Support\Facades\RateLimiter::for('two-factor', function (\Illuminate\Http\Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(5)->by(
                ($request->user()?->id ?? $request->session()->get('two_factor.pending.id', 'guest')).'|'.$request->ip()
            );
        });
        // Index Lengths & MySQL / MariaDB
        Schema::defaultStringLength(191);

        // Bootstrap pagination default
        Paginator::useBootstrapFour();
    }
}
