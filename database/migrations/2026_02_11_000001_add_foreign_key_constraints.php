<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds foreign key constraints to improve data integrity
     */
    public function up(): void
    {
        // NOTE: clients.service_id foreign key is now defined in create_clients_table migration
        // This migration can be safely run but does nothing (kept for rollback compatibility)
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Foreign keys are managed in the main table migrations
        // Nothing to rollback here
    }
};
