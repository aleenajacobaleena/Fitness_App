<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (!Schema::hasColumn('users', 'coach_id')) {
                $table->foreignId('coach_id')
                      ->nullable()
                      ->after('role_id')
                      ->constrained('coaches')
                      ->nullOnDelete();
            }

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (Schema::hasColumn('users', 'coach_id')) {
                $table->dropConstrainedForeignId('coach_id');
            }

        });
    }
};