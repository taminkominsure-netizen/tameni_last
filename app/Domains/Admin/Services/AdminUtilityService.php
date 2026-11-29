<?php

namespace App\Domains\Admin\Services;

use App\Models\ClientSession;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * AdminUtilityService
 *
 * Handles administrative utility operations like cleanup tasks,
 * session management, and background maintenance.
 */
class AdminUtilityService
{
    /**
     * Delete old client sessions (older than 7 days).
     *
     * Removes expired sessions to keep database clean and performant.
     * Should be run regularly via scheduled command.
     *
     * @param int $daysOld Number of days to consider sessions old (default: 7)
     * @return int Number of deleted session records
     */
    public function cleanupOldSessions(int $daysOld = 7): int
    {
        $cutoffDate = Carbon::now()->subDays($daysOld);

        $deletedCount = ClientSession::where('created_at', '<', $cutoffDate)->delete();

        Log::info('Admin cleanup: Old sessions deleted', [
            'deleted_count' => $deletedCount,
            'cutoff_date' => $cutoffDate->toDateTimeString(),
            'days_old' => $daysOld,
        ]);

        return $deletedCount;
    }

    /**
     * Get sessions statistics for dashboard.
     *
     * @return array Statistics including total, recent counts
     */
    public function getSessionsStats(): array
    {
        return Cache::remember('admin.sessions_stats', 120, function () {
            $now = Carbon::now();

            return [
                'total' => ClientSession::count(),
                'last_hour' => ClientSession::where('created_at', '>', $now->copy()->subHour())->count(),
                'last_24h' => ClientSession::where('created_at', '>', $now->copy()->subDay())->count(),
                'last_week' => ClientSession::where('created_at', '>', $now->copy()->subWeek())->count(),
                'last_month' => ClientSession::where('created_at', '>', $now->copy()->subMonth())->count(),
            ];
        });
    }

    /**
     * Get sessions that will be deleted on next cleanup.
     *
     * @param int $daysOld Number of days to consider sessions old (default: 7)
     * @return int Count of sessions eligible for deletion
     */
    public function getPendingCleanupCount(int $daysOld = 7): int
    {
        $cutoffDate = Carbon::now()->subDays($daysOld);

        return ClientSession::where('created_at', '<', $cutoffDate)->count();
    }

    /**
     * Clean up sessions and return detailed report.
     *
     * @param int $daysOld Number of days to consider sessions old
     * @return array Detailed cleanup report
     */
    public function cleanupWithReport(int $daysOld = 7): array
    {
        $beforeCount = ClientSession::count();
        $deletedCount = $this->cleanupOldSessions($daysOld);
        $afterCount = ClientSession::count();

        return [
            'before_count' => $beforeCount,
            'deleted_count' => $deletedCount,
            'after_count' => $afterCount,
            'success' => $deletedCount > 0,
            'message' => "تم حذف {$deletedCount} سجل قديم من إجمالي {$beforeCount}",
        ];
    }
}
