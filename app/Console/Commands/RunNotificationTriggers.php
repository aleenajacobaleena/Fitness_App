<?php

namespace App\Console\Commands;

use App\Services\NotificationTriggerService;
use Illuminate\Console\Command;

class RunNotificationTriggers extends Command
{
    protected $signature = 'notifications:run-triggers {--user= : Run expired membership notification for a specific user ID}';

    protected $description = 'Run automatic notification checks for memberships, payments, and workout reminders.';

    public function handle(NotificationTriggerService $triggerService): int
    {
        $userId = $this->option('user') ? (int) $this->option('user') : null;

        if ($userId) {
            $membershipExpired = $triggerService->checkExpiredMemberships($userId);

            $this->info("Membership expired notifications for user {$userId}: {$membershipExpired}");

            return self::SUCCESS;
        }

        $membershipExpiring = $triggerService->checkMembershipExpiries();
        $membershipExpired = $triggerService->checkExpiredMemberships();
        $paymentOverdue = $triggerService->checkPaymentOverdues();
        $workoutReminders = $triggerService->sendDailyWorkoutReminders();

        $this->info("Membership expiry notifications: {$membershipExpiring}");
        $this->info("Membership expired notifications: {$membershipExpired}");
        $this->info("Payment overdue notifications: {$paymentOverdue}");
        $this->info("Workout reminder notifications: {$workoutReminders}");

        return self::SUCCESS;
    }
}
