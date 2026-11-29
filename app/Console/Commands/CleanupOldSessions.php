<?php

namespace App\Console\Commands;

use App\Domains\Admin\Services\AdminUtilityService;
use Illuminate\Console\Command as BaseCommand;

/**
 * CleanupOldSessions Command
 *
 * Artisan command to delete old client sessions (older than 7 days).
 * Should be scheduled to run daily for automatic cleanup.
 *
 * Usage:
 *   php artisan sessions:cleanup
 *   php artisan sessions:cleanup --days=14  (custom days)
 *   php artisan sessions:cleanup --dry-run  (preview only)
 *
 * @package App\Console\Commands
 * @created February 11, 2026
 */
class CleanupOldSessions extends BaseCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sessions:cleanup
                            {--days=7 : Number of days to consider sessions old}
                            {--dry-run : Preview cleanup without actually deleting}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete client sessions older than specified days (default: 7 days)';

    /**
     * Execute the console command.
     */
    public function handle(AdminUtilityService $adminUtility): int
    {
        $days = (int) $this->option('days');
        $dryRun = $this->option('dry-run');

        $this->info("🧹 Cleanup Old Sessions");
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->line("Cutoff: Older than {$days} days");

        if ($dryRun) {
            $this->warn("DRY RUN MODE - No sessions will be deleted");
            $count = $adminUtility->getPendingCleanupCount($days);
            $this->info("📊 {$count} sessions would be deleted");
            $this->newLine();

            return self::SUCCESS;
        }

        $this->line("Processing cleanup...");

        $report = $adminUtility->cleanupWithReport($days);

        $this->newLine();
        $this->info("✅ Cleanup completed successfully!");
        $this->table(
            ['Metric', 'Count'],
            [
                ['Before', $report['before_count']],
                ['Deleted', $report['deleted_count']],
                ['After', $report['after_count']],
            ]
        );

        if ($report['deleted_count'] > 0) {
            $this->comment("💾 Freed up space by removing {$report['deleted_count']} old records");
        } else {
            $this->comment("✨ No old sessions found - database is clean!");
        }

        $this->newLine();

        return self::SUCCESS;
    }
}
