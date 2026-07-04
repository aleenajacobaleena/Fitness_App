<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_notifications', function (Blueprint $table) {
            if (! Schema::hasColumn('user_notifications', 'coach_id')) {
                $table->foreignId('coach_id')->nullable()->after('user_id')->constrained('coaches')->nullOnDelete();
            }

            if (! Schema::hasColumn('user_notifications', 'category')) {
                $table->string('category')->nullable()->after('type')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_notifications', function (Blueprint $table) {
            if (Schema::hasColumn('user_notifications', 'coach_id')) {
                $table->dropConstrainedForeignId('coach_id');
            }

            if (Schema::hasColumn('user_notifications', 'category')) {
                $table->dropColumn('category');
            }
        });
    }
};
