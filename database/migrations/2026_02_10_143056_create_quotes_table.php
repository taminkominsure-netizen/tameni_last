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
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('provider_id')->nullable();
            $table->string('provider_name');
            $table->tinyInteger('insurance_type')->comment('1=TPL, 2=Comprehensive');
            
            // Pricing
            $table->decimal('base_price', 10, 2);
            $table->decimal('final_price', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            
            // Coverage details
            $table->decimal('coverage_limit', 10, 2)->nullable();
            $table->tinyInteger('repair_method')->default(1)->comment('1=Authorized, 2=Any');
            $table->decimal('deductible', 10, 2)->nullable();
            
            // Features and metadata
            $table->json('features')->nullable()->comment('List of coverage features');
            $table->json('provider_response')->nullable()->comment('Full API response from provider');
            
            // Quote management
            $table->string('quote_reference')->unique()->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('status')->default('active')->comment('draft, active, expired, selected, rejected');
            
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['client_id', 'insurance_type']);
            $table->index(['status', 'expires_at']);
            $table->index('provider_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
