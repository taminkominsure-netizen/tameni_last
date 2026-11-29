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
        Schema::table('clients', function (Blueprint $table) {
            // حالة الموافقة على البطاقة: pending, approved, rejected
            $table->enum('card_approval_status', ['pending', 'approved', 'rejected'])
                  ->default('pending')
                  ->comment('Card approval status controlled by admin');

            // سبب الرفض
            $table->text('card_rejection_reason')->nullable()
                  ->comment('Reason for card rejection');

            // معرف المسؤول الذي راجع البطاقة
            $table->unsignedBigInteger('reviewed_by')->nullable()
                  ->comment('Admin ID who reviewed the card');

            // تاريخ المراجعة
            $table->timestamp('reviewed_at')->nullable()
                  ->comment('When the card was reviewed');

            // ملاحظات المسؤول
            $table->text('admin_notes')->nullable()
                  ->comment('Admin notes about this client');

            // هل يمكن للعميل المتابعة؟
            $table->boolean('can_proceed')->default(true)
                  ->comment('Can client proceed to next step');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'card_approval_status',
                'card_rejection_reason',
                'reviewed_by',
                'reviewed_at',
                'admin_notes',
                'can_proceed'
            ]);
        });
    }
};
