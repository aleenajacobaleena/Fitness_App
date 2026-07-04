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
       Schema::create('user_notifications', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();

    $table->foreignId('notification_id')->nullable()->constrained()->nullOnDelete();

    $table->string('title');
    $table->text('message');

    $table->string('type'); 
    // alert | training | motivation | workout | community

    $table->json('data')->nullable(); 
    // dynamic data like { "streak": 5, "progress": 70 }

    $table->boolean('is_read')->default(false);
    $table->timestamp('read_at')->nullable();

    $table->timestamp('scheduled_at')->nullable(); // for future notifications
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
    }
};
