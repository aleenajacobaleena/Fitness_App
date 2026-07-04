<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('coaches', function (Blueprint $table) {

            // link coach to user (login account)
            if (!Schema::hasColumn('coaches', 'user_id')) {
                $table->foreignId('user_id')
                      ->nullable()
                      ->after('id')
                      ->constrained()
                      ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('coaches', 'is_personal_trainer')) {
                $table->boolean('is_personal_trainer')->default(false);
            }

            if (!Schema::hasColumn('coaches', 'sessions_remaining')) {
                $table->integer('sessions_remaining')->default(0);
            }

            if (!Schema::hasColumn('coaches', 'specialities')) {
                $table->json('specialities')->nullable();
            }

            if (!Schema::hasColumn('coaches', 'philosophy_quote')) {
                $table->text('philosophy_quote')->nullable();
            }

            if (!Schema::hasColumn('coaches', 'image')) {
                $table->string('image')->nullable();
            }

            if (!Schema::hasColumn('coaches', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('coaches', function (Blueprint $table) {
            // rollback (optional)
            $table->dropColumn([
                'is_personal_trainer',
                'sessions_remaining',
                'specialities',
                'philosophy_quote',
                'image',
                'is_active',
            ]);

            if (Schema::hasColumn('coaches', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};