<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

/**
 * Broadcast when a client submits card/payment details.
 * Dashboard Livewire components listen via echo-private:dashboard,card.submitted.
 */
class CardSubmitted implements ShouldBroadcast
{
    public function __construct(
        public readonly int $clientId,
    ) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('dashboard');
    }

    public function broadcastAs(): string
    {
        return 'card.submitted';
    }

    public function broadcastWith(): array
    {
        return [
            'clientId' => $this->clientId,
        ];
    }
}
