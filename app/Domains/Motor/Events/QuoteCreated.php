<?php

namespace App\Domains\Motor\Events;

use App\Models\Client;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Quote Created Event
 *
 * Fired when a new quote is successfully created.
 * Used to trigger notifications, analytics, and other side effects.
 */
final class QuoteCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Client $client,
        public readonly int $step,
        public readonly array $metadata = []
    ) {}

    /**
     * Get client ID for broadcasting
     */
    public function getClientId(): int
    {
        return $this->client->id;
    }

    /**
     * Get quote data for logging
     */
    public function toArray(): array
    {
        return [
            'client_id' => $this->client->id,
            'national_number' => $this->client->national_number,
            'step' => $this->step,
            'metadata' => $this->metadata,
            'created_at' => now()->toISOString(),
        ];
    }
}
