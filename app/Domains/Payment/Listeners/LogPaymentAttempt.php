<?php

namespace App\Domains\Payment\Listeners;

use App\Domains\Payment\Events\PaymentInitiated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

/**
 * Log Payment Attempt Listener
 *
 * Logs all payment attempts for audit and fraud detection.
 */
final class LogPaymentAttempt implements ShouldQueue
{
    public function handle(PaymentInitiated $event): void
    {
        Log::info('Payment initiated', $event->toArray());

        // Could also store in separate payments_log table for audit
    }
}
