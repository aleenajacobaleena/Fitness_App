<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserAssignedPlansTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_assigned_plans', function (Blueprint $table) {
            $table->id();

            // Foreign Keys
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('coach_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('food_plan_id')
                  ->nullable()
                  ->constrained('food_plans')
                  ->nullOnDelete();

            $table->foreignId('workout_plan_id')
                  ->nullable()
                  ->constrained('workout_masters')
                  ->nullOnDelete();

            // Status
            $table->boolean('completed')->default(false);

            // Assignment Date
            $table->date('assigned_date')->nullable();

            // Timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_assigned_plans');
    }
}