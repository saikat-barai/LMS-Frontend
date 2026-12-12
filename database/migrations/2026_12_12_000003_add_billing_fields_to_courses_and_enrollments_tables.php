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
        Schema::table('courses', function (Blueprint $table) {
            $table->enum('billing_type', ['one_time', 'monthly'])
                ->default('one_time')
                ->after('delivery_mode');
            $table->string('duration_label', 80)
                ->nullable()
                ->after('billing_type');
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->enum('billing_type', ['one_time', 'monthly'])
                ->default('one_time')
                ->after('course_id');
            $table->unsignedInteger('monthly_fee')
                ->default(0)
                ->after('course_fee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropColumn(['billing_type', 'monthly_fee']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['billing_type', 'duration_label']);
        });
    }
};
