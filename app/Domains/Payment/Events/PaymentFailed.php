<?php

namespace App\Domains\Payment\Events;

use App\Models\Client;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Payment Failed Event
 *
 * Fired when a payment attempt fails.
 */
final class PaymentFailed
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Client $client,
        public readonly string $transactionId,
        public readonly string $reason,
        public readonly array $errorDetails = []
    ) {}

    public function toArray(): array
    {
        return [
            'client_id' => $this->client->id,
            'transaction_id' => $this->transactionId,
            'reason' => $this->reason,
            'error_details' => $this->errorDetails,
            'failed_at' => now()->toISOString(),
        ];
    }
}
