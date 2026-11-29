<?php

namespace App\Domains\Motor\Listeners;

use App\Domains\Motor\Events\QuoteStepCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Cache;

/**
 * Track Quote Progress Listener
 *
 * Updates progress tracking and analytics for quote journey.
 */
final class TrackQuoteProgress implements ShouldQueue
{
    public function handle(QuoteStepCompleted $event): void
    {
        $cacheKey = "quote_progress_{$event->client->id}";

        Cache::put($cacheKey, [
            'current_step' => $event->stepNumber,
            'completed_steps' => $this->getCompletedSteps($event->client->id, $event->stepNumber),
            'last_updated' => now()->toISOString(),
        ], now()->addDays(7));
    }

    private function getCompletedSteps(int $clientId, int $currentStep): array
    {
        $existing = Cache::get("quote_progress_{$clientId}", []);
        $completed = $existing['completed_steps'] ?? [];

        if (!in_array($currentStep, $completed)) {
            $completed[] = $currentStep;
        }

        return $completed;
    }
}
