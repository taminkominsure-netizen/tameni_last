<?php

namespace App\Domains\Payment\Events;

use App\Models\Client;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Payment Succeeded Event
 *
 * Fired when a payment is successfully processed.
 */
final class PaymentSucceeded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Client $client,
        public readonly string $transactionId,
        public readonly float $amount,
        public readonly array $paymentDetails = []
    ) {}

    public function toArray(): array
    {
        return [
            'client_id' => $this->client->id,
            'transaction_id' => $this->transactionId,
            'amount' => $this->amount,
            'payment_details' => $this->paymentDetails,
            'succeeded_at' => now()->toISOString(),
        ];
    }
}
