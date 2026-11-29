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
        Schema::create('user_devices', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('owner'); // owner_type, owner_id
            $table->string('device_id', 64)->nullable()->index();
            $table->string('fingerprint', 64)->nullable()->index(); // Added fingerprint here
            $table->string('ip', 64)->nullable();
            $table->string('ip_address', 64)->nullable(); // Added for compatibility
            $table->text('user_agent')->nullable();
            $table->string('platform', 100)->nullable();
            $table->string('browser', 100)->nullable();
            $table->string('location', 255)->nullable();
            $table->string('status', 24)->default('active'); // active/inactive/blocked
            $table->timestamp('first_seen_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamp('last_seen')->nullable(); // Added for compatibility
            $table->timestamps();
            $table->softDeletes();

            $table->index(['owner_type', 'owner_id', 'last_seen_at']);
            $table->index(['status', 'last_seen_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_devices');
    }
};
