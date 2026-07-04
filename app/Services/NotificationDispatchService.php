<?php

namespace App\Services;

use App\Models\Coach;
use App\Models\Notification;
use App\Models\NotificationLog;
use App\Models\NotificationType;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class NotificationDispatchService
{
    public function sendToUser(
        User|int $user,
        string $typeName,
        array $placeholders = [],
        array $extraData = [],
        ?string $title = null,
        ?string $message = null,
        string $createdBy = 'system'
    ): ?UserNotification {
        $user = $user instanceof User ? $user : User::findOrFail($user);

        return $this->dispatch($typeName, collect([$user]), collect(), $placeholders, $extraData, $title, $message, $createdBy)
            ->first();
    }

    public function sendToCoach(
        Coach|User|int $coach,
        string $typeName,
        array $placeholders = [],
        array $extraData = [],
        ?string $title = null,
        ?string $message = null,
        string $createdBy = 'system'
    ): UserNotification {
        $coachModel = $this->resolveCoach($coach);
        $coachUser = $coachModel->user;

        if (! $coachUser) {
            throw new InvalidArgumentException('Coach profile is not linked to a user account.');
        }

        return $this->dispatch($typeName, collect([$coachUser]), collect([$coachModel]), $placeholders, $extraData, $title, $message, $createdBy)
            ->first();
    }

    public function sendToUsers(
        iterable $users,
        string $typeName,
        array $placeholders = [],
        array $extraData = [],
        ?string $title = null,
        ?string $message = null,
        string $createdBy = 'system'
    ): Collection {
        return $this->dispatch($typeName, collect($users), collect(), $placeholders, $extraData, $title, $message, $createdBy);
    }

    public function sendToCoaches(
        iterable $coaches,
        string $typeName,
        array $placeholders = [],
        array $extraData = [],
        ?string $title = null,
        ?string $message = null,
        string $createdBy = 'system'
    ): Collection {
        $coachModels = collect($coaches)->map(fn ($coach) => $this->resolveCoach($coach));
        $coachUsers = $coachModels->pluck('user')->filter();

        return $this->dispatch($typeName, $coachUsers, $coachModels, $placeholders, $extraData, $title, $message, $createdBy);
    }

    public function broadcast(
        string $typeName,
        iterable $users,
        iterable $coaches,
        array $placeholders = [],
        array $extraData = [],
        ?string $title = null,
        ?string $message = null,
        string $createdBy = 'admin'
    ): Collection {
        $coachModels = collect($coaches)->map(fn ($coach) => $this->resolveCoach($coach));
        $coachUsers = $coachModels->pluck('user')->filter();

        return $this->dispatch(
            $typeName,
            collect($users)->merge($coachUsers)->unique('id')->values(),
            $coachModels,
            $placeholders,
            $extraData,
            $title,
            $message,
            $createdBy
        );
    }

    private function dispatch(
        string $typeName,
        Collection $users,
        Collection $coachModels,
        array $placeholders,
        array $extraData,
        ?string $title,
        ?string $message,
        string $createdBy
    ): Collection {
        $type = NotificationType::where('name', $typeName)->where('is_active', true)->firstOrFail();
        $template = $this->templateFor($type);

        $title = $this->render($title ?? $template?->title ?? $type->getAttribute('name'), $placeholders);
        $message = $this->render($message ?? $template?->message ?? $this->fallbackMessage($type), $placeholders);
        $payload = array_merge($template?->extra_data ?? [], $extraData);

        return DB::transaction(function () use ($type, $title, $message, $payload, $createdBy, $users, $coachModels) {
            $notification = Notification::create([
                'title' => $title,
                'message' => $message,
                'type_id' => $type->getKey(),
                'type' => $type->getAttribute('name'),
                'sub_type' => $type->getAttribute('category'),
                'category' => $type->getAttribute('category'),
                'extra_data' => $payload,
                'created_by' => $createdBy,
                'is_active' => true,
            ]);

            return $users->map(function (User $user) use ($notification, $type, $title, $message, $payload, $coachModels) {
                $coach = $coachModels->firstWhere('user_id', $user->getKey());

                $recipient = UserNotification::create([
                    'user_id' => $user->getKey(),
                    'coach_id' => $coach?->getKey(),
                    'notification_id' => $notification->getKey(),
                    'title' => $title,
                    'message' => $message,
                    'type' => $type->getAttribute('name'),
                    'category' => $type->getAttribute('category'),
                    'data' => $payload,
                    'is_read' => false,
                ]);

                NotificationLog::create([
                    'user_notification_id' => $recipient->getKey(),
                    'status' => 'sent',
                    'logged_at' => now(),
                ]);

                return $recipient;
            });
        });
    }

    private function templateFor(NotificationType $type): ?Notification
    {
        return Notification::where('type_id', $type->getKey())
            ->where('created_by', 'admin')
            ->where('is_active', true)
            ->latest()
            ->first();
    }

    private function render(string $value, array $placeholders): string
    {
        foreach ($placeholders as $key => $replacement) {
            $value = str_replace('{'.$key.'}', (string) $replacement, $value);
        }

        return $value;
    }

    private function fallbackMessage(NotificationType $type): string
    {
        return match ($type->getAttribute('name')) {
            NotificationType::NAME_MEMBERSHIP_EXPIRING => 'Your membership expires on {date}. Renew now to keep your progress moving.',
            NotificationType::NAME_MEMBERSHIP_EXPIRED => 'Your membership expired on {date}. Please renew your payment to continue your plan.',
            NotificationType::NAME_PAYMENT_OVERDUE => 'Your payment is pending. Please complete it to keep your membership active.',
            NotificationType::NAME_MESSAGE_FROM_COACH => '{coach} sent you a new message.',
            NotificationType::NAME_SESSION_SCHEDULED => 'Your session with {coach} is scheduled for {date}.',
            NotificationType::NAME_STREAK_MILESTONE => 'Great work, {name}. You reached a {streak}-day streak and are {progress}% toward your goal.',
            NotificationType::NAME_DAILY_WORKOUT_REMINDER => '{quote}',
            NotificationType::NAME_COMMUNITY_BROADCAST => '{message}',
            default => $type->getAttribute('name'),
        };
    }

    private function resolveCoach(Coach|User|int $coach): Coach
    {
        if ($coach instanceof Coach) {
            return $coach->loadMissing('user');
        }

        if ($coach instanceof User) {
            return Coach::with('user')->where('user_id', $coach->getKey())->firstOrFail();
        }

        return Coach::with('user')->findOrFail($coach);
    }
}
