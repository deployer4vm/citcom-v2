<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\View\ViewServiceProvider as BaseViewServiceProvider;

class ViewServiceProvider extends BaseViewServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app['config']['view.paths'] = config('cmsSystem.views');

        parent::register();
    }
}
