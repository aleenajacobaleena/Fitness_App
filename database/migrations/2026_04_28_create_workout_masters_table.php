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
        Schema::create('workout_masters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // Chest, Legs, Cardio, Back, Shoulders, etc.
            $table->integer('default_reps')->nullable();
            $table->integer('default_sets')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('category');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workout_masters');
    }
};
