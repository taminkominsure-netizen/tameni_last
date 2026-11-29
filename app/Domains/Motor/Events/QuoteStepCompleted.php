<?php

namespace App\Domains\Motor\Events;

use App\Models\Client;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Quote Step Completed Event
 *
 * Fired when a customer completes a step in the quote journey.
 */
final class QuoteStepCompleted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Client $client,
        public readonly int $stepNumber,
        public readonly array $stepData = []
    ) {}

    public function toArray(): array
    {
        return [
            'client_id' => $this->client->id,
            'step_number' => $this->stepNumber,
            'step_data' => $this->stepData,
            'completed_at' => now()->toISOString(),
        ];
    }
}
