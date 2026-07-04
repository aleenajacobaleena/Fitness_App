<?php

use App\Models\NotificationType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('notification_types')) {
            Schema::create('notification_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('category');
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique(['name', 'category']);
                $table->index(['category', 'is_active']);
            });
        } else {
            Schema::table('notification_types', function (Blueprint $table) {
                if (! Schema::hasColumn('notification_types', 'category')) {
                    $table->string('category')->default(NotificationType::CATEGORY_ALERTS)->after('name');
                }

                if (! Schema::hasColumn('notification_types', 'is_active')) {
                    $table->boolean('is_active')->default(true);
                }
            });
        }

        $types = [
            [NotificationType::NAME_MEMBERSHIP_EXPIRING, NotificationType::CATEGORY_ALERTS],
            [NotificationType::NAME_PAYMENT_OVERDUE, NotificationType::CATEGORY_ALERTS],
            [NotificationType::NAME_MESSAGE_FROM_COACH, NotificationType::CATEGORY_TRAINING],
            [NotificationType::NAME_SESSION_SCHEDULED, NotificationType::CATEGORY_TRAINING],
            [NotificationType::NAME_STREAK_MILESTONE, NotificationType::CATEGORY_MOTIVATION],
            [NotificationType::NAME_DAILY_WORKOUT_REMINDER, NotificationType::CATEGORY_WORKOUT_REMINDER],
            [NotificationType::NAME_COMMUNITY_BROADCAST, NotificationType::CATEGORY_COMMUNITY],
        ];

        foreach ($types as [$name, $category]) {
            $values = [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('notification_types', 'key')) {
                $values['key'] = strtolower(preg_replace('/[^a-z0-9]+/i', '_', $name));
            }

            DB::table('notification_types')->updateOrInsert(
                ['name' => $name, 'category' => $category],
                $values
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_types');
    }
};
