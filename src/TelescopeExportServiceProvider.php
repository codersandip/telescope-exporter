<?php

namespace Codersandip\TelescopeExporter;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Telescope\Http\Middleware\Authorize;

class TelescopeExportServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any package services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'telescope-exporter');

        $this->publishes([
            __DIR__.'/../config/telescope-exporter.php' => config_path('telescope-exporter.php'),
        ], 'telescope-exporter-config');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/telescope-exporter'),
        ], 'telescope-exporter-views');

        $this->registerRoutes();
    }

    /**
     * Register the package routes.
     */
    protected function registerRoutes(): void
    {
        Route::group([
            'domain' => config('telescope.domain', null),
            'prefix' => config('telescope-exporter.path', 'telescope-api'),
            'middleware' => config('telescope.middleware', ['web', Authorize::class]),
        ], function () {
            $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        });
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/telescope-exporter.php', 'telescope-exporter');
    }
}
