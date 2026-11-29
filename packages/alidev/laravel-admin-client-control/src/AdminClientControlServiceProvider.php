<?php

namespace AliDev\AdminClientControl;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use AliDev\AdminClientControl\Console\Commands\InstallCommand;

class AdminClientControlServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any package services.
     */
    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__.'/database/migrations');

        // Load views
        $this->loadViewsFrom(__DIR__.'/resources/views', 'admin-client-control');

        // Load routes
        $this->loadRoutesFrom(__DIR__.'/routes/web.php');

        // Publish configuration
        $this->publishes([
            __DIR__.'/config/admin-client-control.php' => config_path('admin-client-control.php'),
        ], 'admin-client-control-config');

        // Publish migrations
        $this->publishes([
            __DIR__.'/database/migrations/' => database_path('migrations'),
        ], 'admin-client-control-migrations');

        // Publish views
        $this->publishes([
            __DIR__.'/resources/views' => resource_path('views/vendor/admin-client-control'),
        ], 'admin-client-control-views');

        // Publish all
        $this->publishes([
            __DIR__.'/config/admin-client-control.php' => config_path('admin-client-control.php'),
            __DIR__.'/database/migrations/' => database_path('migrations'),
            __DIR__.'/resources/views' => resource_path('views/vendor/admin-client-control'),
        ], 'admin-client-control');

        // Publish public assets (optional)
        $this->publishes([
            __DIR__.'/public' => public_path('vendor/admin-client-control'),
        ], 'admin-client-control-assets');

        // Register commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallCommand::class,
            ]);
        }
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Merge package config with app config
        $this->mergeConfigFrom(
            __DIR__.'/config/admin-client-control.php',
            'admin-client-control'
        );
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return ['admin-client-control'];
    }
}
