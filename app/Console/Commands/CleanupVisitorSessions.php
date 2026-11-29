<?php

namespace App\Console\Commands;

use App\Models\VisitorSession;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CleanupVisitorSessions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'visitors:cleanup {--days=3 : Number of days to keep sessions}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete visitor sessions older than specified days (default: 3 days as per TODO)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoffDate = now()->subDays($days);

        $this->info("Cleaning up visitor sessions older than {$days} days...");
        $this->info("Cutoff date: {$cutoffDate->toDateTimeString()}");

        $count = VisitorSession::where('last_seen', '<', $cutoffDate)->count();

        if ($count === 0) {
            $this->info('✅ No old sessions to clean up.');
            return self::SUCCESS;
        }

        $this->warn("⚠️  Found {$count} old sessions to delete.");

        if ($this->confirm('Do you want to proceed with deletion?', true)) {
            $deleted = VisitorSession::where('last_seen', '<', $cutoffDate)->delete();
            
            $this->info("✅ Successfully deleted {$deleted} visitor sessions.");

            // Log the cleanup
            Log::info("Visitor sessions cleanup completed", [
                'deleted_count' => $deleted,
                'cutoff_date' => $cutoffDate->toDateTimeString(),
                'days' => $days,
            ]);
        } else {
            $this->info('❌ Cleanup cancelled.');
        }

        return self::SUCCESS;
    }
}
