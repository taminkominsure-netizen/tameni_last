<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('insurance_requests', function (Blueprint $table) {
            // Check if columns don't exist before adding
            if (!Schema::hasColumn('insurance_requests', 'request_status')) {
                $table->enum('request_status', ['pending', 'approved', 'rejected'])
                      ->default('pending')
                      ->comment('Status of insurance request approval');
            }

            if (!Schema::hasColumn('insurance_requests', 'next_page')) {
                $table->string('next_page', 255)
                      ->nullable()
                      ->comment('Next page URL chosen by admin');
            }

            if (!Schema::hasColumn('insurance_requests', 'rejection_reason')) {
                $table->text('rejection_reason')
                      ->nullable()
                      ->comment('Reason for rejection if applicable');
            }

            if (!Schema::hasColumn('insurance_requests', 'rejected_at')) {
                $table->timestamp('rejected_at')
                      ->nullable()
                      ->comment('Timestamp when request was rejected');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('insurance_requests', function (Blueprint $table) {
            $table->dropColumn([
                'request_status',
                'next_page',
                'rejection_reason',
                'approved_at',
                'rejected_at'
            ]);
        });
    }
};
