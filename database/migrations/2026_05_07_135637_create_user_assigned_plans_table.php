<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_assigned_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('coach_id');
            $table->unsignedBigInteger('food_plan_id')->nullable();
            $table->unsignedBigInteger('workout_plan_id')->nullable();
            $table->boolean('completed')->default(false);
            $table->date('assigned_date')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('coach_id');
            $table->index('food_plan_id');
            $table->index('workout_plan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_assigned_plans');
    }
};