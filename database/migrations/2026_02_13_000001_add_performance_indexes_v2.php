<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Performance indexes v2 — based on query audit (Feb 2026).
 *
 * Targets:
 * - clients.card_approval_status (DashboardStatsService, ClientQueryService filters)
 * - clients.created_at (DashboardStatsService today count, ClientQueryService date range)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            if (!$this->hasIndex('clients', 'clients_card_approval_status_index')) {
                $table->index('card_approval_status');
            }
            if (!$this->hasIndex('clients', 'clients_created_at_index')) {
                $table->index('created_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropIndex(['card_approval_status']);
            $table->dropIndex(['created_at']);
        });
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        $indexes = Schema::getIndexes($table);

        foreach ($indexes as $index) {
            if ($index['name'] === $indexName) {
                return true;
            }
        }

        return false;
    }
};
