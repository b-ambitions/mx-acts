<?php

/**
 * MX-Acts Service Provider
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs;

use Illuminate\Support\ServiceProvider;
use BAmbitions\MxActs\Contracts\ActGeneratorInterface;
use BAmbitions\MxActs\Services\ActService;

class MxActsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/mx-acts.php', 'mx-acts');

        $this->app->singleton(ActService::class, function ($app) {
            return new ActService($app['config']['mx-acts']);
        });

        $this->app->alias(ActService::class, 'mx-acts');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'mx-acts');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/mx-acts.php' => config_path('mx-acts.php'),
            ], 'mx-acts-config');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/mx-acts'),
            ], 'mx-acts-views');
        }
    }
}