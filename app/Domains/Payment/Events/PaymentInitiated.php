<?php

namespace App\Domains\Payment\Events;

use App\Models\Client;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Payment Initiated Event
 *
 * Fired when a payment process is started.
 */
final class PaymentInitiated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Client $client,
        public readonly string $transactionId,
        public readonly float $amount,
        public readonly string $currency = 'SAR'
    ) {}

    public function toArray(): array
    {
        return [
            'client_id' => $this->client->id,
            'transaction_id' => $this->transactionId,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'initiated_at' => now()->toISOString(),
        ];
    }
}
