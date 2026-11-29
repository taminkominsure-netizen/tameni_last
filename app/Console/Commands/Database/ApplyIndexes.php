<?php

namespace App\Console\Commands\Database;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Exception;

class ApplyIndexes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:apply-indexes
                            {--dry-run : Show what would be created without actually creating}
                            {--force : Force creation even if indexes exist}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Apply database indexes to improve query performance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $database = DB::connection()->getDatabaseName();
        
        $this->newLine();
        $this->info("╔══════════════════════════════════════════════════════════════╗");
        $this->info("║           تطبيق Database Indexes                            ║");
        $this->info("╚══════════════════════════════════════════════════════════════╝");
        $this->newLine();
        
        $this->line("📊 Database: <fg=cyan>{$database}</>");
        $this->newLine();

        if ($this->option('dry-run')) {
            $this->warn('⚠️  DRY RUN MODE - No changes will be made');
            $this->newLine();
        }

        $this->createClientIndexes();
        $this->createSessionIndexes();
        $this->updateTableStatistics();

        $this->newLine();
        $this->line(str_repeat('═', 60));
        $this->info('✅ Operation completed! Run: php artisan db:check-indexes');
        $this->newLine();

        return Command::SUCCESS;
    }

    /**
     * Create indexes for clients table
     */
    protected function createClientIndexes(): void
    {
        $this->line("🔨 Table: <fg=yellow>clients</>");
        $this->line(str_repeat('─', 60));

        $this->createIndexIfNotExists(
            'clients',
            'idx_clients_active_last_activity',
            ['active', 'last_activity'],
            'Composite index - 5-20× faster in getInactiveClients/getActiveClients'
        );

        $this->createIndexIfNotExists(
            'clients',
            'idx_clients_endpoint',
            ['end_point'],
            'Single index - 3-5× faster filtering by path'
        );

        $this->createIndexIfNotExists(
            'clients',
            'idx_clients_card_approval',
            ['card_approval_status'],
            'Single index - 2-4× faster filtering by approval status'
        );

        $this->createIndexIfNotExists(
            'clients',
            'idx_clients_created_at',
            ['created_at'],
            'Single index - 3-8× faster in daily reports'
        );

        $this->newLine();
    }

    /**
     * Create indexes for sessions_clints table
     */
    protected function createSessionIndexes(): void
    {
        if (!Schema::hasTable('sessions_clints')) {
            $this->warn('⏭️  Table sessions_clints does not exist - skipping');
            $this->newLine();
            return;
        }

        $this->line("🔨 Table: <fg=yellow>sessions_clints</>");
        $this->line(str_repeat('─', 60));

        $this->createIndexIfNotExists(
            'sessions_clints',
            'idx_sessions_client_id',
            ['client_id'],
            'Single index - speeds up JOINs with clients table'
        );

        $this->newLine();
    }

    /**
     * Update MySQL table statistics
     */
    protected function updateTableStatistics(): void
    {
        $this->line("📊 Updating table statistics...");
        $this->line(str_repeat('─', 60));

        if ($this->option('dry-run')) {
            $this->warn('   ⏭️  DRY RUN - Would update statistics for clients table');
            return;
        }

        try {
            DB::statement('ANALYZE TABLE clients');
            $this->line("   <fg=green>✅ Statistics updated for clients table</>");
        } catch (Exception $e) {
            $this->error("   ⚠️  Failed to update statistics: {$e->getMessage()}");
        }
    }

    /**
     * Check if index exists
     */
    protected function indexExists(string $table, string $indexName): bool
    {
        $database = DB::connection()->getDatabaseName();

        $result = DB::select(
            "SELECT 1
             FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = ?
               AND TABLE_NAME = ?
               AND INDEX_NAME = ?
             LIMIT 1",
            [$database, $table, $indexName]
        );

        return !empty($result);
    }

    /**
     * Create index if it doesn't exist
     */
    protected function createIndexIfNotExists(
        string $table,
        string $indexName,
        array $columns,
        string $description
    ): void {
        if ($this->indexExists($table, $indexName) && !$this->option('force')) {
            $this->line("   <fg=gray>⏭️  {$indexName} - Already exists</>");
            return;
        }

        if ($this->option('dry-run')) {
            $this->line("   <fg=yellow>🔨 {$indexName} - Would be created</>");
            $this->line("      └─ Columns: " . implode(', ', $columns));
            $this->line("      └─ {$description}");
            return;
        }

        try {
            $columnsList = implode(', ', array_map(fn($col) => "`{$col}`", $columns));
            $sql = "ALTER TABLE `{$table}` ADD INDEX `{$indexName}` ({$columnsList})";

            DB::statement($sql);
            
            $this->line("   <fg=green>✅ {$indexName} - Created successfully</>");
            $this->line("      └─ Columns: " . implode(', ', $columns));
            $this->line("      └─ {$description}");
        } catch (Exception $e) {
            $this->error("   ❌ {$indexName} - Failed: " . $e->getMessage());
        }
    }
}
