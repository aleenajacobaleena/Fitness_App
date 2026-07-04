<?php

namespace App\Services;

use App\Models\Coach;
use App\Models\NotificationType;
use App\Models\Payment;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\NotificationDispatchService;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class NotificationTriggerService
{
    public function __construct(private readonly NotificationDispatchService $dispatchService)
    {
    }

    public function checkMembershipExpiries(): int
    {
        $sent = 0;

        User::where('role_id', User::ROLE_CLIENT)
            ->chunkById(100, function (EloquentCollection $users) use (&$sent) {
                /** @var User $user */
                foreach ($users as $user) {
                    $payment = $this->latestSuccessfulPayment($user);

                    if (
                        ! $payment?->membership_end_date ||
                        ! $payment->membership_end_date->between(now(), now()->addDays(3)->endOfDay())
                    ) {
                        continue;
                    }

                    if ($this->alreadySentToday($user->getKey(), NotificationType::NAME_MEMBERSHIP_EXPIRING)) {
                        continue;
                    }

                    $this->dispatchService->sendToUser(
                        $user,
                        NotificationType::NAME_MEMBERSHIP_EXPIRING,
                        [
                            'name' => $user->name,
                            'date' => $payment->membership_end_date->format('Y-m-d'),
                        ],
                        [
                            'route' => '/membership',
                            'expiry_date' => $payment->membership_end_date->toDateString(),
                        ]
                    );

                    $sent++;
                }
            });

        return $sent;
    }

    public function checkExpiredMemberships(?int $userId = null): int
    {
        $sent = 0;

        User::where('role_id', User::ROLE_CLIENT)
            ->when($userId, fn ($query) => $query->where('id', $userId))
            ->chunkById(100, function (EloquentCollection $users) use (&$sent) {
                /** @var User $user */
                foreach ($users as $user) {
                    $payment = $this->latestSuccessfulPayment($user);

                    if (! $payment?->membership_end_date || ! $payment->membership_end_date->isBefore(today())) {
                        continue;
                    }

                    if ($this->alreadySentToday($user->getKey(), NotificationType::NAME_MEMBERSHIP_EXPIRED)) {
                        continue;
                    }

                    $this->dispatchService->sendToUser(
                        $user,
                        NotificationType::NAME_MEMBERSHIP_EXPIRED,
                        [
                            'name' => $user->name,
                            'date' => $payment->membership_end_date->format('Y-m-d'),
                        ],
                        [
                            'route' => '/membership',
                            'expiry_date' => $payment->membership_end_date->toDateString(),
                            'payment_id' => $payment->getKey(),
                        ],
                        'Membership Expired',
                        'Hi {name}, your membership expired on {date}. Please renew your payment to continue your plan.'
                    );

                    $sent++;
                }
            });

        return $sent;
    }

    public function checkPaymentOverdues(): int
    {
        $sent = 0;

        Payment::with('user')
            ->where('status', 'pending')
            ->chunkById(100, function (EloquentCollection $payments) use (&$sent) {
                /** @var Payment $payment */
                foreach ($payments as $payment) {
                    if (! $payment->user || $this->alreadySentToday($payment->getAttribute('user_id'), NotificationType::NAME_PAYMENT_OVERDUE, 'payment_id', $payment->getKey())) {
                        continue;
                    }

                    $this->dispatchService->sendToUser(
                        $payment->user,
                        NotificationType::NAME_PAYMENT_OVERDUE,
                        [
                            'name' => $payment->user->name,
                            'amount' => $payment->amount,
                            'date' => $payment->date?->format('Y-m-d'),
                        ],
                        [
                            'route' => '/payments',
                            'payment_id' => $payment->getKey(),
                            'amount' => $payment->amount,
                        ]
                    );

                    $sent++;
                }
            });

        return $sent;
    }

    public function sendDailyWorkoutReminders(): int
    {
        $quote = collect([
            'Small steps today become strong habits tomorrow.',
            'Show up for yourself. The workout can start light.',
            'Progress likes consistency more than perfection.',
            'Move with purpose today. Your future self is watching.',
        ])->random();

        $sent = 0;

        User::where('role_id', User::ROLE_CLIENT)
            ->where('is_active', true)
            ->chunkById(100, function (EloquentCollection $users) use (&$sent, $quote) {
                /** @var User $user */
                foreach ($users as $user) {
                    if ($this->alreadySentToday($user->getKey(), NotificationType::NAME_DAILY_WORKOUT_REMINDER)) {
                        continue;
                    }

                    $this->dispatchService->sendToUser(
                        $user,
                        NotificationType::NAME_DAILY_WORKOUT_REMINDER,
                        [
                            'name' => $user->name,
                            'quote' => $quote,
                        ],
                        [
                            'route' => '/workouts',
                            'quote' => $quote,
                        ],
                        'Workout Reminder',
                        'Hi {name}, {quote}'
                    );

                    $sent++;
                }
            });

        return $sent;
    }

    public function triggerCoachMessage(User $user, User|Coach $coach, string $messagePreview): ?UserNotification
    {
        $coachName = $coach->name;

        return $this->dispatchService->sendToUser(
            $user,
            NotificationType::NAME_MESSAGE_FROM_COACH,
            [
                'name' => $user->name,
                'coach' => $coachName,
                'message' => $messagePreview,
            ],
            [
                'route' => '/messages',
                'preview' => $messagePreview,
            ]
        );
    }

    public function triggerSessionScheduled(User $user, User|Coach $coach, CarbonInterface|string $scheduledAt): ?UserNotification
    {
        $date = $scheduledAt instanceof CarbonInterface ? $scheduledAt->format('Y-m-d H:i') : $scheduledAt;
        $coachName = $coach->name;

        return $this->dispatchService->sendToUser(
            $user,
            NotificationType::NAME_SESSION_SCHEDULED,
            [
                'name' => $user->name,
                'coach' => $coachName,
                'date' => $date,
            ],
            [
                'route' => '/sessions',
                'scheduled_at' => $date,
            ]
        );
    }

    public function triggerStreakMilestone(User $user, int $streak, int $progress): ?UserNotification
    {
        if ($streak < 5 || $streak % 5 !== 0) {
            return null;
        }

        if ($this->alreadySentToday($user->getKey(), NotificationType::NAME_STREAK_MILESTONE, 'streak', $streak)) {
            return null;
        }

        return $this->dispatchService->sendToUser(
            $user,
            NotificationType::NAME_STREAK_MILESTONE,
            [
                'name' => $user->name,
                'streak' => $streak,
                'progress' => $progress,
            ],
            [
                'progress' => $progress,
                'route' => '/progress',
                'streak' => $streak,
            ]
        );
    }

    public function broadcastCommunityMessage(string $title, string $message, string $sendTo = 'both'): Collection
    {
        $users = collect();
        $coaches = collect();

        if (in_array($sendTo, ['users', 'both'], true)) {
            $users = User::where('role_id', User::ROLE_CLIENT)->get();
        }

        if (in_array($sendTo, ['coaches', 'both'], true)) {
            $coaches = Coach::with('user')->where('is_active', true)->get();
        }

        return $this->dispatchService->broadcast(
            NotificationType::NAME_COMMUNITY_BROADCAST,
            $users,
            $coaches,
            ['message' => $message],
            ['route' => '/community'],
            $title,
            $message,
            'admin_broadcast'
        );
    }

    private function alreadySentToday(int $userId, string $typeName, ?string $dataKey = null, mixed $dataValue = null): bool
    {
        return UserNotification::where('user_id', $userId)
            ->where('type', $typeName)
            ->whereDate('created_at', today())
            ->when($dataKey, fn ($query) => $query->where("data->{$dataKey}", $dataValue))
            ->exists();
    }

    private function latestSuccessfulPayment(User $user): ?Payment
    {
        return $user->payments()
            ->where('status', 'success')
            ->whereNotNull('membership_end_date')
            ->latest('membership_end_date')
            ->latest('id')
            ->first();
    }
}
