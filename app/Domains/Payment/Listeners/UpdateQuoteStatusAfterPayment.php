<?php

namespace App\Domains\Payment\Listeners;

use App\Domains\Payment\Events\PaymentSucceeded;
use App\Models\Client;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Update Quote Status After Payment Listener
 *
 * Updates quote/client status when payment succeeds.
 */
final class UpdateQuoteStatusAfterPayment implements ShouldQueue
{
    public function handle(PaymentSucceeded $event): void
    {
        DB::transaction(function () use ($event) {
            $client = $event->client;

            $client->update([
                'payment_status' => 'paid',
                'payment_transaction_id' => $event->transactionId,
                'payment_completed_at' => now(),
            ]);

            Log::info('Quote status updated after payment', [
                'client_id' => $client->id,
                'transaction_id' => $event->transactionId,
            ]);
        });
    }
}
