<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Client;
use App\Models\Notification;
use App\Observers\ClientObserver;
use App\Observers\NotificationObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // SweetAlert service provider is auto-discovered via composer.json
        // No need to register manually
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Paginator::useBootstrapFour();

        // Observe models for realtime broadcasting via Reverb
        Client::observe(ClientObserver::class);
        Notification::observe(NotificationObserver::class);
    }
}
