# Notification System

## User and Coach APIs

All routes require `auth:sanctum`. Coaches authenticate through the same `users` table; coach recipient metadata is stored on `user_notifications.coach_id` when a linked coach profile exists.

### Get notifications

`GET /api/notifications`

Optional query params:

- `category=alerts|training|motivation|workout_reminder|community`
- `unread=1`
- `per_page=15`

```json
{
  "status": true,
  "data": {
    "data": [
      {
        "id": 42,
        "title": "Streak Milestone",
        "message": "Great work, Asha. You reached a 10-day streak and are 75% toward your goal.",
        "category": "motivation",
        "is_read": false,
        "created_at": "2026-05-13T08:00:00.000000Z",
        "extra_data": {
          "progress": 75,
          "route": "/progress",
          "streak": 10
        }
      }
    ],
    "current_page": 1,
    "per_page": 15,
    "total": 1
  }
}
```

### Mark as read

`POST /api/notifications/{id}/read`

```json
{
  "status": true,
  "message": "Notification marked as read",
  "data": {
    "id": 42,
    "title": "Streak Milestone",
    "message": "Great work, Asha. You reached a 10-day streak and are 75% toward your goal.",
    "category": "motivation",
    "is_read": true,
    "created_at": "2026-05-13T08:00:00.000000Z",
    "extra_data": {
      "progress": 75,
      "route": "/progress",
      "streak": 10
    }
  }
}
```

### Mark all as read

`POST /api/notifications/read-all`

```json
{
  "status": true,
  "message": "All notifications marked as read",
  "updated_count": 4
}
```

### Unread count

`GET /api/notifications/unread-count`

```json
{
  "status": true,
  "count": 4
}
```

## Automatic Triggers

`NotificationTriggerService` handles business rules and delegates delivery to `NotificationDispatchService`.

- Membership expiring: users whose `membership_end_date` is within 3 days.
- Payment overdue: payments with `status = pending`.
- Streak milestone: triggered when completed assigned plans reach 5, 10, 15, etc.
- Workout reminder: daily scheduled job with a random motivational quote.
- Community broadcast: admin UI/web action should call `broadcastCommunityMessage($title, $message, $sendTo)`.
- Training events: call `triggerCoachMessage(...)` when a coach sends a message and `triggerSessionScheduled(...)` when a session is created.

The scheduled command is:

```bash
php artisan notifications:run-triggers
```

It is registered in `routes/console.php` to run daily at `08:00`.
