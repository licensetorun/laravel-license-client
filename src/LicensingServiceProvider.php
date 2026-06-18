<?php

namespace Licensetorun\LicenseClient;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Licensetorun\LicenseClient\Commands\ActivateCommand;
use Licensetorun\LicenseClient\Commands\StatusCommand;
use Licensetorun\LicenseClient\Middleware\EnsureLicensed;

class LicensingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/licensing.php', 'licensing');

        $this->app->singleton(LicenseClient::class, fn ($app) => new LicenseClient($app['config']['licensing']));
        $this->app->alias(LicenseClient::class, 'license.client');
    }

    public function boot(Router $router): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/licensing.php' => $this->app->configPath('licensing.php'),
            ], 'licensing-config');

            $this->commands([ActivateCommand::class, StatusCommand::class]);
        }

        $router->aliasMiddleware('licensed', EnsureLicensed::class);
    }
}
