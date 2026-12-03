<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\LoadConfiguration;

trait CreatesApplication
{
    /**
     * Creates the application.
     */
    public function createApplication(): Application
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $this->traitsUsedByTest = class_uses_recursive(static::class);
        $app->afterBootstrapping(LoadConfiguration::class, function ($app) {
            $app->instance('env', 'testing');
            // Isolate every test before providers boot, including when config is cached.
            $app['config']->set([
                'app.env' => 'testing', 'app.locale' => 'en', 'app.fallback_locale' => 'en',
                'app.key' => 'base64:'.base64_encode(str_repeat('t', 32)),
                'database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:',
                'database.connections.sqlite.url' => null, 'database.connections.sqlite.foreign_key_constraints' => true,
                'session.driver' => 'array', 'cache.default' => 'array', 'telescope.enabled' => false,
                'two-factor.required' => false,
                'cmsSystem.views' => [$app->basePath('app/MainCms/resources/views'), $app->resourcePath('views')],
                'cmsSystem.lang' => [$app->basePath('app/MainCms/lang'), $app->langPath()],
                'view.compiled' => $app->storagePath('framework/views'),
            ]);
        });

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}
