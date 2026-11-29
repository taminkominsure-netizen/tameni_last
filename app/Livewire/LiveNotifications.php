<?php

namespace App\Livewire;

use App\Domains\Admin\Services\NotificationService;
use Livewire\Component;

/**
 * Live Notifications Component
 *
 * Lightweight component for unread notification count + dropdown.
 * Primary refresh: Echo events via Reverb WebSocket (instant).
 * Fallback: wire:poll.60s in the view (safety net if WS drops).
 *
 * Uses NotificationService (30s cache) to avoid DB queries on every render.
 */
class LiveNotifications extends Component
{
    public int $unreadCount = 0;
    public array $latestNotifications = [];

    /**
     * Livewire 3 Echo listener — PrivateChannel 'dashboard', event 'notification.updated'.
     * Calls refreshNotifications() directly instead of $refresh to avoid full re-mount.
     */
    public function getListeners(): array
    {
        return [
            'echo-private:dashboard,notification.updated' => 'refreshNotifications',
        ];
    }

    public function refreshNotifications(): void
    {
        $service = app(NotificationService::class);

        $this->unreadCount          = $service->unreadCount();
        $this->latestNotifications  = $service->latestUnread();
    }

    public function mount(): void
    {
        $this->refreshNotifications();
    }

    public function render()
    {
        // No DB queries here — properties are populated by mount() / Echo listener.
        // Polling (wire:poll.60s) calls $refresh which re-mounts → mount() → cached read.
        return view('livewire.live-notifications');
    }
}
