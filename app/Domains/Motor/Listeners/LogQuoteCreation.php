<?php

namespace App\Domains\Motor\Listeners;

use App\Domains\Motor\Events\QuoteCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

/**
 * Log Quote Creation Listener
 *
 * Logs quote creation for analytics and debugging.
 */
final class LogQuoteCreation implements ShouldQueue
{
    public function handle(QuoteCreated $event): void
    {
        Log::info('Quote created', $event->toArray());
    }
}
