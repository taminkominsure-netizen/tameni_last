<?php

namespace App\Providers;

use App\Domains\Customer\Events\CustomerRegistered;
use App\Domains\Customer\Events\CustomerVerified;
use App\Domains\Customer\Listeners\SendWelcomeNotification;
use App\Domains\Customer\Listeners\UpdateVerificationStatus;
use App\Domains\Motor\Events\PolicyIssued;
use App\Domains\Motor\Events\QuoteCreated;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Domains\Motor\Listeners\LogQuoteCreation;
use App\Domains\Motor\Listeners\SendPolicyDocument;
use App\Domains\Motor\Listeners\TrackQuoteProgress;
use App\Domains\Payment\Events\PaymentFailed;
use App\Domains\Payment\Events\PaymentInitiated;
use App\Domains\Payment\Events\PaymentSucceeded;
use App\Domains\Payment\Listeners\LogPaymentAttempt;
use App\Domains\Payment\Listeners\NotifyPaymentFailure;
use App\Domains\Payment\Listeners\UpdateQuoteStatusAfterPayment;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        // Laravel Default Events
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        // Motor Domain Events
        QuoteCreated::class => [
            LogQuoteCreation::class,
        ],

        QuoteStepCompleted::class => [
            TrackQuoteProgress::class,
        ],

        PolicyIssued::class => [
            SendPolicyDocument::class,
        ],

        // Payment Domain Events
        PaymentInitiated::class => [
            LogPaymentAttempt::class,
        ],

        PaymentSucceeded::class => [
            UpdateQuoteStatusAfterPayment::class,
        ],

        PaymentFailed::class => [
            NotifyPaymentFailure::class,
        ],

        // Customer Domain Events
        CustomerRegistered::class => [
            SendWelcomeNotification::class,
        ],

        CustomerVerified::class => [
            UpdateVerificationStatus::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
