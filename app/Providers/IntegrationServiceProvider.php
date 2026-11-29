<?php

namespace App\Providers;

use App\Infrastructure\Integrations\Contracts\IdentityVerificationContract;
use App\Infrastructure\Integrations\Contracts\PaymentGatewayContract;
use App\Infrastructure\Integrations\Hyperpay\HyperpayAdapter;
use App\Infrastructure\Integrations\Nafeth\NafethAdapter;
use Illuminate\Support\ServiceProvider;

/**
 * Integration Service Provider
 *
 * Binds integration contracts to their implementations.
 * Allows easy swapping of external service providers.
 */
class IntegrationServiceProvider extends ServiceProvider
{
    /**
     * Register services
     */
    public function register(): void
    {
        // Payment Gateway Binding
        $this->app->bind(
            PaymentGatewayContract::class,
            HyperpayAdapter::class
        );

        // Identity Verification Binding
        $this->app->bind(
            IdentityVerificationContract::class,
            NafethAdapter::class
        );

        // Can easily swap implementations based on config:
        // $this->app->bind(
        //     PaymentGatewayContract::class,
        //     config('services.payment_gateway') === 'tabby'
        //         ? TabbyAdapter::class
        //         : HyperpayAdapter::class
        // );
    }

    /**
     * Bootstrap services
     */
    public function boot(): void
    {
        //
    }
}
