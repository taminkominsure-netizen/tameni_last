<?php

namespace App\Domains\Admin\Services;

use App\Models\Notification;
use Illuminate\Support\Facades\Cache;

/**
 * Cached notification queries for the admin panel.
 *
 * Provides unread count and latest notifications with a 30-second cache TTL.
 * Cache is flushed by NotificationObserver on create/update/delete.
 */
class NotificationService
{
    private const CACHE_TTL = 30; // seconds

    /**
     * Get unread notification count (cached).
     */
    public function unreadCount(): int
    {
        return (int) Cache::remember('notifications.unread_count', self::CACHE_TTL, function () {
            return Notification::where('is_seen', 0)->count();
        });
    }

    /**
     * Get latest unread notifications (cached).
     *
     * @return array<int, array<string, mixed>>
     */
    public function latestUnread(int $limit = 10): array
    {
        return Cache::remember("notifications.latest_unread.{$limit}", self::CACHE_TTL, function () use ($limit) {
            return Notification::where('is_seen', 0)
                ->orderByDesc('id')
                ->limit($limit)
                ->get()
                ->toArray();
        });
    }

    /**
     * Flush all notification caches.
     * Called by NotificationObserver on create/update/delete.
     */
    public function flush(): void
    {
        Cache::forget('notifications.unread_count');
        Cache::forget('notifications.latest_unread.10');
    }
}
