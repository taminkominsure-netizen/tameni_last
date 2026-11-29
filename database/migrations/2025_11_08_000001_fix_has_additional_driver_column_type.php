<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, update existing data to boolean values
        DB::statement("UPDATE insurance_requests SET has_additional_driver = 'no' WHERE has_additional_driver IS NULL OR has_additional_driver = ''");
        
        // Drop the old enum column
        Schema::table('insurance_requests', function (Blueprint $table) {
            $table->dropColumn('has_additional_driver');
        });
        
        // Add boolean column instead
        Schema::table('insurance_requests', function (Blueprint $table) {
            $table->boolean('has_additional_driver')->default(false)->after('approximate_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Convert boolean back to enum
        Schema::table('insurance_requests', function (Blueprint $table) {
            $table->dropColumn('has_additional_driver');
        });
        
        Schema::table('insurance_requests', function (Blueprint $table) {
            $table->enum('has_additional_driver', ['yes', 'no'])->default('no')->after('approximate_price');
        });
    }
};
