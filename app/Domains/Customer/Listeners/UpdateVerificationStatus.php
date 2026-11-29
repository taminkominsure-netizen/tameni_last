<?php

namespace App\Domains\Customer\Listeners;

use App\Domains\Customer\Events\CustomerVerified;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Update Verification Status Listener
 *
 * Updates customer verification status in cache and database.
 */
final class UpdateVerificationStatus implements ShouldQueue
{
    public function handle(CustomerVerified $event): void
    {
        $client = $event->client;

        $client->update([
            'verified' => true,
            'verified_at' => now(),
            'verification_method' => $event->verificationMethod,
        ]);

        Cache::put("customer_verified_{$client->id}", true, now()->addDays(30));

        Log::info('Customer verified', $event->toArray());
    }
}
