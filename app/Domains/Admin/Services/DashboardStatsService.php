<?php

namespace App\Domains\Admin\Services;

use App\Models\Client;
use App\Models\ClientSession;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Dashboard statistics service for the admin panel.
 *
 * Provides live stats, revenue calculations, and aggregated metrics.
 * Uses cache to minimize database load.
 *
 * Cache is invalidated by ClientObserver when relevant changes occur.
 */
class DashboardStatsService
{
    // ─── Core stat methods (absorbed from StatsService) ──────────

    /**
     * Active clients (active=1, last_activity within 5 min).
     * Short TTL (10s) for real-time dashboard.
     */
    public function active(): int
    {
        return (int) Cache::remember('stats.active', 10, function () {
            $activePeriod = Carbon::now()->subMinutes(5);

            return Client::where('active', 1)
                ->where(function ($q) use ($activePeriod) {
                    $q->where(function ($q2) use ($activePeriod) {
                        $q2->whereNotNull('last_activity')
                            ->where('last_activity', '>=', $activePeriod);
                    })->orWhere('created_at', '>=', $activePeriod);
                })
                ->count();
        });
    }

    /** Total clients count. */
    public function total(): int
    {
        return (int) Cache::remember('stats.total', 10, fn() => Client::count());
    }

    /** Blocked clients count. */
    public function blocked(): int
    {
        return (int) Cache::remember('stats.blocked', 10, fn() => Client::where('blocked', 1)->count());
    }

    /** Total visits (sessions). */
    public function visits(): int
    {
        return (int) Cache::remember('stats.visits', 10, fn() => ClientSession::count());
    }

    /** Clients created today. */
    public function todayClients(): int
    {
        return (int) Cache::remember('stats.today', 10, fn() => Client::whereDate('created_at', today())->count());
    }

    /** Clients with card_approval_status = 'pending'. */
    public function pendingApproval(): int
    {
        return (int) Cache::remember('stats.pending', 10, fn() => Client::where('card_approval_status', 'pending')->count());
    }

    // ─── Aggregated methods ──────────────────────────────────────

    /**
     * Get all live dashboard statistics.
     */
    public function getLiveStats(): array
    {
        return [
            'total_clients'    => $this->total(),
            'active_clients'   => $this->active(),
            'blocked_clients'  => $this->blocked(),
            'today_clients'    => $this->todayClients(),
            'pending_approval' => $this->pendingApproval(),
            'total_visits'     => $this->visits(),
            'today_policies'   => $this->getTodayPoliciesCount(),
            'today_revenue'    => $this->getTodayRevenue(),
            'updated_at'       => now()->toIso8601String(),
        ];
    }

    /**
     * Get currently active clients (last 5 minutes).
     */
    public function getActiveClients(int $minutes = 5): \Illuminate\Support\Collection
    {
        return Client::where('last_activity', '>=', now()->subMinutes($minutes))
            ->where('active', 1)
            ->orderBy('last_activity', 'desc')
            ->select('id', 'national_number', 'phone', 'last_activity')
            ->get();
    }

    /**
     * Count new clients since a given timestamp.
     */
    public function getNewClientsSince(\DateTimeInterface $since): int
    {
        return Client::where('created_at', '>=', $since)->count();
    }

    /**
     * Today's policies count.
     * Delegates to todayClients() — same metric, single cache key.
     */
    public function getTodayPoliciesCount(): int
    {
        return $this->todayClients();
    }

    /**
     * Today's revenue calculation.
     * Uses raw DB query instead of hydrating all models into memory.
     */
    public function getTodayRevenue(): float
    {
        return (float) Cache::remember('dashboard.today_revenue', 120, function () {
            try {
                return DB::table('clients')
                    ->whereDate('created_at', today())
                    ->whereNotNull('api_data')
                    ->selectRaw("COALESCE(SUM(JSON_UNQUOTE(JSON_EXTRACT(api_data, '$.amount'))), 0) as total")
                    ->value('total') ?? 0;
            } catch (\Exception $e) {
                Log::error('Error calculating revenue', ['error' => $e->getMessage()]);
                return 0;
            }
        });
    }

    /**
     * Invalidate all stats caches.
     * Called by ClientObserver on create/update/delete.
     */
    public function flush(): void
    {
        Cache::forget('stats.total');
        Cache::forget('stats.active');
        Cache::forget('stats.blocked');
        Cache::forget('stats.visits');
        Cache::forget('stats.today');
        Cache::forget('stats.pending');
        Cache::forget('dashboard.today_revenue');
    }
}
