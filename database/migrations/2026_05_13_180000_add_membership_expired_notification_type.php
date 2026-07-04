<?php

use App\Models\NotificationType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $values = [
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('notification_types', 'key')) {
            $values['key'] = 'membership_expired';
        }

        DB::table('notification_types')->updateOrInsert(
            [
                'name' => NotificationType::NAME_MEMBERSHIP_EXPIRED,
                'category' => NotificationType::CATEGORY_ALERTS,
            ],
            $values
        );
    }

    public function down(): void
    {
        DB::table('notification_types')
            ->where('name', NotificationType::NAME_MEMBERSHIP_EXPIRED)
            ->delete();
    }
};
