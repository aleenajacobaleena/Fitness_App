<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('food_plans') && Schema::hasTable('workout_masters')) {
            Schema::table('user_assigned_plans', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                $table->foreign('coach_id')->references('id')->on('users')->cascadeOnDelete();
            });

            Schema::table('user_assigned_plans', function (Blueprint $table) {
                $table->unsignedBigInteger('food_plan_id')->nullable()->change();
                $table->unsignedBigInteger('workout_plan_id')->nullable()->change();
            });

            Schema::table('user_assigned_plans', function (Blueprint $table) {
                $table->foreign('food_plan_id')->references('id')->on('food_plans')->nullOnDelete();
                $table->foreign('workout_plan_id')->references('id')->on('workout_masters')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::table('user_assigned_plans', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['coach_id']);
            $table->dropForeign(['food_plan_id']);
            $table->dropForeign(['workout_plan_id']);
        });
    }
};
