<?php

namespace App\Console\Commands\Database;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CheckIndexes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:check-indexes
                            {--table= : Check specific table only}
                            {--missing-only : Show only missing indexes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check database indexes status';

    /**
     * Expected indexes configuration
     *
     * @var array
     */
    protected array $expectedIndexes = [
        'clients' => [
            'idx_clients_active_last_activity' => 'Composite (active, last_activity)',
            'idx_clients_endpoint' => 'Single (end_point)',
            'idx_clients_card_approval' => 'Single (card_approval_status)',
            'idx_clients_created_at' => 'Single (created_at)',
        ],
        'sessions_clints' => [
            'idx_sessions_client_id' => 'Single (client_id)',
        ],
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $database = DB::connection()->getDatabaseName();

        $this->newLine();
        $this->info("╔══════════════════════════════════════════════════════════════╗");
        $this->info("║           التحقق من Database Indexes                        ║");
        $this->info("╚══════════════════════════════════════════════════════════════╝");
        $this->newLine();

        $this->line("📊 Database: <fg=cyan>{$database}</>");
        $this->newLine();

        $tables = $this->option('table') 
            ? [$this->option('table') => $this->expectedIndexes[$this->option('table')] ?? []]
            : $this->expectedIndexes;

        $missingCount = 0;
        $existingCount = 0;

        foreach ($tables as $table => $indexes) {
            $result = $this->checkTable($table, $indexes);
            $missingCount += $result['missing'];
            $existingCount += $result['existing'];
        }

        $this->newLine();
        $this->line(str_repeat('═', 60));
        $this->info("📊 Summary:");
        $this->line("   ✅ Existing indexes: <fg=green>{$existingCount}</>");
        
        if ($missingCount > 0) {
            $this->line("   ❌ Missing indexes: <fg=red>{$missingCount}</>");
            $this->newLine();
            $this->warn('💡 Run: php artisan db:apply-indexes');
        } else {
            $this->line("   🎉 All indexes are in place!");
        }

        $this->newLine();

        return $missingCount > 0 ? Command::FAILURE : Command::SUCCESS;
    }

    /**
     * Check indexes for a specific table
     */
    protected function checkTable(string $table, array $expectedIndexes): array
    {
        $this->line("🔍 Table: <fg=yellow>{$table}</>");
        $this->line(str_repeat('─', 60));

        if (!Schema::hasTable($table)) {
            $this->error("   ❌ Table does not exist!");
            $this->newLine();
            return ['existing' => 0, 'missing' => count($expectedIndexes)];
        }

        try {
            $tableIndexes = $this->getTableIndexes($table);
            $missingCount = 0;
            $existingCount = 0;

            foreach ($expectedIndexes as $indexName => $description) {
                $exists = isset($tableIndexes[$indexName]);

                if ($exists) {
                    $existingCount++;
                    if (!$this->option('missing-only')) {
                        $idx = $tableIndexes[$indexName];
                        $columns = implode(', ', $idx['columns']);
                        $this->line("   <fg=green>✅ {$indexName}</>");
                        $this->line("      └─ Columns: {$columns}");
                        $this->line("      └─ Type: " . ($idx['unique'] ? 'UNIQUE' : 'INDEX'));
                    }
                } else {
                    $missingCount++;
                    $this->line("   <fg=red>❌ {$indexName} - Missing</>");
                    $this->line("      └─ Expected: {$description}");
                }
            }

            if (!$this->option('missing-only')) {
                $this->newLine();
                $this->line("   📋 All indexes on this table:");
                foreach ($tableIndexes as $name => $idx) {
                    if (strtoupper($name) === 'PRIMARY') {
                        continue;
                    }
                    $columns = implode(', ', $idx['columns']);
                    $marker = isset($expectedIndexes[$name]) ? '✓' : '•';
                    $this->line("      {$marker} {$name}: {$columns}");
                }
            }

            $this->newLine();

            return [
                'existing' => $existingCount,
                'missing' => $missingCount,
            ];
        } catch (Throwable $e) {
            $this->error("   ⚠️  Error: {$e->getMessage()}");
            $this->newLine();
            return ['existing' => 0, 'missing' => count($expectedIndexes)];
        }
    }

    /**
     * Get all indexes for a table (MySQL)
     */
    protected function getTableIndexes(string $table): array
    {
        $rows = DB::select("SHOW INDEX FROM `{$table}`");

        $indexes = [];
        foreach ($rows as $r) {
            $name = $r->Key_name;
            if (!isset($indexes[$name])) {
                $indexes[$name] = [
                    'unique' => ((int)$r->Non_unique === 0),
                    'columns' => [],
                ];
            }
            $indexes[$name]['columns'][(int)$r->Seq_in_index] = $r->Column_name;
        }

        // Sort columns by sequence and normalize
        foreach ($indexes as $name => $meta) {
            ksort($meta['columns']);
            $indexes[$name]['columns'] = array_values($meta['columns']);
        }

        return $indexes;
    }
}
