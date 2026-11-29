<?php

namespace App\Domains\Customer\Events;

use App\Models\Client;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Customer Verified Event
 *
 * Fired when customer identity is verified (via Nafeth OTP).
 */
final class CustomerVerified
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Client $client,
        public readonly string $verificationMethod = 'nafeth'
    ) {}

    public function toArray(): array
    {
        return [
            'client_id' => $this->client->id,
            'verification_method' => $this->verificationMethod,
            'verified_at' => now()->toISOString(),
        ];
    }
}
