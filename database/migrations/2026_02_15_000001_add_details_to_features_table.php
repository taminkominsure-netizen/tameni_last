<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('features', function (Blueprint $table) {
            $table->string('description', 500)->nullable()->after('name');
            $table->string('icon', 100)->nullable()->after('description');
            $table->unsignedTinyInteger('insurance_type')->nullable()->after('icon')
                ->comment('1=TPL, 2=Comprehensive, null=both');
            $table->integer('sort_order')->default(0)->after('insurance_type');
        });
    }

    public function down(): void
    {
        Schema::table('features', function (Blueprint $table) {
            $table->dropColumn(['description', 'icon', 'insurance_type', 'sort_order']);
        });
    }
};
