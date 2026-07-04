<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            if (Schema::hasColumn('notifications', 'sub_type')) {
                $table->string('sub_type')->nullable()->change();
            }

            if (! Schema::hasColumn('notifications', 'type_id')) {
                $table->foreignId('type_id')->nullable()->after('message')->constrained('notification_types')->nullOnDelete();
            }

            if (! Schema::hasColumn('notifications', 'category')) {
                $table->string('category')->nullable()->after('type_id')->index();
            }

            if (! Schema::hasColumn('notifications', 'extra_data')) {
                $table->json('extra_data')->nullable()->after('category');
            }

            if (! Schema::hasColumn('notifications', 'created_by')) {
                $table->string('created_by')->default('system')->after('extra_data')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            if (Schema::hasColumn('notifications', 'type_id')) {
                $table->dropConstrainedForeignId('type_id');
            }

            if (Schema::hasColumn('notifications', 'category')) {
                $table->dropColumn('category');
            }

            if (Schema::hasColumn('notifications', 'extra_data')) {
                $table->dropColumn('extra_data');
            }

            if (Schema::hasColumn('notifications', 'created_by')) {
                $table->dropColumn('created_by');
            }
        });
    }
};
