<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('coaches', function (Blueprint $table) {

            if (!Schema::hasColumn('coaches', 'image')) {
                $table->string('image')->nullable()->after('is_active');
            }

            if (!Schema::hasColumn('coaches', 'specialities')) {
                $table->json('specialities')->nullable();
            }

            if (!Schema::hasColumn('coaches', 'philosophy_quote')) {
                $table->text('philosophy_quote')->nullable();
            }

            if (!Schema::hasColumn('coaches', 'sessions_remaining')) {
                $table->integer('sessions_remaining')->default(0);
            }
        });
    }

    public function down()
    {
        Schema::table('coaches', function (Blueprint $table) {
            $table->dropColumn([
                'image',
                'specialities',
                'philosophy_quote',
                'sessions_remaining'
            ]);
        });
    }
};