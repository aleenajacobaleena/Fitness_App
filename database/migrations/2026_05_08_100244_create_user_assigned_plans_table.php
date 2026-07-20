<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('user_assigned_plans')) {
            Schema::create('user_assigned_plans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('coach_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('food_plan_id')->nullable()->constrained('food_plans')->nullOnDelete();
                $table->foreignId('workout_plan_id')->nullable()->constrained('workout_masters')->nullOnDelete();
                $table->boolean('completed')->default(false);
                $table->date('assigned_date')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_assigned_plans');
    }
};