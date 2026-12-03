<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Translation\TranslationServiceProvider as BaseTranslationServiceProvider;
use App\Services\Translation\DistributedFileLoader;

class TranslationServiceProvider extends BaseTranslationServiceProvider
{
    /**
     * Register the translation line loader.
     *
     * @return void
     */
    protected function registerLoader()
    {
        $langPath = config('cmsSystem.lang');

        $this->app->singleton('translation.loader', function ($app) use ($langPath) {
            return new DistributedFileLoader($app['files'], $langPath);
        });
    }
}
