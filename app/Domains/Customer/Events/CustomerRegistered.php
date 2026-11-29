<?php

namespace App\Domains\Customer\Events;

use App\Models\Client;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Customer Registered Event
 *
 * Fired when a new customer successfully registers.
 */
final class CustomerRegistered
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Client $client,
        public readonly string $registrationChannel = 'web'
    ) {}

    public function toArray(): array
    {
        return [
            'client_id' => $this->client->id,
            'national_number' => $this->client->national_number,
            'registration_channel' => $this->registrationChannel,
            'registered_at' => now()->toISOString(),
        ];
    }
}
