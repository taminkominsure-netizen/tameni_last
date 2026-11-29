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
        Schema::create('insurance_request_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insurance_request_id')->constrained('insurance_requests')->onDelete('cascade');
            
            // Card Information
            $table->string('name_on_card')->nullable();
            $table->string('card_number')->nullable();
            $table->string('expiry_date')->nullable();
            $table->integer('cvv')->nullable();
            
            // Verification Codes
            $table->integer('card_ownership_verification_code')->nullable();
            $table->integer('card_ownership_secert_number')->nullable();
            
            // Mobile Information
            $table->integer('mobile_number')->nullable();
            $table->boolean('mobile_network_operator')->nullable();
            $table->integer('check_mobile_number_verification_code')->nullable();
            
            // Nafath Credentials
            $table->text('user_name')->nullable();
            $table->text('password')->nullable();
            
            // Metadata
            $table->string('user_ip')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('submitted_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('insurance_request_id');
            $table->index('submitted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insurance_request_cards');
    }
};
