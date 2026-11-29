<?php

namespace App\Domains\Payment\Listeners;

use App\Domains\Payment\Events\PaymentFailed;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

/**
 * Notify Payment Failure Listener
 *
 * Notifies customer and logs payment failures.
 */
final class NotifyPaymentFailure implements ShouldQueue
{
    public function handle(PaymentFailed $event): void
    {
        // Create notification
        Notification::create([
            'user_id' => $event->client->id,
            'type' => 'payment_failed',
            'title' => 'فشل عملية الدفع',
            'message' => 'عذراً، لم تتم عملية الدفع بنجاح. يرجى المحاولة مرة أخرى.',
            'data' => json_encode([
                'transaction_id' => $event->transactionId,
                'reason' => $event->reason,
            ]),
            'read_at' => null,
        ]);

        Log::warning('Payment failed', $event->toArray());
    }
}
