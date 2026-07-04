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
        Schema::table('users', function (Blueprint $table) {
            $table->string('membership_tier')->default('Basic')->after('role_id');
            $table->date('join_date')->nullable()->after('membership_tier');
            $table->date('membership_start_date')->nullable()->after('join_date');
            $table->date('membership_end_date')->nullable()->after('membership_start_date');
            $table->boolean('is_active')->default(true)->after('membership_end_date');
            $table->foreignId('plan_id')->nullable()->after('is_active')->constrained('subscription_plans')->nullOnDelete();
            $table->foreignId('goal_id')->nullable()->after('plan_id')->constrained('goals')->nullOnDelete();
            $table->foreignId('coach_id')->nullable()->after('goal_id')->constrained('coaches')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('coach_id');
            $table->dropConstrainedForeignId('goal_id');
            $table->dropConstrainedForeignId('plan_id');
            $table->dropColumn([
                'membership_tier',
                'join_date',
                'membership_start_date',
                'membership_end_date',
                'is_active',
            ]);
        });
    }
};
