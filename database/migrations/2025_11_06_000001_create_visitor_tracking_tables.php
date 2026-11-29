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
        // جدول تتبع الأجهزة النشطة
        Schema::create('active_devices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            // Laravel session id عادة 40-64
            $table->string('session_id', 64)->unique();

            $table->string('device_type', 20)->nullable();       // desktop|mobile|tablet
            $table->string('browser', 50)->nullable();
            $table->string('browser_version', 30)->nullable();
            $table->string('platform', 30)->nullable();          // Windows|macOS|Linux|Android|iOS
            $table->string('platform_version', 30)->nullable();

            $table->ipAddress('ip_address')->index();
            $table->string('country', 2)->nullable();            // ISO2 إن توفّر
            $table->string('city', 100)->nullable();

            $table->longText('user_agent');                      // قد يكون طويلًا

            $table->timestamp('last_activity')->nullable()->index();
            $table->timestamp('login_at')->nullable()->index();

            $table->boolean('is_admin')->default(false)->index();

            $table->timestamps();

            // فهارس مركّبة شائعة
            $table->index(['user_id', 'is_admin']);
            $table->index(['user_id', 'last_activity']);
            $table->index(['user_id', 'session_id']);
        });

        // جدول محاولات تسجيل الدخول
        Schema::create('login_attempts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('email', 191)->nullable()->index();
            $table->ipAddress('ip_address')->index();

            $table->string('country', 2)->nullable();
            $table->string('city', 100)->nullable();

            $table->string('device_type', 20)->nullable();
            $table->string('browser', 50)->nullable();
            $table->string('platform', 30)->nullable();

            $table->longText('user_agent');

            $table->boolean('successful')->default(false)->index();
            $table->string('failure_reason', 100)->nullable();
            $table->boolean('is_admin_attempt')->default(false)->index();

            $table->timestamps();
            $table->index('created_at');

            // فهارس مركّبة للاستعلام الزمني
            $table->index(['email', 'created_at']);
            $table->index(['ip_address', 'created_at']);
        });

        // جدول الإشعارات الأمنية
        Schema::create('security_notifications', function (Blueprint $table) {
            $table->id();

            // ربط اختياري بالمستخدم
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // استخدام enum لتحديد القيم المتاحة
            $table->enum('type', [
                'login_success',
                'login_failed',
                'suspicious_activity',
                'new_device'
            ])->index();

            $table->text('message');
            $table->json('data')->nullable();

            $table->ipAddress('ip_address')->nullable()->index();
            $table->string('user_agent', 500)->nullable();

            $table->boolean('is_read')->default(false)->index();
            $table->timestamp('read_at')->nullable()->index();

            $table->timestamps();
            $table->index('created_at');

            // فهرس مركّب للمستخدم + وقت القراءة
            $table->index(['user_id', 'is_read']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('security_notifications');
        Schema::dropIfExists('login_attempts');
        Schema::dropIfExists('active_devices');
    }
};
