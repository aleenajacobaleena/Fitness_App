<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\NotificationType;
use Illuminate\Database\Seeder;

class NotificationMessageSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [NotificationType::NAME_MEMBERSHIP_EXPIRING, 'membership_expiring', NotificationType::CATEGORY_ALERTS],
            [NotificationType::NAME_PAYMENT_OVERDUE, 'payment_overdue', NotificationType::CATEGORY_ALERTS],
            [NotificationType::NAME_MESSAGE_FROM_COACH, 'message_from_trainer_coach', NotificationType::CATEGORY_TRAINING],
            [NotificationType::NAME_SESSION_SCHEDULED, 'session_scheduled', NotificationType::CATEGORY_TRAINING],
            [NotificationType::NAME_STREAK_MILESTONE, 'streak_milestone', NotificationType::CATEGORY_MOTIVATION],
            [NotificationType::NAME_DAILY_WORKOUT_REMINDER, 'daily_workout_reminder', NotificationType::CATEGORY_WORKOUT_REMINDER],
            [NotificationType::NAME_COMMUNITY_BROADCAST, 'community_broadcast', NotificationType::CATEGORY_COMMUNITY],
        ];

        foreach ($types as [$name, $key, $category]) {
            NotificationType::updateOrCreate(
                ['name' => $name, 'category' => $category],
                [
                    'key' => $key,
                    'is_active' => true,
                ]
            );
        }

        $templates = [
            [
                'type' => NotificationType::NAME_MEMBERSHIP_EXPIRING,
                'title' => 'Membership Expiring',
                'message' => 'Hi {name}, your membership expires on {date}. Renew now to continue your plan.',
                'extra_data' => ['route' => '/membership'],
            ],
            [
                'type' => NotificationType::NAME_PAYMENT_OVERDUE,
                'title' => 'Payment Overdue',
                'message' => 'Hi {name}, your payment of {amount} is pending. Please complete it to keep your membership active.',
                'extra_data' => ['route' => '/payments'],
            ],
            [
                'type' => NotificationType::NAME_MESSAGE_FROM_COACH,
                'title' => 'New Message from {coach}',
                'message' => '{coach} sent you a message: {message}',
                'extra_data' => ['route' => '/messages'],
            ],
            [
                'type' => NotificationType::NAME_SESSION_SCHEDULED,
                'title' => 'Session Scheduled',
                'message' => 'Your session with {coach} is scheduled for {date}.',
                'extra_data' => ['route' => '/sessions'],
            ],
            [
                'type' => NotificationType::NAME_STREAK_MILESTONE,
                'title' => 'Streak Milestone',
                'message' => 'Great work, {name}. You reached a {streak}-day streak and are {progress}% toward your goal.',
                'extra_data' => ['route' => '/progress', 'progress' => 0],
            ],
            [
                'type' => NotificationType::NAME_DAILY_WORKOUT_REMINDER,
                'title' => 'Workout Reminder',
                'message' => 'Hi {name}, {quote}',
                'extra_data' => ['route' => '/workouts'],
            ],
            [
                'type' => NotificationType::NAME_COMMUNITY_BROADCAST,
                'title' => 'Community Update',
                'message' => '{message}',
                'extra_data' => ['route' => '/community'],
            ],
        ];

        foreach ($templates as $template) {
            $type = NotificationType::where('name', $template['type'])->first();

            if (! $type) {
                continue;
            }

            Notification::updateOrCreate(
                [
                    'title' => $template['title'],
                    'type_id' => $type->id,
                    'created_by' => 'admin',
                ],
                [
                    'message' => $template['message'],
                    'type' => $type->name,
                    'sub_type' => $type->category,
                    'category' => $type->category,
                    'extra_data' => $template['extra_data'],
                    'meta' => $template['extra_data'],
                    'description' => 'Default seeded notification template.',
                    'is_active' => true,
                ]
            );
        }
    }
}
